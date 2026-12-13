<?php
/**
 * AJAX Bridge for the 3D Architectural Plaque & Signage Configurator
 * Proxies requests securely to the Pou Technologies Client Portal API
 * and dispatches direct notification emails to pixelcharlottetown@gmail.com.
 */
header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/PortalApiClient.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
    exit;
}

$rawBody = file_get_contents('php://input');
$input = json_decode($rawBody, true);
if (!is_array($input)) {
    $input = $_POST;
}

$action = $input['action'] ?? '';
// Set to true when ready to accept live online orders from the 3D configurator
$plaqueOrderingEnabled = false;

/**
 * Helper to send direct notification email from Pixel Laser Prints server
 * for 3D Custom Plaque orders (currently routing to test@poutechnologies.com for test/review).
 */
function sendPlaqueNotificationEmail(array $orderInfo): void
{
    // Test mode: Send all order notifications to test@poutechnologies.com
    $to = getenv('PLAQUE_NOTIFICATION_EMAIL') ?: 'test@poutechnologies.com';

    $orderNum = $orderInfo['order_number'] ?? ('#' . ($orderInfo['order_id'] ?? 'N/A'));
    $customerName = $orderInfo['customer_name'] ?? 'Customer';
    $customerEmail = $orderInfo['customer_email'] ?? 'no-reply@pixellaserprints.ca';
    $customerPhone = $orderInfo['customer_phone'] ?? 'N/A';
    $method = strtoupper((string) ($orderInfo['payment_method'] ?? 'ORDER'));
    $status = strtoupper((string) ($orderInfo['payment_status'] ?? 'PENDING'));

    $subject = "[Pixel Laser Prints] New 3D Custom Plaque Order {$orderNum} ({$method} - {$status})";

    $lines = [
        "==========================================================",
        "NEW 3D ARCHITECTURAL PLAQUE ORDER - PIXEL LASER PRINTS",
        "==========================================================",
        "Order Reference : {$orderNum}",
        "Portal Order ID : #" . ($orderInfo['order_id'] ?? 'N/A'),
        "Payment Method  : {$method}",
        "Payment Status  : {$status}",
    ];

    if (!empty($orderInfo['transaction_id'])) {
        $lines[] = "Helcim Tx ID    : " . $orderInfo['transaction_id'];
    }

    $sintraLabel = $orderInfo['sintra_color_label'] ?? (!empty($orderInfo['sintra_color']) ? ucfirst((string) $orderInfo['sintra_color']) . ' Sintra (6mm)' : 'Black Sintra (6mm)');
    $standoffLabel = $orderInfo['standoff_finish_label'] ?? (!empty($orderInfo['standoff_finish']) ? ucfirst((string) $orderInfo['standoff_finish']) . ' Standoffs' : 'Silver Standoffs');

    $backingDesc = ($orderInfo['construction_style'] ?? '') === 'cnc_cut_acm'
        ? "{$sintraLabel} + CNC Cutout ACM Front + 2 Lateral {$standoffLabel}"
        : "Solid ACM Plate + Surface-Mounted Raised Acrylic + 2 Lateral {$standoffLabel}";

    $lines[] = "";
    $lines[] = "--- 3D PLAQUE SPECIFICATIONS ---";
    $lines[] = "Plaque Type         : " . ucfirst((string) ($orderInfo['plaque_type'] ?? 'house'));
    $lines[] = "Construction Style  : " . ($orderInfo['construction_style_label'] ?? $orderInfo['construction_style'] ?? 'Raised 3D Acrylic');
    $lines[] = "Typography / Font   : " . ($orderInfo['font_style_label'] ?? $orderInfo['font_style'] ?? 'Athletic Octagonal Block');
    $lines[] = "Primary 3D Text     : " . ($orderInfo['primary_text'] ?? '');
    $lines[] = "Subtitle Text       : " . (!empty($orderInfo['subtitle_text']) ? $orderInfo['subtitle_text'] : 'None');
    $lines[] = "Front Plate (ACM)   : " . ($orderInfo['acm_finish_label'] ?? $orderInfo['acm_finish'] ?? '');
    $lines[] = "3D Digits (Acrylic) : " . ($orderInfo['acrylic_finish_label'] ?? $orderInfo['acrylic_finish'] ?? '');
    if (($orderInfo['construction_style'] ?? '') === 'cnc_cut_acm') {
        $lines[] = "Sintra Backing (6mm): {$sintraLabel}";
    }
    $lines[] = "Standoff Finish     : 2 Lateral {$standoffLabel}";
    $lines[] = "Backing & Hardware  : {$backingDesc}";
    $lines[] = "Size                : " . ($orderInfo['size_label'] ?? $orderInfo['size'] ?? '');
    $lines[] = "";
    $lines[] = "--- CUSTOMER DETAILS ---";
    $lines[] = "Name            : {$customerName}";
    $lines[] = "Email           : {$customerEmail}";
    $lines[] = "Phone           : {$customerPhone}";
    $lines[] = "";
    $lines[] = "--- FULFILLMENT & DELIVERY ---";
    $deliveryMethod = ($orderInfo['delivery_method'] ?? 'pickup') === 'shipping' ? 'shipping' : 'pickup';
    if ($deliveryMethod === 'shipping') {
        $lines[] = "Method          : Direct Shipping";
        $lines[] = "Address Line 1  : " . ($orderInfo['shipping_address_line1'] ?? '');
        if (!empty($orderInfo['shipping_address_line2'])) {
            $lines[] = "Address Line 2  : " . $orderInfo['shipping_address_line2'];
        }
        $lines[] = "City / Prov / PC: " . trim(($orderInfo['shipping_city'] ?? '') . ', ' . ($orderInfo['shipping_province'] ?? '') . ' ' . ($orderInfo['shipping_postal_code'] ?? ''));
        $lines[] = "Country         : " . ($orderInfo['shipping_country'] ?? 'Canada');
        if (!empty($orderInfo['shipping_instructions'])) {
            $lines[] = "Delivery Notes  : " . $orderInfo['shipping_instructions'];
        }
    } else {
        $lines[] = "Method          : Pick up in Store (Free)";
        $lines[] = "Pickup Location : 180 Belvedere Ave, Charlottetown, PEI, C1A 2Z1, Canada";
    }
    $lines[] = "";
    $lines[] = "--- PRICING BREAKDOWN (CAD) ---";
    if (!empty($orderInfo['shipping_cad']) && (float) $orderInfo['shipping_cad'] > 0) {
        $plaqueSub = isset($orderInfo['plaque_subtotal_cad'])
            ? (float) $orderInfo['plaque_subtotal_cad']
            : max(0.0, (float) ($orderInfo['subtotal_cad'] ?? 0) - (float) $orderInfo['shipping_cad']);
        $lines[] = "Plaque (CAD)    : $" . number_format($plaqueSub, 2) . " CAD";
        $lines[] = "Shipping (CP)   : $" . number_format((float) $orderInfo['shipping_cad'], 2) . " CAD";
    }
    $lines[] = "Subtotal (CAD)  : $" . number_format((float) ($orderInfo['subtotal_cad'] ?? 0), 2) . " CAD";
    $lines[] = "PEI HST (15%)   : $" . number_format((float) ($orderInfo['hst_cad'] ?? 0), 2) . " CAD";
    $lines[] = "Total (CAD)     : $" . number_format((float) ($orderInfo['total_cad'] ?? 0), 2) . " CAD";
    $lines[] = "==========================================================";

    $previewImageData = null;
    $rawImage = $orderInfo['preview_image'] ?? null;
    if ($rawImage && is_string($rawImage)) {
        if (str_contains($rawImage, ';base64,')) {
            $parts = explode(';base64,', $rawImage);
            $previewImageData = base64_decode(end($parts));
        } else {
            $decoded = base64_decode($rawImage, true);
            if ($decoded !== false) {
                $previewImageData = $decoded;
            }
        }
    }

    $cleanOrderNum = preg_replace('/[^A-Za-z0-9_-]/', '', (string)$orderNum) ?: 'Order';
    $attachmentFilename = "3D-Plaque-{$cleanOrderNum}-Design.jpg";

    $headers = "From: Pixel Laser Prints <sales@pixellaserprints.ca>\r\n";
    if (filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
        $headers .= "Reply-To: {$customerEmail}\r\n";
    }
    $headers .= "MIME-Version: 1.0\r\n";

    $textContent = implode("\r\n", $lines);

    if ($previewImageData) {
        $boundary = '==PLP_Boundary_' . md5(uniqid((string)mt_rand(), true));
        $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

        $body = "--{$boundary}\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
        $body .= $textContent . "\r\n\r\n";

        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: image/jpeg; name=\"{$attachmentFilename}\"\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$attachmentFilename}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= chunk_split(base64_encode($previewImageData)) . "\r\n";
        $body .= "--{$boundary}--";

        @mail($to, $subject, $body, $headers);
    } else {
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        @mail($to, $subject, $textContent, $headers);
    }
}

