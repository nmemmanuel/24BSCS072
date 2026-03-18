<?php
// payment_callback.php  –  Flutterwave redirect handler
require_once __DIR__ . '/includes/functions.php';

$status   = $_GET['status'] ?? '';
$txRef    = sanitize($_GET['tx_ref'] ?? '');
$transId  = sanitize($_GET['transaction_id'] ?? '');

if ($status !== 'successful' || !$txRef || !$transId) {
    setFlash('error', 'Payment failed or was cancelled. Please try again.');
    redirect('/shop.php');
}

// Verify with Flutterwave
$ch = curl_init("https://api.flutterwave.com/v3/transactions/{$transId}/verify");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . FLW_SECRET_KEY],
]);
$response = json_decode(curl_exec($ch), true);
curl_close($ch);

$db = getDB();

if (($response['status'] ?? '') === 'success' && ($response['data']['status'] ?? '') === 'successful') {
    $txData = $response['data'];
    // Match order
    $order = $db->prepare("SELECT * FROM orders WHERE order_number = ?");
    $order->execute([$txRef]);
    $order = $order->fetch();

    if ($order && (int)$txData['amount'] >= (int)$order['total']) {
        // Update order payment status
        $db->prepare("UPDATE orders SET payment_status = 'paid', order_status = 'processing', flutterwave_ref = ? WHERE id = ?")
           ->execute([$transId, $order['id']]);
        setFlash('success', "Payment confirmed! 🎉 Order #{$order['order_number']} is being processed.");
        redirect('/order_success.php?order=' . $order['order_number']);
    }
}

setFlash('error', 'We could not verify your payment. Please contact us via WhatsApp.');
redirect('/cart.php');
