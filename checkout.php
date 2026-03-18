<?php
// ============================================================
//  checkout.php  –  Checkout with delivery + payment
// ============================================================
require_once __DIR__ . '/includes/functions.php';

$items = getCartItems();
if (empty($items)) redirect('/cart.php');

$db = getDB();

// Delivery zones for dropdown
$zones = $db->query("SELECT * FROM delivery_zones ORDER BY district")->fetchAll();
$subtotal = getCartTotal();

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name    = sanitize($_POST['del_name']);
    $email   = sanitize($_POST['del_email']);
    $phone   = sanitize($_POST['del_phone']);
    $address = sanitize($_POST['del_address']);
    $district = sanitize($_POST['district']);
    $notes   = sanitize($_POST['notes'] ?? '');

    // Get delivery fee
    $zone = $db->prepare("SELECT * FROM delivery_zones WHERE district = ?");
    $zone->execute([$district]);
    $zoneData = $zone->fetch();
    $deliveryFee = $zoneData ? $zoneData['fee'] : 50000;

    $total = $subtotal + $deliveryFee;
    $orderNumber = generateOrderNumber();

    // Save order
    $stmt = $db->prepare("
        INSERT INTO orders (user_id, order_number, guest_name, guest_email, guest_phone,
                            delivery_address, district, delivery_fee, subtotal, total, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_SESSION['user_id'] ?? null,
        $orderNumber,
        isLoggedIn() ? null : $name,
        isLoggedIn() ? null : $email,
        $phone,
        $address,
        $district,
        $deliveryFee,
        $subtotal,
        $total,
        $notes
    ]);
    $orderId = $db->lastInsertId();

    // Save order items
    foreach ($items as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $stmt = $db->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, variant_info, quantity, unit_price, subtotal)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $orderId, $item['product_id'], $item['name'],
            $item['variant_info'], $item['quantity'],
            $price, $price * $item['quantity']
        ]);
        // Decrement stock
        $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?")
           ->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
    }

    // Clear cart
    $sid = getSessionId();
    $uid = $_SESSION['user_id'] ?? null;
    if ($uid) {
        $db->prepare("DELETE FROM carts WHERE user_id = ?")->execute([$uid]);
    } else {
        $db->prepare("DELETE FROM carts WHERE session_id = ?")->execute([$sid]);
    }

    // Initiate Flutterwave payment
    $customerEmail = isLoggedIn() ? ($_SESSION['user_email'] ?? $email) : $email;
    $customerName  = isLoggedIn() ? ($_SESSION['user_name'] ?? $name) : $name;

    $flwPayload = [
        'tx_ref'          => $orderNumber,
        'amount'          => $total,
        'currency'        => 'UGX',
        'redirect_url'    => SITE_URL . '/payment_callback.php',
        'customer'        => ['email' => $customerEmail, 'phonenumber' => $phone, 'name' => $customerName],
        'customizations'  => ['title' => SITE_NAME, 'description' => "Order $orderNumber", 'logo' => SITE_URL . '/assets/images/logo.png'],
        'meta'            => ['order_id' => $orderId],
    ];

    $ch = curl_init('https://api.flutterwave.com/v3/payments');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($flwPayload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Authorization: Bearer ' . FLW_SECRET_KEY],
    ]);
    $response = json_decode(curl_exec($ch), true);
    curl_close($ch);

    if (isset($response['data']['link'])) {
        // Send confirmation email
        $orderData = $db->prepare("SELECT * FROM orders WHERE id = ?")->execute([$orderId]) ? 
                     $db->query("SELECT * FROM orders WHERE id = $orderId")->fetch() : [];
        sendEmail($customerEmail, "Order Confirmed – $orderNumber", orderConfirmationEmail(['order_number'=>$orderNumber,'delivery_address'=>$address,'district'=>$district,'delivery_fee'=>$deliveryFee,'total'=>$total], $items));
        header('Location: ' . $response['data']['link']);
        exit;
    } else {
        // Fallback: payment failed to initialise – go to COD / manual
        setFlash('error', 'Payment gateway error. Please try again or contact us on WhatsApp.');
        redirect('/checkout.php');
    }
}

