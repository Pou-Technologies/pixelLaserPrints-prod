<?php
/**
 * AJAX Checkout Bridge for Pixel Laser Prints Minimalist Online Store.
 * Verifies product prices against the Client Portal catalog, supports HelcimPay.js,
 * Interac e-Transfer, and Pay on Pickup, and dispatches confirmation emails via Client Portal.
 */
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

require_once __DIR__ . '/config.php';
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

$action = trim((string) ($input['action'] ?? 'create_order'));

/**
 * Send a branded HTML + plain-text purchase confirmation email directly from noreply@pixellaserprints.ca
 * containing the Order Number, payment instructions, itemized summary, and Shipping or Store Pickup details.
 */
function sendStoreCustomerConfirmationEmail(array $info): bool
{
    $to = trim((string) ($info['customer_email'] ?? ''));
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $fromEmail = defined('COMPANY_NOREPLY_EMAIL') ? COMPANY_NOREPLY_EMAIL : 'noreply@pixellaserprints.ca';
    $replyEmail = defined('COMPANY_EMAIL') ? COMPANY_EMAIL : 'sales@pixellaserprints.ca';
    $companyName = defined('COMPANY_NAME') ? COMPANY_NAME : 'Pixel Laser Prints';
    $pickupAddress = defined('COMPANY_FULL_ADDRESS') ? COMPANY_FULL_ADDRESS : '180 Belvedere Ave, Charlottetown, PEI, C1A 2Z1, Canada';

    $orderId = (string) ($info['order_id'] ?? '');
    $tracking = (string) ($info['tracking_number'] ?? ('#' . $orderId));
    $customerName = trim((string) ($info['customer_name'] ?? 'Customer')) ?: 'Customer';
    $customerPhone = trim((string) ($info['customer_phone'] ?? ''));
    $deliveryType = strtolower((string) ($info['delivery_type'] ?? 'pickup')) === 'shipping' ? 'shipping' : 'pickup';
    $shipAddr = trim((string) ($info['shipping_address'] ?? ''));
    $shipCity = trim((string) ($info['shipping_city'] ?? ''));
    $shipPostal = trim((string) ($info['shipping_postal_code'] ?? ''));
    $paymentMethod = strtolower((string) ($info['payment_method'] ?? 'interac'));
    $paymentStatus = strtolower((string) ($info['payment_status'] ?? 'pending'));
    $txId = trim((string) ($info['transaction_id'] ?? ''));
    $notes = trim((string) ($info['notes'] ?? ''));
    $items = is_array($info['items'] ?? null) ? $info['items'] : [];
    $subtotal = (float) ($info['subtotal'] ?? 0);
    $taxAmount = (float) ($info['tax_amount'] ?? 0);
    $total = (float) ($info['total'] ?? 0);

    $isPaid = ($paymentStatus === 'paid' && $paymentMethod === 'helcim');
    $headline = $isPaid ? 'Purchase Successful!' : 'Order Confirmed!';
    $subject = "{$companyName} — {$headline} (Order #{$orderId} / {$tracking})";

    $esc = static fn ($s): string => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

    if ($isPaid) {
        $paymentTitle = 'Payment Confirmed (Credit / Debit Card)';
        $paymentText = 'Your payment was processed successfully via Helcim.' . ($txId !== '' ? " Transaction ID: {$txId}." : '');
    } elseif ($paymentMethod === 'pay_on_pickup') {
        $paymentTitle = 'Payment Instructions: Pay on Pickup';
        $paymentText = 'Your order has been reserved. Please complete payment at our studio when picking up your items.';
    } else {
        $paymentTitle = 'Payment Instructions: Interac e-Transfer';
        $paymentText = 'Please send an Interac e-Transfer of $' . number_format($total, 2) . " CAD to {$replyEmail} referencing {$tracking} so we can begin processing your order.";
    }

    $fullShipLine = trim(implode(', ', array_filter([$shipAddr, $shipCity, $shipPostal])));
    if ($deliveryType === 'shipping') {
        $fulfillmentHeading = 'Shipping Details';
        $fulfillmentText = "Delivery Method: Direct Shipping\nRecipient: {$customerName}\nAddress: " . ($fullShipLine ?: 'Provided with order');
        if ($customerPhone !== '') {
            $fulfillmentText .= "\nPhone: {$customerPhone}";
        }
        $fulfillmentNote = 'We will send you tracking details as soon as your package ships.';
    } else {
        $fulfillmentHeading = 'Store Pickup Details';
        $fulfillmentText = "Delivery Method: Pick up in Store (Free)\nLocation: {$pickupAddress}";
        $fulfillmentNote = "Please wait for our Ready for Pickup email and bring your Order Number (#{$orderId}) / Reference ({$tracking}).";
    }

    // Build Plain-Text Version
    $textLines = [
        "{$companyName} - {$headline}",
        "=========================================",
        "Hello {$customerName},",
        "",
        "Thank you for your purchase! Here are your order details and next steps:",
        "",
        "Order Number : #{$orderId}",
        "Reference    : {$tracking}",
        "",
        "--- {$paymentTitle} ---",
        $paymentText,
        "",
        "--- {$fulfillmentHeading} ---",
        $fulfillmentText,
        $fulfillmentNote,
        "",
        "--- Order Summary ---",
    ];
    foreach ($items as $it) {
        $q = max(1, (int) ($it['quantity'] ?? 1));
        $p = (float) ($it['price'] ?? 0);
        $nm = (string) ($it['name'] ?? 'Store Item');
        $textLines[] = sprintf('- %dx %s : $%s CAD', $q, $nm, number_format($p * $q, 2));
    }
    $textLines[] = '';
    if ($subtotal > 0) {
        $textLines[] = 'Subtotal : $' . number_format($subtotal, 2) . ' CAD';
    }
    if ($taxAmount > 0) {
        $textLines[] = 'HST (15%): $' . number_format($taxAmount, 2) . ' CAD';
    }
    $textLines[] = 'Total    : $' . number_format($total, 2) . ' CAD';
    if ($notes !== '') {
        $textLines[] = '';
        $textLines[] = "Order Notes: {$notes}";
    }
    $textLines[] = '';
    $textLines[] = "Questions? Contact us at {$replyEmail}";
    $textBody = implode("\r\n", $textLines);

    // Build HTML Version
    $rowsHtml = '';
    foreach ($items as $it) {
        $q = max(1, (int) ($it['quantity'] ?? 1));
        $p = (float) ($it['price'] ?? 0);
        $nm = $esc($it['name'] ?? 'Store Item');
        $lineTotal = number_format($p * $q, 2);
        $rowsHtml .= "<tr><td style=\"padding:8px 0;border-bottom:1px solid #e5e7eb;color:#111827;\">{$nm}</td>"
            . "<td style=\"padding:8px 6px;border-bottom:1px solid #e5e7eb;text-align:center;color:#374151;\">{$q}</td>"
            . "<td style=\"padding:8px 0;border-bottom:1px solid #e5e7eb;text-align:right;font-weight:600;color:#111827;\">\${$lineTotal}</td></tr>";
    }

    $fulfillmentHtml = $deliveryType === 'shipping'
        ? "<div><strong>Method:</strong> Direct Shipping</div>"
            . "<div><strong>Recipient:</strong> " . $esc($customerName) . "</div>"
            . "<div><strong>Address:</strong> " . $esc($fullShipLine ?: 'Provided with order') . "</div>"
            . ($customerPhone !== '' ? "<div><strong>Phone:</strong> " . $esc($customerPhone) . "</div>" : '')
        : "<div><strong>Method:</strong> Pick up in Store (Free)</div>"
            . "<div><strong>Location:</strong> " . $esc($pickupAddress) . "</div>";

    $htmlBody = '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">'
        . '<div style="max-width:580px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">'
        . '<div style="background:#0a0a0a;padding:22px 28px;color:#ffffff;">'
        . '<div style="font-size:12px;letter-spacing:1.4px;text-transform:uppercase;color:#f3d467;font-weight:700;">' . $esc($companyName) . '</div>'
        . '<h1 style="margin:6px 0 0;font-size:22px;font-weight:700;color:#ffffff;">' . $esc($headline) . '</h1>'
        . '</div>'
        . '<div style="padding:26px 28px;font-size:14px;line-height:1.55;">'
        . '<p style="margin-top:0;">Hello <strong>' . $esc($customerName) . '</strong>,</p>'
        . '<p>Thank you for your purchase! We have received your order and our Charlottetown studio is preparing it. Keep this email for your records.</p>'
        . '<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;margin:18px 0;">'
        . '<div style="margin-bottom:4px;"><strong>Order Number:</strong> #' . $esc($orderId) . '</div>'
        . '<div><strong>Reference:</strong> <span style="font-family:monospace;font-weight:700;">' . $esc($tracking) . '</span></div>'
        . '</div>'
        . '<div style="background:#fffdf5;border:1px solid #f3d467;border-radius:8px;padding:14px 16px;margin:18px 0;">'
        . '<div style="font-weight:700;margin-bottom:4px;color:#111827;">' . $esc($paymentTitle) . '</div>'
        . '<div style="color:#374151;font-size:13px;">' . $esc($paymentText) . '</div>'
        . '</div>'
        . '<div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:14px 16px;margin:18px 0;font-size:13px;">'
        . '<div style="font-weight:700;margin-bottom:6px;font-size:14px;">' . $esc($fulfillmentHeading) . '</div>'
        . $fulfillmentHtml
        . '<div style="margin-top:8px;color:#4b5563;font-style:italic;">' . $esc($fulfillmentNote) . '</div>'
        . '</div>'
        . ($rowsHtml !== '' ? '<table style="width:100%;border-collapse:collapse;font-size:13px;margin:18px 0 10px;"><thead><tr>'
            . '<th style="text-align:left;padding:6px 0;border-bottom:2px solid #111827;">Item</th>'
            . '<th style="text-align:center;padding:6px;border-bottom:2px solid #111827;">Qty</th>'
            . '<th style="text-align:right;padding:6px 0;border-bottom:2px solid #111827;">Subtotal</th>'
            . '</tr></thead><tbody>' . $rowsHtml . '</tbody></table>' : '')
        . '<div style="text-align:right;font-size:13px;margin-top:10px;">'
        . ($subtotal > 0 ? '<div>Subtotal: <strong>$' . number_format($subtotal, 2) . ' CAD</strong></div>' : '')
        . ($taxAmount > 0 ? '<div>HST (15%): <strong>$' . number_format($taxAmount, 2) . ' CAD</strong></div>' : '')
        . '<div style="font-size:16px;margin-top:4px;">Total: <strong>$' . number_format($total, 2) . ' CAD</strong></div>'
        . '</div>'
        . ($notes !== '' ? '<p style="margin-top:18px;font-size:12px;color:#4b5563;"><strong>Order Notes:</strong> ' . $esc($notes) . '</p>' : '')
        . '<hr style="border:none;border-top:1px solid #e5e7eb;margin:22px 0;">'
        . '<p style="font-size:12px;color:#6b7280;margin:0;">This is an automated confirmation sent from ' . $esc($fromEmail) . '. For questions about your order, please contact <a href="mailto:' . $esc($replyEmail) . '" style="color:#111827;">' . $esc($replyEmail) . '</a>.</p>'
        . '</div></div></body></html>';

    $boundary = 'plp_' . md5((string) microtime(true) . $tracking);
    $headers = [
        "From: {$companyName} <{$fromEmail}>",
        "Reply-To: {$replyEmail}",
        "MIME-Version: 1.0",
        "Content-Type: multipart/alternative; boundary=\"{$boundary}\"",
        "X-Mailer: PHP/" . phpversion(),
    ];

    $message = "--{$boundary}\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: 8bit\r\n\r\n"
        . $textBody . "\r\n\r\n"
        . "--{$boundary}\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . "Content-Transfer-Encoding: 8bit\r\n\r\n"
        . $htmlBody . "\r\n\r\n"
        . "--{$boundary}--";

    return (bool) @mail($to, $subject, $message, implode("\r\n", $headers), "-f{$fromEmail}");
}

