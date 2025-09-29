<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/utils.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// CSRF
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    $t = csrf_token();
    echo '<input type="hidden" name="_csrf" value="' . h($t) . '">';
}
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ok = isset($_POST['_csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf']);
        if (!$ok) {
            http_response_code(400);
            echo 'CSRF failed';
            exit;
        }
    }
}

// Auth helpers
function current_user() {
    if (!empty($_SESSION['uid'])) {
        $stmt = db()->prepare('SELECT * FROM `09_users` WHERE id=?');
        $stmt->execute([$_SESSION['uid']]);
        return $stmt->fetch() ?: null;
    }
    return null;
}

function require_login() {
    $u = current_user();
    if (!$u) redirect('login.php');
    return $u;
}

function is_admin() {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}

function login($identity, $password) {
    $isEmail = strpos($identity, '@') !== false;
    $sql = $isEmail ? 'SELECT * FROM `09_users` WHERE email=?' : 'SELECT * FROM `09_users` WHERE username=?';
    $stmt = db()->prepare($sql);
    $stmt->execute([$identity]);
    $u = $stmt->fetch();
    if ($u && (int)$u['is_active'] === 1 && password_verify($password, $u['pass_hash'])) {
        $_SESSION['uid'] = $u['id'];

        // 🔒 ป้องกัน session fixation หลังล็อกอินสำเร็จ
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        db()->prepare('UPDATE `09_users` SET last_login_at=NOW() WHERE id=?')->execute([$u['id']]);
        write_audit('login.ok', ['uid' => $u['id']]);
        return [true, null];
    }
    write_audit('login.fail', ['id' => $identity]);
    return [false, 'Invalid credentials'];
}

function logout() {
    session_destroy();
    write_audit('logout', []);
}

function register_user($username, $email, $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO `09_users` (username, email, pass_hash) VALUES (?,?,?)');
    $stmt->execute([$username, $email, $hash]);
    return db()->lastInsertId();
}