$pageTitle = 'Checkout – ' . SITE_NAME;
include __DIR__ . '/views/partials/header.php';
$user = null;
if (isLoggedIn()) {
    $user = $db->prepare("SELECT * FROM users WHERE id = ?");
    $user->execute([$_SESSION['user_id']]);
    $user = $user->fetch();
}
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-display text-3xl font-black text-dark mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form method="POST" id="checkoutForm">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <!-- Contact Info -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
                    <h2 class="font-semibold text-dark mb-5 flex items-center gap-2">
                        <span class="w-7 h-7 bg-gold rounded-full text-white text-sm flex items-center justify-center font-bold">1</span>
                        Contact Information
                    </h2>
                    <?php if (!isLoggedIn()): ?>
                    <p class="text-sm text-gray-500 mb-4">
                        Already have an account? <a href="<?= SITE_URL ?>/login.php?redirect=/checkout.php" class="text-gold font-semibold hover:underline">Login</a>
                    </p>
                    <?php endif; ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Full Name *</label>
                            <input type="text" name="del_name" required
                                   value="<?= $user ? sanitize($user['name']) : '' ?>"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Phone *</label>
                            <input type="tel" name="del_phone" required
                                   value="<?= $user ? sanitize($user['phone']) : '' ?>"
                                   placeholder="+256 700 000 000"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-dark mb-1">Email *</label>
                            <input type="email" name="del_email" required
                                   value="<?= $user ? sanitize($user['email']) : '' ?>"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                        </div>
                    </div>
                </div>

                <!-- Delivery Address -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
                    <h2 class="font-semibold text-dark mb-5 flex items-center gap-2">
                        <span class="w-7 h-7 bg-gold rounded-full text-white text-sm flex items-center justify-center font-bold">2</span>
                        Delivery Address
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">District / Location *</label>
                            <select id="districtSelect" name="district" required onchange="updateDeliveryFee()"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none">
                                <option value="">Select your district...</option>
                                <?php foreach ($zones as $z): ?>
                                <option value="<?= sanitize($z['district']) ?>" <?= ($user['district'] ?? '') === $z['district'] ? 'selected' : '' ?>>
                                    <?= sanitize($z['district']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3 bg-stone-50 rounded-xl p-4 text-sm">
                            <div>
                                <p class="text-gray-400 text-xs">Delivery Fee</p>
                                <p id="deliveryFeeDisplay" class="font-bold text-dark">Select district</p>
                                <input type="hidden" id="deliveryFeeHidden" name="delivery_fee" value="0">
                            </div>
                            <div>
                                <p class="text-gray-400 text-xs">Estimated Days</p>
                                <p id="deliveryDaysDisplay" class="font-bold text-dark">—</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Full Delivery Address *</label>
                            <textarea name="del_address" required rows="3"
                                      placeholder="Plot/House number, Street, Area/Suburb..."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none resize-none"><?= $user ? sanitize($user['address'] ?? '') : '' ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-dark mb-1">Order Notes (optional)</label>
                            <textarea name="notes" rows="2" placeholder="Special delivery instructions, colour preferences, etc."
                                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-gold/30 outline-none resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <h2 class="font-semibold text-dark mb-4 flex items-center gap-2">
                        <span class="w-7 h-7 bg-gold rounded-full text-white text-sm flex items-center justify-center font-bold">3</span>
                        Payment
                    </h2>
                    <div class="bg-stone-50 rounded-xl p-4 flex items-center gap-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/98/Flutterwave_Logo.png/200px-Flutterwave_Logo.png" 
                             alt="Flutterwave" class="h-8">
                        <div>
                            <p class="text-sm font-semibold text-dark">Flutterwave Secure Payment</p>
                            <p class="text-xs text-gray-400">MTN MoMo · Airtel Money · Visa · Mastercard</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-3">You'll be redirected to Flutterwave's secure payment page after placing your order.</p>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sticky top-24">
                <h2 class="font-semibold text-dark mb-5">Your Order</h2>
                <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                    <?php foreach ($items as $item): ?>
                    <?php $price = $item['discount_price'] ?: $item['price']; ?>
                    <div class="flex items-center gap-3">
                        <img src="<?= getProductImage($item) ?>" alt="" class="w-14 h-14 object-cover rounded-lg flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-dark line-clamp-1"><?= sanitize($item['name']) ?></p>
                            <p class="text-xs text-gray-400">Qty: <?= $item['quantity'] ?></p>
                        </div>
                        <p class="text-sm font-bold text-dark flex-shrink-0"><?= formatPrice($price * $item['quantity']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span id="checkoutSubtotal" class="font-semibold" data-value="<?= $subtotal ?>"><?= formatPrice($subtotal) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Delivery</span>
                        <span id="deliveryFeeDisplay2" class="font-semibold text-gray-400">TBD</span>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-4 mt-4">
                    <div class="flex justify-between font-bold text-lg mb-6">
                        <span>Total</span>
                        <span id="grandTotal" class="text-gold"><?= formatPrice($subtotal) ?></span>
                    </div>
                    <button type="submit" form="checkoutForm" class="btn-gold w-full justify-center text-base">
                        <i class="fas fa-lock"></i> Place Order & Pay
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-3">
                        <i class="fas fa-shield-alt mr-1"></i>256-bit SSL encrypted
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Sync delivery fee display to sidebar too
const origUpdate = updateDeliveryFee;
function updateDeliveryFee() {
    const district = document.getElementById('districtSelect')?.value;
    if (!district) return;
    fetch('/furniture_site/api/delivery.php?district=' + encodeURIComponent(district))
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('deliveryFeeDisplay').textContent = 'USh ' + data.fee.toLocaleString();
            document.getElementById('deliveryFeeDisplay2').textContent = 'USh ' + data.fee.toLocaleString();
            document.getElementById('deliveryDaysDisplay').textContent = data.days + ' day(s)';
            document.getElementById('deliveryFeeHidden').value = data.fee;
            const subtotal = parseFloat(document.getElementById('checkoutSubtotal').dataset.value);
            document.getElementById('grandTotal').textContent = 'USh ' + (subtotal + data.fee).toLocaleString();
        }
    });
}
</script>

<?php include __DIR__ . '/views/partials/footer.php'; ?>
