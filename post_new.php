
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';
$me = require_login();

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    if ($title === '' || $body === '') {
        $err = 'Please fill all fields.';
    } else {
        $stmt = db()->prepare('INSERT INTO `09_posts` (user_id, title, body) VALUES (?,?,?)');
        $stmt->execute([$me['id'], $title, $body]);
        $pid = db()->lastInsertId();
        write_audit('post.new', ['pid'=>$pid, 'uid'=>$me['id']]);
        redirect('post_view.php?id=' . $pid);
    }
}

include __DIR__ . '/templates/header.php';
?>
<h3>New Post</h3>
<?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
<form method="post" class="card card-body">
  <?php csrf_field(); ?>
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Body</label>
    <textarea name="body" rows="8" class="form-control" required></textarea>
  </div>
  <button class="btn btn-primary">Publish</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>
