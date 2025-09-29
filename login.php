
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    [$ok, $err] = login($identity, $password);
    if ($ok) redirect('index.php');
}

include __DIR__ . '/templates/header.php';
?>
<h3>Login</h3>
<?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
<form method="post" class="card card-body">
  <?php csrf_field(); ?>
  <div class="mb-3">
    <label class="form-label">Username or Email</label>
    <input name="identity" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Password</label>
    <input name="password" type="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">Login</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>
