
<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';
$me = require_login();
$err = null; $ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['update_profile'])) {
        $display_name = trim($_POST['display_name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $social = trim($_POST['social_link'] ?? '');
        $stmt = db()->prepare('UPDATE `09_users` SET display_name=?, bio=?, social_link=? WHERE id=?');
        $stmt->execute([$display_name, $bio, $social, $me['id']]);
        $ok = 'Profile updated.';
        write_audit('profile.update', ['uid'=>$me['id']]);
    } elseif (isset($_POST['change_pass'])) {
        $old = $_POST['old_pass'] ?? '';
        $new = $_POST['new_pass'] ?? '';
        if (!password_verify($old, $me['pass_hash'])) {
            $err = 'Old password incorrect.';
        } elseif (strlen($new) < 4) {
            $err = 'New password too short.';
        } else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            db()->prepare('UPDATE `09_users` SET pass_hash=? WHERE id=?')->execute([$hash, $me['id']]);
            $ok = 'Password changed.';
            write_audit('password.change', ['uid'=>$me['id']]);
        }
    }
    // refresh current user
    $me = current_user();
}

include __DIR__ . '/templates/header.php';
?>
<h3>Profile</h3>
<?php if ($err): ?><div class="alert alert-danger"><?=h($err)?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?=h($ok)?></div><?php endif; ?>

<div class="row g-4">
  <div class="col-md-6">
    <form method="post" class="card card-body">
      <?php csrf_field(); ?>
      <input type="hidden" name="update_profile" value="1">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input class="form-control" value="<?=h($me['username'])?>" disabled>
      </div>
      <div class="mb-3">
        <label class="form-label">Display name</label>
        <input name="display_name" class="form-control" value="<?=h($me['display_name'])?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="4"><?=h($me['bio'])?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Social link</label>
        <input name="social_link" class="form-control" value="<?=h($me['social_link'])?>">
      </div>
      <button class="btn btn-primary">Save</button>
    </form>
  </div>
  <div class="col-md-6">
    <form method="post" class="card card-body">
      <?php csrf_field(); ?>
      <input type="hidden" name="change_pass" value="1">
      <div class="mb-3">
        <label class="form-label">Old password</label>
        <input name="old_pass" type="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">New password</label>
        <input name="new_pass" type="password" class="form-control" required>
      </div>
      <button class="btn btn-warning">Change password</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/templates/footer.php'; ?>
