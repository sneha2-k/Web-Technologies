<?php
// ============================================================
// Exercise 8 – PHP Checkout Handler (UPDATED)
// ============================================================
session_start();

function clean($v) { return htmlspecialchars(strip_tags(trim($v))); }

$errors  = [];
$success = false;
$fd      = [];
$total   = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---- Personal Info ----
    $fn = clean($_POST['first_name'] ?? '');
    $ln = clean($_POST['last_name']  ?? '');
    $em = clean($_POST['email']      ?? '');
    $ph = clean($_POST['phone']      ?? '');

    if (empty($fn) || strlen($fn) < 2) $errors['first_name'] = 'First name required.';
    else $fd['first_name'] = $fn;

    if (empty($ln) || strlen($ln) < 2) $errors['last_name'] = 'Last name required.';
    else $fd['last_name'] = $ln;

    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Valid email required.';
    else $fd['email'] = $em;

    if (!preg_match('/^[6-9]\d{9}$/', $ph)) $errors['phone'] = 'Valid Indian mobile required.';
    else $fd['phone'] = $ph;

    // ---- Address ----
    $addr  = clean($_POST['address'] ?? '');
    $city  = clean($_POST['city'] ?? '');
    $state = clean($_POST['state'] ?? '');
    $pin   = clean($_POST['pin'] ?? '');

    if (!$addr)  $errors['address'] = 'Address required.';
    else $fd['address'] = $addr;

    if (!$city)  $errors['city'] = 'City required.';
    else $fd['city'] = $city;

    if (!$state) $errors['state'] = 'State required.';
    else $fd['state'] = $state;

    if (!preg_match('/^\d{6}$/', $pin)) $errors['pin'] = 'Enter valid PIN.';
    else $fd['pin'] = $pin;

    // ---- Payment ----
    $method = clean($_POST['payment_method'] ?? '');

    if (!in_array($method, ['card','upi','netbanking','cod'])) {
        $errors['payment_method'] = 'Select payment method.';
    } else {
        $fd['payment_method'] = $method;

        if ($method === 'card') {
            $cn  = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
            $exp = clean($_POST['card_expiry'] ?? '');
            $cvv = clean($_POST['card_cvv'] ?? '');
            $chn = clean($_POST['card_holder'] ?? '');

            if (!preg_match('/^\d{16}$/', $cn)) $errors['card_number'] = 'Invalid card number.';
            if (!preg_match('/^\d{2}\/\d{2}$/', $exp)) $errors['card_expiry'] = 'Invalid expiry.';
            if (!preg_match('/^\d{3,4}$/', $cvv)) $errors['card_cvv'] = 'Invalid CVV.';
            if (!$chn) $errors['card_holder'] = 'Card holder required.';

            $fd['card_last4'] = substr($cn, -4);
        }

        if ($method === 'upi') {
            $uid = clean($_POST['upi_id'] ?? '');
            if (!preg_match('/^[\w.\-]+@[\w]+$/', $uid)) $errors['upi_id'] = 'Invalid UPI ID.';
            else $fd['upi_id'] = $uid;
        }
    }

    // ---- Cart ----
    $cart = [
        ['name'=>'Wireless Headphones','qty'=>1,'price'=>2499],
        ['name'=>'USB-C Hub','qty'=>2,'price'=>1299],
        ['name'=>'Laptop Stand','qty'=>1,'price'=>899],
    ];

    foreach ($cart as $item) $total += $item['qty'] * $item['price'];

    $shipping = ($total >= 500) ? 0 : 99;
    $tax      = round($total * 0.18);
    $codFee   = ($method === 'cod') ? 40 : 0;

    $grand = $total + $shipping + $tax + $codFee;

    if (empty($errors)) {
        $success = true;
        $fd['order_id'] = 'SZ' . date('ymd') . rand(1000,9999);
        $fd['total']    = $grand;
        $fd['cart']     = $cart;
    }
}

$states = ['Karnataka','Tamil Nadu','Kerala','Maharashtra','Delhi'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout – Sneha ShopZone</title>
</head>

<body style="font-family:Verdana;background:#131921;color:#ddd;">

<h2 style="color:#ff9900;text-align:center;">🛒 Sneha ShopZone Checkout</h2>

<?php if ($success): ?>

    <div style="background:#1b5e20;padding:20px;text-align:center;">
        <h3>🎉 Order Placed!</h3>
        <p><b>Order ID:</b> <?= $fd['order_id'] ?></p>
        <p><b>Total Paid:</b> ₹<?= number_format($fd['total']) ?></p>
        <p>Thank you <b><?= $fd['first_name'] ?></b>! Delivery to <?= $fd['city'] ?> 🚚</p>
    </div>

<?php else: ?>

<form method="POST" style="max-width:600px;margin:auto;">

<h3>Personal</h3>
<input name="first_name" placeholder="Sneha"><br>
<input name="last_name" placeholder="R"><br>
<input name="email" placeholder="sneha@gmail.com"><br>
<input name="phone" placeholder="9876543210"><br>

<h3>Address</h3>
<input name="address" placeholder="Street / Area"><br>
<input name="city" placeholder="Bengaluru"><br>
<input name="pin" placeholder="560001"><br>

<select name="state">
<option value="">Select State</option>
<?php foreach($states as $s) echo "<option>$s</option>"; ?>
</select>

<h3>Payment</h3>
<label><input type="radio" name="payment_method" value="card"> Card</label>
<label><input type="radio" name="payment_method" value="upi"> UPI</label>
<label><input type="radio" name="payment_method" value="cod"> COD</label>

<input name="upi_id" placeholder="yourname@upi"><br>

<button style="background:#ff9900;padding:10px;width:100%;margin-top:10px;">
Place Order 🚀
</button>

</form>

<?php endif; ?>

</body>
</html>