
<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/utils.php';
$me = require_login();
if (!is_admin()) { echo 'Admins only'; exit; }

// Toggle role
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $uid = (int)($_POST['uid'] ?? 0);
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    db()->prepare('UPDATE `09_users` SET role=? WHERE id=?')->execute([$role, $uid]);
    write_audit('admin.role', ['by'=>$me['id'], 'uid'=>$uid, 'role'=>$role]);
    redirect('index.php');
}

// fetch data

 $counts = [
    'users'    => db()->query('SELECT COUNT(*) AS c FROM `09_users`')->fetch()['c'],
    'posts'    => db()->query('SELECT COUNT(*) AS c FROM `09_posts`')->fetch()['c'],
    'comments' => db()->query('SELECT COUNT(*) AS c FROM `09_comments`')->fetch()['c'],
];

$users = db()->query('SELECT id, username, email, role, is_active, created_at FROM `09_users` ORDER BY id DESC')->fetchAll();

include __DIR__ . '/../templates/header.php';
?>
<h3>Admin</h3>
<div class="row g-3 mb-4">
  <div class="col"><div class="card card-body">Users: <strong><?= (int)$counts['users'] ?></strong></div></div>
  <div class="col"><div class="card card-body">Posts: <strong><?= (int)$counts['posts'] ?></strong></div></div>
  <div class="col"><div class="card card-body">Comments: <strong><?= (int)$counts['comments'] ?></strong></div></div>
</div>

<div class="card">
  <div class="card-body">
    <h5 class="card-title">Users</h5>
    <div class="table-responsive">
      <table class="table table-sm">
        <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= h($u['username']) ?></td>
            <td><?= h($u['email']) ?></td>
            <td><?= h($u['role']) ?></td>
            <td><?= h($u['created_at']) ?></td>
            <td>
              <form method="post" class="d-inline">
                <?php csrf_field(); ?>
                <input type="hidden" name="uid" value="<?= (int)$u['id'] ?>">
                <?php if ($u['role'] !== 'admin'): ?>
                  <input type="hidden" name="role" value="admin">
                  <button class="btn btn-sm btn-outline-success">Make admin</button>
                <?php else: ?>
                  <input type="hidden" name="role" value="user">
                  <button class="btn btn-sm btn-outline-secondary">Make user</button>
                <?php endif; ?>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
