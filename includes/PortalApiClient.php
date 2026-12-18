<?php

class PortalApiClient {
    private static $apiUrl = null;
    private static $apiKey = null;

    /**
     * Load environment variables from .env file
     */
    public static function loadEnv() {
        if (self::$apiUrl !== null && self::$apiKey !== null) {
            return;
        }

        $envFile = dirname(__DIR__) . '/.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line) || strpos($line, '#') === 0) {
                    continue;
                }
                if (strpos($line, '=') !== false) {
                    list($name, $value) = explode('=', $line, 2);
                    $name = trim($name);
                    $value = trim($value, " \t\n\r\0\x0B\"'");
                    $_ENV[$name] = $value;
                    putenv("{$name}={$value}");
                }
            }
        }

        self::$apiUrl = $_ENV['CLIENT_PORTAL_API_URL'] ?? getenv('CLIENT_PORTAL_API_URL') ?: 'https://www.poutechnologies.com/api/v1';
        self::$apiKey = $_ENV['CLIENT_PORTAL_API_KEY'] ?? getenv('CLIENT_PORTAL_API_KEY') ?: '';
    }

    /**
     * Perform HTTP Request to Client Portal API
     *
     * @param string $method GET, POST, etc.
     * @param string $endpoint e.g. /content/hero or /blog/posts
     * @param array|null $data
     * @return array
     */
    public static function request($method, $endpoint, $data = null) {
        self::loadEnv();

        if (empty(self::$apiUrl) || empty(self::$apiKey)) {
            return [
                'success' => false,
                'error' => 'API URL or API Key is missing in environment configuration.'
            ];
        }

        // Normalize endpoint path
        $cleanEndpoint = preg_replace('/^\/?(api\/v1\/)?/', '', $endpoint);
        $baseUrl = rtrim(self::$apiUrl, '/');
        $url = $baseUrl . '/' . $cleanEndpoint;

        $ch = curl_init();

        $headers = [
            'X-API-Key: ' . self::$apiKey,
            'Accept: application/json',
            'Content-Type: application/json'
        ];

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'PixelLaserPrints/1.0 (PortalApiClient; +https://www.pixellaserprints.ca)');

        // For local development on WAMP, disable SSL verification if self-signed
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        } elseif (strtoupper($method) === 'GET' && !empty($data)) {
            $url .= '?' . http_build_query($data);
            curl_setopt($ch, CURLOPT_URL, $url);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            return [
                'success' => false,
                'error' => 'cURL Error: ' . $curlError
            ];
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Provide specific human-readable errors for common HTTP status codes
            $statusExplanation = match ($httpCode) {
                429 => 'Límite de peticiones excedido (Rate Limit). Espera unos instantes antes de reintentar.',
                403 => 'Acceso denegado (403 Forbidden). Cloudflare o el firewall del servidor bloquearon temporalmente la petición.',
                500 => 'Error interno del servidor en el Client Portal (500).',
                502, 504 => 'El servidor del Client Portal no responde o tardó demasiado (502/504 Gateway Timeout).',
                503 => 'Servidor temporalmente no disponible (503 Service Unavailable).',
                default => 'Respuesta no válida del Portal API (Código HTTP: ' . $httpCode . ').'
            };

            return [
                'success' => false,
                'http_code' => $httpCode,
                'raw_response' => $response,
                'error' => $statusExplanation
            ];
        }

        return [
            'success' => ($httpCode >= 200 && $httpCode < 300),
            'http_code' => $httpCode,
            'data' => $decoded
        ];
    }

    /**
     * GET request with short file cache + stale fallback on error/429 to avoid burst API calls.
     */
    private static function requestCached($endpoint, $cacheName, $ttl = 300) {
        $cacheFile = sys_get_temp_dir() . '/' . $cacheName;

        if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $ttl)) {
            $cached = @json_decode(file_get_contents($cacheFile), true);
            if (!empty($cached['success'])) {
                return $cached;
            }
        }

        $res = self::request('GET', $endpoint);
        if (!empty($res['success'])) {
            @file_put_contents($cacheFile, json_encode($res));
        } elseif (file_exists($cacheFile)) {
            // If live request fails or hits 429, return stale cache if available
            $cached = @json_decode(file_get_contents($cacheFile), true);
            if (!empty($cached)) {
                return $cached;
            }
        }

        return $res;
    }

    /**
     * GET /content/hero (cached for 60s so Hero Editor / Promotion Banner updates go live quickly without burst API calls)
     */
    public static function getHeroContent($ttl = 60) {
        if ((int) $ttl <= 0) {
            $res = self::request('GET', '/content/hero');
            if (!empty($res['success'])) {
                @file_put_contents(sys_get_temp_dir() . '/plp_hero_cache.json', json_encode($res));
            }
            return $res;
        }

        return self::requestCached('/content/hero', 'plp_hero_cache.json', (int) $ttl);
    }

    /**
     * GET /store/products (short cache to reflect Client Portal Store updates quickly)
     */
    public static function getStoreProducts($ttl = 90) {
        if ((int) $ttl <= 0) {
            $res = self::request('GET', '/store/products');
            if (!empty($res['success'])) {
                @file_put_contents(sys_get_temp_dir() . '/plp_store_products_cache.json', json_encode($res));
            }
            return $res;
        }

        return self::requestCached('/store/products', 'plp_store_products_cache.json', (int) $ttl);
    }

    /**
     * GET /services (short cache to reflect Client Portal Services & Catalog updates quickly)
     */
    public static function getServicesCatalog($ttl = 60) {
        if ((int) $ttl <= 0) {
            $res = self::request('GET', '/services');
            if (!empty($res['success'])) {
                @file_put_contents(sys_get_temp_dir() . '/plp_services_catalog_cache.json', json_encode($res));
            }
            return $res;
        }

        return self::requestCached('/services', 'plp_services_catalog_cache.json', (int) $ttl);
    }

    /**
     * GET /blog/posts (cached for 5 minutes to avoid rate-limiting)
     */
    public static function getBlogPosts($ttl = 300) {
        return self::requestCached('/blog/posts', 'plp_blog_posts_cache.json', $ttl);
    }

    /**
     * GET /blog/posts/{slug} (cached for 5 minutes to avoid rate-limiting)
     */
    public static function getBlogPostBySlug($slug, $ttl = 300) {
        return self::requestCached('/blog/posts/' . urlencode($slug), 'plp_blog_post_' . md5((string) $slug) . '.json', $ttl);
    }

    public static function subscribeNewsletter($email) {
        return self::request('POST', '/subscribers/add', [
            'email' => $email,
            'name' => 'Subscriber'
        ]);
    }

    /**
     * POST /contact (Sends message to Client Portal Inbox / Emails)
     */
    public static function sendContactMessage($messageData) {
        return self::request('POST', '/contact', $messageData);
    }

    /**
     * POST /orders/create
     */
    public static function createOrder($orderData) {
        return self::request('POST', '/orders/create', $orderData);
    }

    /**
     * POST /orders/confirm-helcim (Verify HelcimPay.js transaction & mark store order paid)
     */
    public static function confirmStoreHelcim($payload) {
        return self::request('POST', '/orders/confirm-helcim', $payload);
    }

    /**
     * POST /plaques/shipping-quote (Canada Post lowest-rate hybrid quote for 3D plaques)
     */
    public static function quotePlaqueShipping($payload) {
        return self::request('POST', '/plaques/shipping-quote', $payload);
    }

    /**
     * POST /plaques/order (Create 3D Custom Plaque Order & Initialize Helcim / Interac)
     */
    public static function createPlaqueOrder($payload) {
        return self::request('POST', '/plaques/order', $payload);
    }

    /**
     * POST /plaques/confirm-helcim (Confirm HelcimPay.js transaction & mark order paid)
     */
    public static function confirmPlaqueHelcim($payload) {
        return self::request('POST', '/plaques/confirm-helcim', $payload);
    }
}