if ($action === 'confirm_helcim') {
    $orderId = (int) ($input['order_id'] ?? 0);
    $trackingNumber = trim((string) ($input['tracking_number'] ?? ''));
    $transactionData = is_array($input['transaction_data'] ?? null) ? $input['transaction_data'] : [];

    if ($orderId <= 0) {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Missing store order reference for payment confirmation.',
        ]);
        exit;
    }

    $portalRes = PortalApiClient::confirmStoreHelcim([
        'order_id' => $orderId,
        'tracking_number' => $trackingNumber,
        'transaction_data' => $transactionData,
        'notification_email' => COMPANY_EMAIL,
        'from_email' => COMPANY_NOREPLY_EMAIL,
        'handle_local_customer_email' => true,
    ]);

    if (empty($portalRes['success']) || empty($portalRes['data']['success'])) {
        $errMsg = $portalRes['data']['message'] ?? ($portalRes['error'] ?? 'Could not verify Helcim payment. Please contact us.');
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => $errMsg,
        ]);
        exit;
    }

    $orderData = $portalRes['data']['data'] ?? [];
    $customerEmailDeferred = !empty($orderData['customer_email_deferred']);
    $customerEmail = (string) ($orderData['customer_email'] ?? ($input['customer_email'] ?? ''));

    if ($customerEmailDeferred && empty($portalRes['data']['deduplicated'])) {
        sendStoreCustomerConfirmationEmail([
            'order_id' => $orderData['order_id'] ?? $orderId,
            'tracking_number' => $orderData['tracking_number'] ?? $trackingNumber,
            'customer_name' => $orderData['customer_name'] ?? ($input['customer_name'] ?? 'Customer'),
            'customer_email' => $customerEmail,
            'customer_phone' => $orderData['customer_phone'] ?? ($input['customer_phone'] ?? ''),
            'delivery_type' => $orderData['delivery_type'] ?? ($input['delivery_type'] ?? 'pickup'),
            'shipping_address' => $orderData['shipping_address'] ?? ($input['shipping_address'] ?? ''),
            'shipping_city' => $orderData['shipping_city'] ?? ($input['shipping_city'] ?? ''),
            'shipping_postal_code' => $orderData['shipping_postal_code'] ?? ($input['shipping_postal_code'] ?? ''),
            'payment_method' => 'helcim',
            'payment_status' => 'paid',
            'transaction_id' => $orderData['transaction_id'] ?? '',
            'subtotal' => $orderData['subtotal'] ?? ($input['subtotal'] ?? 0),
            'tax_amount' => $orderData['tax_amount'] ?? ($input['tax_amount'] ?? 0),
            'total' => $orderData['total'] ?? ($input['total'] ?? 0),
            'items' => is_array($orderData['items'] ?? null) ? $orderData['items'] : (is_array($input['items'] ?? null) ? $input['items'] : []),
            'notes' => (string) ($input['notes'] ?? ''),
        ]);
    }

    echo json_encode([
        'success' => true,
        'order_id' => $orderData['order_id'] ?? $orderId,
        'tracking_number' => $orderData['tracking_number'] ?? $trackingNumber,
        'transaction_id' => $orderData['transaction_id'] ?? 'CONFIRMED',
        'status' => $orderData['status'] ?? 'confirmed',
        'payment_status' => 'paid',
        'payment_method' => 'helcim',
        'customer_name' => $orderData['customer_name'] ?? ($input['customer_name'] ?? ''),
        'customer_email' => $customerEmail,
        'delivery_type' => $orderData['delivery_type'] ?? ($input['delivery_type'] ?? 'pickup'),
        'shipping_address' => $orderData['shipping_address'] ?? ($input['shipping_address'] ?? ''),
        'shipping_city' => $orderData['shipping_city'] ?? ($input['shipping_city'] ?? ''),
        'shipping_postal_code' => $orderData['shipping_postal_code'] ?? ($input['shipping_postal_code'] ?? ''),
        'total' => $orderData['total'] ?? null,
        'confirmation_email_from' => COMPANY_NOREPLY_EMAIL,
    ]);
    exit;
}

