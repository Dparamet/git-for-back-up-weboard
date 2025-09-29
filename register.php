
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    if ($username === '' || $email === '' || $password === '') {
        $err = 'Please fill all fields.';
    } elseif ($password !== $confirm) {
        $err = 'Passwords do not match.';
    } else {
        try {
            $uid = register_user($username, $email, $password);
            $_SESSION['uid'] = $uid;
            write_audit('register', ['uid' => $uid]);
            redirect('index.php');
        } catch (Throwable $e) {
            $err = 'Username or email already exists.';
        }
    }
}

include __DIR__ . '/templates/header.php';
?>
<h3>Register</h3>
<?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
<form method="post" class="card card-body">
  <?php csrf_field(); ?>
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" type="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input name="confirm" type="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Create account</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>
