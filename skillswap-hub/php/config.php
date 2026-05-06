<?php
/* ============================================================
   SkillSwap Hub — Database Configuration
   File: php/config.php
   Description: Database connection settings and session setup.
                Include this file in every PHP page that needs
                database access or session management.
   ============================================================ */

/* ─── Session Configuration ─────────────────────────────── */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ─── Database Credentials ───────────────────────────────── */
define('DB_HOST',     'localhost');
define('DB_NAME',     'skillswap_hub');
define('DB_USER',     'root');          // Change to your MySQL username
define('DB_PASS',     'sneha2006');             // Change to your MySQL password
define('DB_CHARSET',  'utf8mb4');

/* ─── Application Settings ───────────────────────────────── */
define('APP_NAME',    'SkillSwap Hub');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/skillswap-hub/'); // Adjust for your setup

/* ─── Database Connection via MySQLi ────────────────────── */
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

/* Check connection */
if ($conn->connect_error) {
    // In production, log this error instead of displaying it
    error_log('Database connection failed: ' . $conn->connect_error);
    die(json_encode([
        'status'  => 'error',
        'message' => 'Database connection failed. Please try again later.'
    ]));
}

/* Set charset to prevent encoding issues */
$conn->set_charset(DB_CHARSET);

/* ─── Helper Functions ───────────────────────────────────── */

/**
 * Sanitise user input to prevent XSS.
 * Always use this on any data coming from the user before
 * displaying it in HTML.
 *
 * @param  string $data  Raw input string
 * @return string        Sanitised string
 */
function sanitize(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a given page with an optional flash message.
 *
 * @param string $url     Destination URL (relative)
 * @param string $type    Alert type: success | error | info | warning
 * @param string $message Flash message text
 */
function redirect(string $url, string $type = '', string $message = ''): void {
    if ($type && $message) {
        $_SESSION['flash_type']    = $type;
        $_SESSION['flash_message'] = $message;
    }
    header("Location: $url");
    exit();
}

/**
 * Return and clear the stored flash message (if any).
 *
 * @return array|null  ['type' => ..., 'message' => ...] or null
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash_type'], $_SESSION['flash_message'])) {
        $flash = [
            'type'    => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type'], $_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Render a flash alert HTML block if there is a pending message.
 */
function renderFlash(): void {
    $flash = getFlash();
    if (!$flash) return;
    $type    = sanitize($flash['type']);
    $message = sanitize($flash['message']);
    echo "<div class=\"alert alert-{$type}\" data-auto-dismiss>
            <span>&#9432;</span> {$message}
          </div>";
}

/**
 * Check if the user is logged in (session exists).
 *
 * @return bool
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require the user to be logged in; redirect to login if not.
 *
 * @param string $redirect_to  Page to go to after login (optional)
 */
function requireLogin(string $redirect_to = '../login.php'): void {
    if (!isLoggedIn()) {
        redirect($redirect_to, 'info', 'Please log in to continue.');
    }
}

/**
 * Generate a CSRF token and store it in the session.
 *
 * @return string  The CSRF token
 */
function generateCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate the submitted CSRF token against the session token.
 *
 * @param  string $token  Token from POST data
 * @return bool
 */
function validateCSRF(string $token): bool {
    return isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Return the current logged-in user's data from the database.
 *
 * @return array|null  User row or null if not found
 */
function getCurrentUser(): ?array {
    global $conn;
    if (!isLoggedIn()) return null;

    $id   = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare(
        "SELECT id, name, email, bio, skills_offered, created_at FROM users WHERE id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

/**
 * Hash a password using bcrypt.
 *
 * @param  string $password  Plain-text password
 * @return string            Hashed password
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify a plain-text password against a bcrypt hash.
 *
 * @param  string $password  Plain-text password
 * @param  string $hash      Stored hash
 * @return bool
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}
