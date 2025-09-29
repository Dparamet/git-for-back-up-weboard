<?php
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/utils.php';

$me = require_login();
csrf_check();

$id = (int)($_POST['id'] ?? 0);

// ตรวจว่าโพสต์มีอยู่และเป็นของเจ้าของ หรือเป็นแอดมิน
$stmt = db()->prepare('SELECT user_id FROM `09_posts` WHERE id=? AND is_deleted=0');
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { http_response_code(404); exit('Not found'); }

if ($row['user_id'] != $me['id'] && !is_admin()) {
    http_response_code(403); exit('Forbidden');
}

db()->prepare('UPDATE `09_posts` SET is_deleted=1 WHERE id=?')->execute([$id]);
write_audit('post.delete', ['pid'=>$id, 'uid'=>$me['id']]);
redirect('index.php');