if ($action === 'shipping_quote') {
    $sizeKey = trim((string) ($input['size'] ?? 'small'));
    $constructionKey = trim((string) ($input['construction_style'] ?? 'raised_acrylic'));
    $postalCode = trim((string) ($input['shipping_postal_code'] ?? ''));
    $province = trim((string) ($input['shipping_province'] ?? ''));

    $apiRes = PortalApiClient::quotePlaqueShipping([
        'size' => $sizeKey,
        'construction_style' => $constructionKey,
        'shipping_postal_code' => $postalCode,
        'shipping_province' => $province,
    ]);

    if (!empty($apiRes['success']) && !empty($apiRes['data']['success'])) {
        echo json_encode([
            'success' => true,
            'data' => $apiRes['data']['data'] ?? [],
        ]);
        exit;
    }

    // Matching Canada Post regional/size fallback if portal API is temporarily unreachable
    $sizePrices = [
        'small' => ['base' => 60.00, 'cnc' => 10.00, 'weight' => 0.85],
        'medium' => ['base' => 70.00, 'cnc' => 10.00, 'weight' => 1.05],
        'large' => ['base' => 80.00, 'cnc' => 15.00, 'weight' => 1.25],
        'extra_large' => ['base' => 90.00, 'cnc' => 15.00, 'weight' => 1.75],
        'vertical' => ['base' => 60.00, 'cnc' => 10.00, 'weight' => 0.90],
    ];
    $spec = $sizePrices[$sizeKey] ?? $sizePrices['small'];
    $plaqueSub = round($spec['base'] + ($constructionKey === 'cnc_cut_acm' ? $spec['cnc'] : 0.0), 2);

    $cleanPostal = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $postalCode));
    $cleanProv = strtoupper($province);
    $firstChar = $cleanPostal !== '' ? $cleanPostal[0] : '';

    $zone = 'central_nl';
    if ($firstChar === 'C' || $cleanProv === 'PE') $zone = 'pei';
    elseif (in_array($firstChar, ['B', 'E'], true) || in_array($cleanProv, ['NS', 'NB'], true)) $zone = 'maritimes';
    elseif (in_array($firstChar, ['X', 'Y'], true) || in_array($cleanProv, ['YT', 'NT', 'NU'], true)) $zone = 'north';
    elseif (in_array($firstChar, ['R', 'S', 'T', 'V'], true) || in_array($cleanProv, ['MB', 'SK', 'AB', 'BC'], true)) $zone = 'west';

    $zoneRates = [
        'pei' => ['eta' => '1–3 business days', 'rates' => ['small' => 12.95, 'vertical' => 12.95, 'medium' => 13.95, 'large' => 14.95, 'extra_large' => 16.95]],
        'maritimes' => ['eta' => '2–4 business days', 'rates' => ['small' => 15.95, 'vertical' => 15.95, 'medium' => 16.95, 'large' => 18.95, 'extra_large' => 21.95]],
        'central_nl' => ['eta' => '3–6 business days', 'rates' => ['small' => 18.95, 'vertical' => 18.95, 'medium' => 20.95, 'large' => 22.95, 'extra_large' => 26.95]],
        'west' => ['eta' => '5–8 business days', 'rates' => ['small' => 21.95, 'vertical' => 21.95, 'medium' => 23.95, 'large' => 25.95, 'extra_large' => 29.95]],
        'north' => ['eta' => '6–10 business days', 'rates' => ['small' => 26.95, 'vertical' => 26.95, 'medium' => 28.95, 'large' => 31.95, 'extra_large' => 35.95]],
    ];
    $zSpec = $zoneRates[$zone];
    $shippingCad = (float) ($zSpec['rates'][$sizeKey] ?? $zSpec['rates']['small']);
    $subtotalCad = round($plaqueSub + $shippingCad, 2);
    $hstCad = round($subtotalCad * 0.15, 2);
    $totalCad = round($subtotalCad + $hstCad, 2);

    echo json_encode([
        'success' => true,
        'data' => [
            'source' => 'canada_post_estimate',
            'carrier' => 'Canada Post',
            'service_code' => 'DOM.RP',
            'service_name' => 'Canada Post Regular Parcel',
            'shipping_cad' => $shippingCad,
            'estimated_days' => $zSpec['eta'],
            'weight_kg' => $spec['weight'],
            'plaque_subtotal_cad' => $plaqueSub,
            'subtotal_cad' => $subtotalCad,
            'hst_cad' => $hstCad,
            'total_cad' => $totalCad,
        ],
    ]);
    exit;
}

