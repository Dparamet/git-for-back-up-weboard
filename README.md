
# PHP Basic App (Auth + Posts + Comments)

Purpose: a super-minimal PHP app you can upload to shared hosting (boxtai). It has:
- Register / Login / Logout (password hash)
- Edit profile (display name, bio, social link, change password)
- Create / View / Edit posts
- Comment on posts
- Very small "Admin" page (toggle role user/admin)
- JSONL audit log in `storage/logs/audit.jsonl` (NoSQL/Log example)

**Looks are not important** — this is for testing real server issues.

## Quick Start
1) Create database in phpMyAdmin and import `schema.sql`.
2) Copy this folder to your hosting (e.g., `public_html/yourapp/`).  
3) Edit `config.php` with your DB credentials.
4) Ensure `storage/logs` is writable (`chmod 775` or via your hosting file manager).
5) Visit `/index.php` in your browser.
6) Register a user → Login. To create the first admin, open `admin/index.php` and click "Make admin" next to your account.

## Notes
- If your hosting docroot is this folder, links will just work. If you put inside a subfolder, links still work (relative paths).
- This code uses PDO + prepared statements and `password_hash()` / `password_verify()`.
- CSRF protection is included for forms that modify data.
- Minimal error messages are shown on the page for debug.
- For very old PHP versions (< 7.4) you may need to remove type hints.

## Files
- `config.php` – database config (edit me)
- `lib/db.php` – PDO connection
- `lib/auth.php` – session, auth helpers, CSRF
- `lib/utils.php` – helpers + audit log writer
- `templates/header.php`, `templates/footer.php` – layout
- `index.php` – list posts
- `register.php`, `login.php`, `logout.php`, `profile.php`
- `post_new.php`, `post_view.php`, `post_edit.php`
- `admin/index.php` – tiny admin panel
