
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT p.*, u.username FROM `09_posts` p JOIN `09_users` u ON u.id=p.user_id WHERE p.id=?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post || (int)$post['is_deleted'] === 1) {
    http_response_code(404);
    echo 'Post not found';
    exit;
}

$me = current_user();
$owner = $me && $me['id'] == $post['user_id'];

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!$me) redirect('login.php');
    $body = trim($_POST['body'] ?? '');
    if ($body === '') $err = 'Comment cannot be empty';
    else {
        db()->prepare('INSERT INTO `09_comments` (post_id, user_id, body) VALUES (?,?,?)')->execute([$post['id'], $me['id'], $body]);
        write_audit('comment.new', ['pid'=>$post['id'], 'uid'=>$me['id']]);
        redirect('post_view.php?id=' . $post['id']);
    }
}

$cstmt = db()->prepare('SELECT c.*, u.username FROM `09_comments` c JOIN `09_users` u ON u.id=c.user_id WHERE c.post_id=? AND c.is_deleted=0 ORDER BY c.id ASC');
$cstmt->execute([$post['id']]);
$comments = $cstmt->fetchAll();

include __DIR__ . '/templates/header.php';
?>
<article class="mb-3">
  <h3 class="mb-1"><?= h($post['title']) ?></h3>
  <div class="text-muted small mb-2">by <?= h($post['username']) ?> · <?= h($post['created_at']) ?></div>
  <div class="card card-body"><?= nl2br(h($post['body'])) ?></div>

  <?php if ($owner): ?>
    <a class="btn btn-sm btn-outline-secondary mt-2" href="post_edit.php?id=<?= (int)$post['id'] ?>">Edit</a>
  <?php endif; ?>

  <?php if ($owner || is_admin()): ?>
    <!-- เลือกวิธีใดวิธีหนึ่ง: GET แบบเร็ว หรือตัวอย่างฟอร์ม POST + CSRF -->
    <!-- ตัวอย่างแบบ GET: -->
    <!--
    <a class="btn btn-sm btn-outline-danger mt-2"
       href="post_delete.php?id=<?= (int)$post['id'] ?>"
       onclick="return confirm('ลบโพสต์นี้?');">Delete</a>
    -->

    <!-- ตัวอย่างแบบ POST + CSRF: -->
    <form method="post" action="post_delete.php" class="d-inline">
      <?php csrf_field(); ?>
      <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
      <button class="btn btn-sm btn-outline-danger mt-2"
              onclick="return confirm('ลบโพสต์นี้?');">Delete</button>
    </form>
  <?php endif; ?>
</article>


<section class="mb-4">
  <h5>Comments (<?= count($comments) ?>)</h5>
  <?php foreach ($comments as $c): ?>
    <div class="card mb-2">
      <div class="card-body">
        <div class="text-muted small mb-1">@<?= h($c['username']) ?> · <?= h($c['created_at']) ?></div>
        <div><?= nl2br(h($c['body'])) ?></div>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<?php if ($me): ?>
  <form method="post" class="card card-body">
    <?php csrf_field(); ?>
    <?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
    <div class="mb-3">
      <label class="form-label">Add Comment</label>
      <textarea name="body" rows="4" class="form-control" required></textarea>
    </div>
    <button class="btn btn-primary">Comment</button>
  </form>
<?php else: ?>
  <div class="alert alert-info">Please <a href="login.php">login</a> to comment.</div>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>