$customerName = trim((string) ($input['customer_name'] ?? ''));
$customerEmail = trim((string) ($input['customer_email'] ?? ''));
$customerPhone = trim((string) ($input['customer_phone'] ?? ''));
$deliveryType = ($input['delivery_type'] ?? 'pickup') === 'shipping' ? 'shipping' : 'pickup';
$shippingAddress = trim((string) ($input['shipping_address'] ?? ''));
$shippingCity = trim((string) ($input['shipping_city'] ?? ''));
$shippingPostalCode = trim((string) ($input['shipping_postal_code'] ?? ''));
$paymentMethod = in_array(($input['payment_method'] ?? ''), ['helcim', 'interac', 'pay_on_pickup'], true)
    ? $input['payment_method']
    : 'helcim';
$notes = trim((string) ($input['notes'] ?? ''));
$idempotencyKey = trim((string) ($input['idempotency_key'] ?? ''));
$rawItems = is_array($input['items'] ?? null) ? $input['items'] : [];

if ($customerName === '' || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your full name and a valid email address.',
    ]);
    exit;
}

if ($deliveryType === 'shipping' && ($shippingAddress === '' || $shippingCity === '' || $shippingPostalCode === '')) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Please complete your shipping street address, city, and postal code.',
    ]);
    exit;
}