if (!$plaqueOrderingEnabled && in_array($action, ['create_order', 'confirm_helcim'], true)) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Online ordering for 3D Custom Plaques is temporarily paused during testing. Please contact us to order.',
    ]);
    exit;
}

if ($action === 'create_order') {
    $payload = [
        'customer_name'  => trim((string) ($input['customer_name'] ?? '')),
        'customer_email' => trim((string) ($input['customer_email'] ?? '')),
        'customer_phone'     => trim((string) ($input['customer_phone'] ?? '')),
        'plaque_type'        => trim((string) ($input['plaque_type'] ?? 'house')),
        'construction_style' => trim((string) ($input['construction_style'] ?? 'raised_acrylic')),
        'font_style'         => trim((string) ($input['font_style'] ?? 'athletic_block')),
        'primary_text'       => trim((string) ($input['primary_text'] ?? '')),
        'subtitle_text'      => trim((string) ($input['subtitle_text'] ?? '')),
        'acm_finish'         => trim((string) ($input['acm_finish'] ?? 'matte_black')),
        'acrylic_finish'     => trim((string) ($input['acrylic_finish'] ?? 'mirror_gold')),
        'sintra_color'       => trim((string) ($input['sintra_color'] ?? 'black')),
        'standoff_finish'    => trim((string) ($input['standoff_finish'] ?? 'silver')),
        'size'               => trim((string) ($input['size'] ?? 'medium')),
        'payment_method'     => trim((string) ($input['payment_method'] ?? 'helcim')),
        'delivery_method'        => trim((string) ($input['delivery_method'] ?? 'pickup')),
        'shipping_address_line1' => trim((string) ($input['shipping_address_line1'] ?? '')),
        'shipping_address_line2' => trim((string) ($input['shipping_address_line2'] ?? '')),
        'shipping_city'          => trim((string) ($input['shipping_city'] ?? '')),
        'shipping_province'      => trim((string) ($input['shipping_province'] ?? '')),
        'shipping_postal_code'   => trim((string) ($input['shipping_postal_code'] ?? '')),
        'shipping_country'       => trim((string) ($input['shipping_country'] ?? 'Canada')),
        'shipping_instructions'  => trim((string) ($input['shipping_instructions'] ?? '')),
        'preview_image'          => !empty($input['preview_image']) ? (string) $input['preview_image'] : null,
        'idempotency_key'        => trim((string) ($input['idempotency_key'] ?? '')),
    ];

    if (empty($payload['customer_name']) || empty($payload['customer_email']) || empty($payload['primary_text'])) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Please enter your primary plaque text, full name, and email address.',
        ]);
        exit;
    }

    if ($payload['delivery_method'] === 'shipping' && (empty($payload['shipping_address_line1']) || empty($payload['shipping_city']) || empty($payload['shipping_province']) || empty($payload['shipping_postal_code']))) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Please provide your shipping street address, city, province, and postal code.',
        ]);
        exit;
    }

    if (!filter_var($payload['customer_email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a valid email address.',
        ]);
        exit;
    }

    $res = PortalApiClient::createPlaqueOrder($payload);

    if (!empty($res['success']) && !empty($res['data']['success'])) {
        $apiData = $res['data']['data'] ?? [];

        // Note: Pou Technologies Client Portal API already dispatches CustomPlaqueOrderMail
        // with the embedded & attached 3D design image. Do not send a duplicate email here.

        echo json_encode([
            'success' => true,
            'data'    => $apiData,
        ]);
        exit;
    }

    // Seamless Sandbox Fallback: ONLY when Helcim token is explicitly unconfigured on the portal account
    $errMsg = (string) ($res['data']['message'] ?? $res['error'] ?? '');
    if (strpos($errMsg, 'Helcim API Token is not configured') !== false) {
        $testOrderNum = 'PLP-TEST-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $basePrices = ['small' => 60.00, 'medium' => 70.00, 'large' => 80.00, 'extra_large' => 90.00, 'vertical' => 60.00];
        $plaqueSub = (float) ($basePrices[$payload['size']] ?? 60.00);
        if ($payload['construction_style'] === 'cnc_cut_acm') {
            $plaqueSub += (in_array($payload['size'], ['large', 'extra_large'], true) ? 15.00 : 10.00);
        }
        $shippingCad = ($payload['delivery_method'] === 'shipping') ? 15.95 : 0.00;
        $subtotalCad = round($plaqueSub + $shippingCad, 2);
        $hstCad = round($subtotalCad * 0.15, 2);
        $totalCad = round($subtotalCad + $hstCad, 2);

        echo json_encode([
            'success' => true,
            'data' => [
                'order_id' => 99999,
                'order_number' => $testOrderNum,
                'checkout_token' => 'test_helcim_' . bin2hex(random_bytes(16)),
                'secret_token' => 'test_secret_' . bin2hex(random_bytes(8)),
                'plaque_subtotal_cad' => $plaqueSub,
                'shipping_cad' => $shippingCad,
                'subtotal_cad' => $subtotalCad,
                'hst_cad' => $hstCad,
                'total_cad' => $totalCad,
                'is_test_mode' => true,
            ],
        ]);
        exit;
    }

    http_response_code($res['http_code'] >= 400 ? $res['http_code'] : 422);
    echo json_encode([
        'success' => false,
        'message' => $errMsg ?: 'Unable to process your order right now. Please try again or choose Interac e-Transfer.',
        'errors'  => $res['data']['errors'] ?? null,
    ]);
    exit;
}

