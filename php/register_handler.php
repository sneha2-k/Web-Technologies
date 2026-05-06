<?php
// ============================================================
// Exercise 8 - PHP Form Handling: Registration Handler
// ============================================================
session_start();

// CSRF Token
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function clean($v) { return htmlspecialchars(strip_tags(trim($v))); }

$errors  = [];
$success = false;
$fd      = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF validation
    if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['token']) {
        die("Invalid CSRF token");
    }

    // First name
    $fn = clean($_POST['first_name'] ?? '');
    if (empty($fn)) {
        $errors['first_name'] = 'First name is required.';
    } elseif (!preg_match('/^[A-Za-z ]{2,}$/', $fn)) {
        $errors['first_name'] = 'First name must contain only letters (min 2).';
    } else {
        $fd['first_name'] = $fn;
    }

    // Last name (optional)
    $ln = clean($_POST['last_name'] ?? '');
    if (!empty($ln) && !preg_match('/^[A-Za-z ]{2,}$/', $ln)) {
        $errors['last_name'] = 'Last name must contain only letters.';
    } else {
        $fd['last_name'] = $ln;
    }

    // Email
    $em = clean($_POST['email'] ?? '');
    if (empty($em)) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($em, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    } else {
        $fd['email'] = $em;
    }

    // Phone
    $ph = clean($_POST['phone'] ?? '');
    if (empty($ph)) {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $ph)) {
        $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
    } else {
        $fd['phone'] = $ph;
    }

    // DOB (Age ≥ 13)
    $dob = clean($_POST['dob'] ?? '');
    if (empty($dob)) {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $today = new DateTime();
        $birthDate = new DateTime($dob);
        $age = $today->diff($birthDate)->y;

        if ($age < 13) {
            $errors['dob'] = 'You must be at least 13 years old.';
        } else {
            $fd['dob'] = $dob;
        }
    }

    // Gender
    $gn = clean($_POST['gender'] ?? '');
    $validGenders = ['male','female','non_binary','prefer_not'];
    if (!in_array($gn, $validGenders)) {
        $errors['gender'] = 'Please select a gender option.';
    } else {
        $fd['gender'] = $gn;
    }

    // Password
    $pw = $_POST['password'] ?? '';
    if (empty($pw)) {
        $errors['password'] = 'Password is required.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $pw)) {
        $errors['password'] = 'Password must be 8+ chars with uppercase, lowercase, digit and special char.';
    } else {
        $fd['password_hash'] = password_hash($pw, PASSWORD_BCRYPT);
    }

    // Confirm Password
    $cpw = $_POST['confirm_password'] ?? '';
    if ($cpw !== $pw) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Terms
    if (!isset($_POST['terms'])) {
        $errors['terms'] = 'You must accept the Terms and Conditions.';
    }

    // If no errors
    if (empty($errors)) {
        $success = true;

        // Save to log file
        $log  = "=== Registration ===\n";
        $log .= "Date  : " . date('Y-m-d H:i:s') . "\n";
        $log .= "Name  : {$fd['first_name']} {$fd['last_name']}\n";
        $log .= "Email : {$fd['email']}\n";
        $log .= "Phone : {$fd['phone']}\n";
        $log .= "DOB   : {$fd['dob']}\n";
        $log .= "IP    : " . $_SERVER['REMOTE_ADDR'] . "\n";
        $log .= "Agent : " . $_SERVER['HTTP_USER_AGENT'] . "\n\n";

        file_put_contents(__DIR__ . '/registrations_log.txt', $log, FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Registration Handler</title>

<style>
body { font-family: Arial; background:#131921; color:#ddd; }
.container { max-width:700px; margin:30px auto; background:#232f3e; padding:25px; border-radius:8px; }
h2 { color:#ff9900; }
input, select { width:100%; padding:8px; margin:5px 0; border-radius:5px; border:1px solid #555; }
button { width:100%; padding:10px; background:#ff9900; border:none; font-weight:bold; cursor:pointer; }
.error { color:#fca5a5; font-size:13px; }
.success { background:#1b5e20; padding:15px; border-radius:8px; }
</style>
</head>

<body>

<div class="container">
<h2>Registration Form</h2>

<?php if ($success): ?>
<div class="success">
    <h3>🎉 Registration Successful!</h3>
    <p>Welcome <b><?= $fd['first_name'] ?></b>!</p>
</div>

<?php else: ?>

<form method="POST">

<input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

<label>First Name</label>
<input type="text" name="first_name" value="<?= $_POST['first_name'] ?? 'Sneha' ?>">
<span class="error"><?= $errors['first_name'] ?? '' ?></span>

<label>Last Name (optional)</label>
<input type="text" name="last_name" value="<?= $_POST['last_name'] ?? '' ?>">
<span class="error"><?= $errors['last_name'] ?? '' ?></span>

<label>Email</label>
<input type="email" name="email" value="<?= $_POST['email'] ?? '' ?>">
<span class="error"><?= $errors['email'] ?? '' ?></span>

<label>Phone</label>
<input type="text" name="phone" value="<?= $_POST['phone'] ?? '' ?>" placeholder="9876543210">
<span class="error"><?= $errors['phone'] ?? '' ?></span>

<label>Date of Birth</label>
<input type="date" name="dob" value="<?= $_POST['dob'] ?? '' ?>">
<span class="error"><?= $errors['dob'] ?? '' ?></span>

<label>Gender</label>
<select name="gender">
<option value="">Select</option>
<option value="male">Male</option>
<option value="female">Female</option>
<option value="non_binary">Non-Binary</option>
<option value="prefer_not">Prefer not to say</option>
</select>
<span class="error"><?= $errors['gender'] ?? '' ?></span>

<label>Password</label>
<input type="password" name="password">
<span class="error"><?= $errors['password'] ?? '' ?></span>

<label>Confirm Password</label>
<input type="password" name="confirm_password">
<span class="error"><?= $errors['confirm_password'] ?? '' ?></span>

<label>
<input type="checkbox" name="terms"> I agree to Terms
</label>
<span class="error"><?= $errors['terms'] ?? '' ?></span>

<button type="submit">Register 🚀</button>

</form>

<?php endif; ?>

</div>

</body>
</html>