if (empty($rawItems)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Your shopping bag is empty.',
    ]);
    exit;
}

$catalogRes = PortalApiClient::getStoreProducts(90);
$catalogProducts = [];
if (!empty($catalogRes['success']) && !empty($catalogRes['data']['data']['products'])) {
    foreach ($catalogRes['data']['data']['products'] as $p) {
        if (!empty($p['id'])) {
            $catalogProducts[(int) $p['id']] = $p;
        }
    }
}

$verifiedItems = [];
$subtotal = 0.0;

foreach ($rawItems as $row) {
    $qty = max(1, min(99, (int) ($row['quantity'] ?? 1)));
    $pid = !empty($row['product_id']) ? (int) $row['product_id'] : null;

    if ($pid && isset($catalogProducts[$pid])) {
        $product = $catalogProducts[$pid];
        if (empty($product['in_stock'])) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => '"' . ($product['name'] ?? 'Product') . '" is currently out of stock.',
            ]);
            exit;
        }

        $unitPrice = round((float) ($product['display_price'] ?? $product['price'] ?? 0), 2);
        $name = (string) ($product['name'] ?? ($row['name'] ?? 'Product'));
    } else {
        $unitPrice = round(max(0, (float) ($row['price'] ?? 0)), 2);
        $name = trim((string) ($row['name'] ?? 'Custom Store Item'));
        $pid = null;
    }

    if ($unitPrice <= 0) {
        continue;
    }

    $verifiedItems[] = [
        'product_id' => $pid,
        'name' => $name,
        'quantity' => $qty,
        'price' => $unitPrice,
    ];
    $subtotal += $unitPrice * $qty;
}

