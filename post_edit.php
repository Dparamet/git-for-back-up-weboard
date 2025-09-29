
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';
$me = require_login();
$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM `09_posts` WHERE id=?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { echo 'Not found'; exit; }
if ($post['user_id'] != $me['id'] && !is_admin()) { echo 'Forbidden'; exit; }

$err = null; $ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    if ($title === '' || $body === '') $err = 'Fill all fields';
    else {
        db()->prepare('UPDATE `09_posts` SET title=?, body=? WHERE id=?')->execute([$title, $body, $id]);
        $ok = 'Saved';
        write_audit('post.edit', ['pid'=>$id, 'uid'=>$me['id']]);
    }
    // refresh
    $stmt->execute([$id]);
    $post = $stmt->fetch();
}

include __DIR__ . '/templates/header.php';
?>
<h3>Edit Post</h3>
<?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?=h($ok)?></div><?php endif; ?>
<form method="post" class="card card-body">
  <?php csrf_field(); ?>
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" value="<?=h($post['title'])?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Body</label>
    <textarea name="body" rows="8" class="form-control" required><?=h($post['body'])?></textarea>
  </div>
  <button class="btn btn-primary">Save</button>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>
