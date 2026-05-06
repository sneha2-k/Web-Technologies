<?php
// ============================================================
// Exercise 8 - PHP Form Handling: Contact Form Handler (UPDATED)
// ============================================================
session_start();

// ---- Helper: sanitize input ----
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// ---- Validation ----
$errors   = [];
$success  = false;
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Name
    $name = clean($_POST['name'] ?? '');
    if (empty($name))               $errors['name'] = 'Name is required.';
    elseif (strlen($name) < 2)     $errors['name'] = 'Name must be at least 2 characters.';
    else                            $formData['name'] = $name;

    // Email
    $email = clean($_POST['email'] ?? '');
    if (empty($email))              $errors['email'] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
                                    $errors['email'] = 'Please enter a valid email address.';
    else                            $formData['email'] = $email;

    // Phone (optional)
    $phone = clean($_POST['phone'] ?? '');
    if (!empty($phone) && !preg_match('/^[6-9]\d{9}$/', $phone))
                                    $errors['phone'] = 'Enter a valid 10-digit Indian mobile number.';
    else                            $formData['phone'] = $phone;

    // Subject
    $subject = clean($_POST['subject'] ?? '');
    if (empty($subject))            $errors['subject'] = 'Subject is required.';
    elseif (strlen($subject) < 5)  $errors['subject'] = 'Subject must be at least 5 characters.';
    else                            $formData['subject'] = $subject;

    // Message
    $message = clean($_POST['message'] ?? '');
    if (empty($message))            $errors['message'] = 'Message is required.';
    elseif (strlen($message) < 20) $errors['message'] = 'Message must be at least 20 characters.';
    else                            $formData['message'] = $message;

    // Success → Save log
    if (empty($errors)) {
        $success = true;

        $log  = "=== Contact Form Submission ===\n";
        $log .= "Date    : " . date('Y-m-d H:i:s') . "\n";
        $log .= "Name    : {$formData['name']}\n";
        $log .= "Email   : {$formData['email']}\n";
        $log .= "Phone   : " . ($formData['phone'] ?: 'N/A') . "\n";
        $log .= "Subject : {$formData['subject']}\n";
        $log .= "Message : {$formData['message']}\n\n";

        file_put_contents(__DIR__ . '/contact_log.txt', $log, FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Form – Sneha | Exercise 8</title>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Segoe UI', sans-serif;
    background: #0f3460;
    color: #eee;
}

/* Header */
header {
    background: #1a1a2e;
    padding: 1rem 2rem;
}
header h1 {
    color: #e2b96f;
}
nav a {
    color: #e94560;
    margin-right: 15px;
    text-decoration: none;
}
nav a:hover { text-decoration: underline; }

/* Layout */
main {
    max-width: 700px;
    margin: 2rem auto;
}

.card {
    background: #1a1a2e;
    padding: 2rem;
    border-radius: 10px;
}

/* Form */
label {
    color: #e2b96f;
    font-size: 14px;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 8px;
    border-radius: 6px;
    border: none;
    background: #0f3460;
    color: white;
}

input:focus, textarea:focus {
    outline: 2px solid #e94560;
}

.field-error {
    color: #ff6b6b;
    font-size: 13px;
}

/* Button */
button {
    background: #e94560;
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #c0392b;
}

/* Messages */
.success {
    background: #1b5e20;
    padding: 15px;
    border-radius: 6px;
}

.error {
    background: #b71c1c;
    padding: 15px;
    border-radius: 6px;
}

/* Table */
table {
    width: 100%;
    margin-top: 15px;
    border-collapse: collapse;
}
td, th {
    border: 1px solid #333;
    padding: 8px;
}

footer {
    text-align: center;
    padding: 10px;
    color: #777;
}
</style>
</head>

<body>

<header>
    <h1>📬 Sneha's Contact Form</h1>
    <nav>
        <a href="../index.html">Home</a>
        <a href="register_handler.php">Register</a>
        <a href="login_handler.php">Login</a>
    </nav>
</header>

<main>
<div class="card">

<h2>Contact Me</h2>

<?php if ($success): ?>
    <div class="success">
        <h3>✅ Message Sent Successfully!</h3>
        <p>Hi <b><?= $formData['name'] ?></b>, I’ll get back to you soon at <b><?= $formData['email'] ?></b>.</p>
    </div>

    <table>
        <tr><th>Name</th><td><?= $formData['name'] ?></td></tr>
        <tr><th>Email</th><td><?= $formData['email'] ?></td></tr>
        <tr><th>Phone</th><td><?= $formData['phone'] ?: 'N/A' ?></td></tr>
        <tr><th>Subject</th><td><?= $formData['subject'] ?></td></tr>
        <tr><th>Message</th><td><?= nl2br($formData['message']) ?></td></tr>
    </table>

<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Name *</label>
        <input type="text" name="name" value="<?= $_POST['name'] ?? '' ?>">
        <span class="field-error"><?= $errors['name'] ?? '' ?></span>

        <label>Email *</label>
        <input type="email" name="email" value="<?= $_POST['email'] ?? '' ?>">
        <span class="field-error"><?= $errors['email'] ?? '' ?></span>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= $_POST['phone'] ?? '' ?>">
        <span class="field-error"><?= $errors['phone'] ?? '' ?></span>

        <label>Subject *</label>
        <input type="text" name="subject" value="<?= $_POST['subject'] ?? '' ?>">
        <span class="field-error"><?= $errors['subject'] ?? '' ?></span>

        <label>Message *</label>
        <textarea name="message"><?= $_POST['message'] ?? '' ?></textarea>
        <span class="field-error"><?= $errors['message'] ?? '' ?></span>

        <button type="submit">Send Message 🚀</button>
    </form>

<?php endif; ?>

</div>
</main>

<footer>
    <p>Exercise 8 – PHP Form Handling | Sneha</p>
</footer>

</body>
</html>