if (empty($verifiedItems)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'No valid purchasable items were found in your bag.',
    ]);
    exit;
}

$subtotal = round($subtotal, 2);
$taxAmount = round($subtotal * 0.15, 2);
$total = round($subtotal + $taxAmount, 2);

$paymentLabel = match ($paymentMethod) {
    'helcim' => 'Credit / Debit Card (Helcim)',
    'pay_on_pickup' => 'Pay on Pickup',
    default => 'Interac e-Transfer (' . COMPANY_EMAIL . ')',
};

$noteLines = [
    'Source: Pixel Laser Prints Minimalist Online Store',
    'Fulfillment: ' . ($deliveryType === 'shipping' ? 'Shipping' : 'Local Pickup (' . COMPANY_FULL_ADDRESS . ')'),
    'Payment Method: ' . $paymentLabel,
];
if ($notes !== '') {
    $noteLines[] = 'Customer Note: ' . $notes;
}

$portalPayload = [
    'customer_name' => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone !== '' ? $customerPhone : null,
    'subtotal' => $subtotal,
    'tax_amount' => $taxAmount,
    'total' => $total,
    'delivery_type' => $deliveryType,
    'shipping_address' => $deliveryType === 'shipping' ? $shippingAddress : null,
    'shipping_city' => $deliveryType === 'shipping' ? $shippingCity : null,
    'shipping_postal_code' => $deliveryType === 'shipping' ? $shippingPostalCode : null,
    'payment_method' => $paymentMethod,
    'sale_origin' => 'online_store',
    'notification_email' => COMPANY_EMAIL,
    'from_email' => COMPANY_NOREPLY_EMAIL,
    'handle_local_customer_email' => true,
    'notes' => implode("\n", $noteLines),
    'idempotency_key' => $idempotencyKey !== '' ? $idempotencyKey : null,
    'items' => $verifiedItems,
];