if ($action === 'confirm_helcim') {
    $payload = [
        'order_id'         => (int) ($input['order_id'] ?? 0),
        'order_number'     => trim((string) ($input['order_number'] ?? '')),
        'transaction_data'   => is_array($input['transaction_data'] ?? null) ? $input['transaction_data'] : [],
        'plaque_type'        => trim((string) ($input['plaque_type'] ?? 'house')),
        'construction_style' => trim((string) ($input['construction_style'] ?? '')),
        'font_style'         => trim((string) ($input['font_style'] ?? '')),
        'primary_text'       => trim((string) ($input['primary_text'] ?? '')),
        'subtitle_text'      => trim((string) ($input['subtitle_text'] ?? '')),
        'acm_finish'         => trim((string) ($input['acm_finish'] ?? '')),
        'acrylic_finish'     => trim((string) ($input['acrylic_finish'] ?? '')),
        'sintra_color'       => trim((string) ($input['sintra_color'] ?? '')),
        'standoff_finish'    => trim((string) ($input['standoff_finish'] ?? '')),
        'delivery_method'    => trim((string) ($input['delivery_method'] ?? 'pickup')),
        'shipping_address_line1' => trim((string) ($input['shipping_address_line1'] ?? '')),
        'shipping_address_line2' => trim((string) ($input['shipping_address_line2'] ?? '')),
        'shipping_city'      => trim((string) ($input['shipping_city'] ?? '')),
        'shipping_province'  => trim((string) ($input['shipping_province'] ?? '')),
        'shipping_postal_code' => trim((string) ($input['shipping_postal_code'] ?? '')),
        'shipping_country'   => trim((string) ($input['shipping_country'] ?? 'Canada')),
        'shipping_instructions' => trim((string) ($input['shipping_instructions'] ?? '')),
        'size'               => trim((string) ($input['size'] ?? '')),
        'preview_image'      => !empty($input['preview_image']) ? (string) $input['preview_image'] : null,
    ];

    if ($payload['order_id'] <= 0 || empty($payload['order_number'])) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Missing order reference for Helcim confirmation.',
        ]);
        exit;
    }

    $res = PortalApiClient::confirmPlaqueHelcim($payload);

    if (!empty($res['success']) && !empty($res['data']['success'])) {
        $apiData = $res['data']['data'] ?? [];

        // Note: Pou Technologies Client Portal API already dispatches CustomPlaqueOrderMail
        // upon Helcim payment confirmation. Do not send a duplicate email here.

        echo json_encode([
            'success' => true,
            'data'    => $apiData,
        ]);
        exit;
    }

    // Seamless Sandbox Confirmation Fallback (only for offline sandbox test sessions)
    if ($payload['order_id'] === 99999 && strpos($payload['order_number'], 'PLP-TEST-') === 0) {
        $txData = $payload['transaction_data'] ?? [];
        $txId = $txData['data']['transactionId'] ?? $txData['transactionId'] ?? ('TX-TEST-' . rand(100000, 999999));

        $testConfirmData = array_merge($input, [
            'transaction_id' => $txId,
            'status' => 'paid',
            'payment_status' => 'paid',
            'payment_method' => 'helcim (Sandbox Test)',
        ]);

        sendPlaqueNotificationEmail($testConfirmData);

        echo json_encode([
            'success' => true,
            'data'    => $testConfirmData,
        ]);
        exit;
    }

    $errMsg = $res['data']['message']
        ?? $res['error']
        ?? 'Could not confirm Helcim payment.';

    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => $errMsg,
    ]);
    exit;
}

http_response_code(400);
echo json_encode([
    'success' => false,
    'message' => 'Invalid action specified.',
]);
