
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';
require_once __DIR__ . '/lib/db.php';

$stmt = db()->query('SELECT p.*, u.username FROM `09_posts` p JOIN `09_users` u ON u.id=p.user_id WHERE p.is_deleted=0 ORDER BY p.created_at DESC');
$posts = $stmt->fetchAll();
include __DIR__ . '/templates/header.php';
?>
<h3 class="mb-3">Recent Posts</h3>
<?php if (!$posts): ?>
  <div class="alert alert-secondary">No posts yet.</div>
<?php endif; ?>
<?php foreach ($posts as $p): ?>
  <div class="card mb-3">
    <div class="card-body">
      <h5 class="card-title mb-1"><a href="post_view.php?id=<?= (int)$p['id'] ?>"><?= h($p['title']) ?></a></h5>
      <div class="text-muted small mb-2">by <?= h($p['username']) ?> · <?= h($p['created_at']) ?></div>
      <p class="card-text"><?= nl2br(h(mb_strimwidth($p['body'], 0, 200, '...'))) ?></p>
    </div>
  </div>
<?php endforeach; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