$portalRes = PortalApiClient::createOrder($portalPayload);
if (empty($portalRes['success']) || empty($portalRes['data']['success'])) {
    $errMsg = $portalRes['data']['message'] ?? ($portalRes['error'] ?? 'Could not place order right now. Please try again.');
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => $errMsg,
    ]);
    exit;
}

$orderData = $portalRes['data']['data'] ?? [];
$resolvedOrderId = $orderData['order_id'] ?? null;
$resolvedTracking = $orderData['tracking_number'] ?? ('PLP-' . ($resolvedOrderId ?? ''));

if ($paymentMethod !== 'helcim' && !empty($orderData['customer_email_deferred'])) {
    sendStoreCustomerConfirmationEmail([
        'order_id' => $resolvedOrderId,
        'tracking_number' => $resolvedTracking,
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'customer_phone' => $customerPhone,
        'delivery_type' => $deliveryType,
        'shipping_address' => $shippingAddress,
        'shipping_city' => $shippingCity,
        'shipping_postal_code' => $shippingPostalCode,
        'payment_method' => $paymentMethod,
        'payment_status' => $orderData['payment_status'] ?? 'pending',
        'subtotal' => $subtotal,
        'tax_amount' => $taxAmount,
        'total' => $total,
        'items' => $verifiedItems,
        'notes' => $notes,
    ]);
}

echo json_encode([
    'success' => true,
    'order_id' => $resolvedOrderId,
    'order_number' => $orderData['order_number'] ?? $resolvedOrderId,
    'tracking_number' => $resolvedTracking,
    'customer_name' => $customerName,
    'customer_email' => $customerEmail,
    'delivery_type' => $deliveryType,
    'shipping_address' => $shippingAddress,
    'shipping_city' => $shippingCity,
    'shipping_postal_code' => $shippingPostalCode,
    'subtotal' => $subtotal,
    'tax_amount' => $taxAmount,
    'total' => $total,
    'payment_method' => $paymentMethod,
    'payment_status' => $orderData['payment_status'] ?? 'pending',
    'checkout_token' => $orderData['checkout_token'] ?? null,
    'is_test_mode' => !empty($orderData['is_test_mode']),
    'interac_email' => COMPANY_EMAIL,
    'confirmation_email_from' => COMPANY_NOREPLY_EMAIL,
]);
