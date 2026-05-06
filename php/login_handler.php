<?php
// ============================================================
// Exercise 8 – PHP Login Handler (Improved)
// ============================================================
session_start();

// CSRF Token
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function clean($v) { return htmlspecialchars(strip_tags(trim($v))); }

// Demo users (personalized)
$demoUsers = [
    'sneha@shopzone.com'  => [
        'hash' => password_hash('Sneha@123', PASSWORD_BCRYPT),
        'name' => 'Sneha',
        'role' => 'Customer'
    ],
    'admin@shopzone.com' => [
        'hash' => password_hash('Admin@5678', PASSWORD_BCRYPT),
        'name' => 'Admin',
        'role' => 'Administrator'
    ],
];

$errors   = [];
$success  = false;
$userData = [];

// Lock system (3 attempts)
if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['lock_time'])) $_SESSION['lock_time'] = 0;

$locked = false;
if ($_SESSION['login_attempts'] >= 3 && time() - $_SESSION['lock_time'] < 60) {
    $locked = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$locked) {

    // CSRF validation
    if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
        die("Invalid CSRF token");
    }

    $identifier = clean($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']);

    if (empty($identifier)) $errors['identifier'] = 'Email is required.';
    if (empty($password))   $errors['password']   = 'Password is required.';

    if (empty($errors)) {
        if (array_key_exists($identifier, $demoUsers)) {
            $user = $demoUsers[$identifier];

            if (password_verify($password, $user['hash'])) {
                // SUCCESS
                $success = true;

                session_regenerate_id(true); // security

                $_SESSION['login_attempts'] = 0;
                $_SESSION['user_email'] = $identifier;
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_role']  = $user['role'];
                $_SESSION['login_time'] = date('Y-m-d H:i:s');

                $userData = $user;
                $userData['email'] = $identifier;

                // Remember me (7 days)
                if ($remember) {
                    setcookie(
                        'shopzone_user',
                        base64_encode($identifier),
                        time() + (7 * 24 * 3600),
                        '/',
                        '',
                        false,
                        true
                    );
                }

            } else {
                $_SESSION['login_attempts']++;
                if ($_SESSION['login_attempts'] >= 3) {
                    $_SESSION['lock_time'] = time();
                }
                $errors['password'] = 'Incorrect password.';
            }
        } else {
            $_SESSION['login_attempts']++;
            $errors['identifier'] = 'No account found.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login</title>

<style>
body { font-family: Arial; background:#131921; color:#ddd; }
.container { max-width:500px; margin:40px auto; background:#232f3e; padding:25px; border-radius:8px; }
h2 { color:#ff9900; text-align:center; }
input { width:100%; padding:8px; margin:6px 0; border-radius:5px; border:1px solid #555; }
button { width:100%; padding:10px; background:#ff9900; border:none; font-weight:bold; cursor:pointer; }
.error { color:#fca5a5; font-size:13px; }
.success { background:#1b5e20; padding:15px; border-radius:8px; text-align:center; }
.lock { background:#78350f; padding:10px; margin-bottom:10px; text-align:center; }
</style>
</head>

<body>

<div class="container">
<h2>🔐 Login</h2>

<?php if ($locked): ?>
<div class="lock">
    ⚠️ Too many attempts. Try again after 1 minute.
</div>

<?php elseif ($success): ?>
<div class="success">
    <h3>✅ Login Successful!</h3>
    <p>Welcome <b><?= $userData['name'] ?></b> 🎉</p>
</div>

<p>Email: <?= $userData['email'] ?></p>
<p>Role: <?= $userData['role'] ?></p>
<p>Login Time: <?= $_SESSION['login_time'] ?></p>

<?php else: ?>

<form method="POST">

<input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

<label>Email</label>
<input type="text" name="identifier" value="<?= $_POST['identifier'] ?? 'sneha@shopzone.com' ?>">
<span class="error"><?= $errors['identifier'] ?? '' ?></span>

<label>Password</label>
<input type="password" name="password" placeholder="Sneha@123">
<span class="error"><?= $errors['password'] ?? '' ?></span>

<label>
<input type="checkbox" name="remember"> Remember me
</label>

<button type="submit">Login →</button>

</form>

<p style="margin-top:15px; font-size:13px;">
Demo:<br>
Sneha → sneha@shopzone.com / Sneha@123<br>
Admin → admin@shopzone.com / Admin@5678
</p>

<?php endif; ?>

</div>

</body>
</html>