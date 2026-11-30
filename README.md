# Visitor Photo Slideshow

A Core PHP and MySQL application for collecting visitor photos and displaying photos with explicit public-display consent on a Smart TV or computer slideshow.

## Features

- Visitor registration and one-time recovery code.
- Returning visitor identification by recovery code (not name alone).
- Multiple JPG, PNG and WebP uploads with server-side validation.
- Configurable per-file size and per-request file count limits.
- Explicit public-display consent and withdrawal.
- Photo history and removal requests.
- TV slideshow with automatic refresh and full-screen support.
- Admin login, visitor overview, slideshow settings, hide/restore and delete operations.
- PDO prepared statements, CSRF tokens, session regeneration and password hashing.

## Requirements

- XAMPP with PHP 8.2+ and MySQL/MariaDB.
- PHP extensions: PDO MySQL, Fileinfo, mbstring.
- A modern browser.
- Git (optional, for version control).

## Installation (Windows / XAMPP)

1. Extract this folder into `C:\xampp\htdocs\Visitor_Photo_Slideshow`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/visitor_photo_slideshow.sql`.
5. Copy `.env.example` to `.env`.
6. Edit `APP_URL` in `.env` to `http://localhost/Visitor_Photo_Slideshow`.
7. Set database credentials in `.env`. On a default local XAMPP setup, the username is often `root` and password blank; use your actual local credentials.
8. Set `UPLOAD_DIR=C:/xampp/visitor-photo-storage`. Create this folder if needed and grant the Apache/PHP process write permission. Keep it outside `htdocs`.
9. Confirm PHP settings permit the configured file size. `post_max_size` must exceed the combined upload size plus request overhead; `upload_max_filesize` must be at least the per-photo limit.
10. Open `http://localhost/Visitor_Photo_Slideshow/`.

## Create the first administrator

Open Command Prompt or PowerShell in the project folder and run:

```powershell
php scripts/create_admin.php admin
```

The script prompts for the password twice (at least 12 characters). Password input is read from the terminal, not passed as a command-line argument. Do not put real passwords in Git or screenshots. The script is CLI-only and does not create a default account.

## Main URLs

- Visitor home: `/visitor/index.php`
- Returning visitor: `/visitor/returning.php`
- Photo upload: `/visitor/upload.php`
- Photo history: `/visitor/history.php`
- TV slideshow: `/slideshow/index.php`
- Admin login: `/admin/login.php`

## Upload behavior

Each selected file is validated independently. Valid files may be stored even if another selected file fails; the result page reports partial failures. The upload transaction commits photo records together. If the database operation fails, files moved during that request are removed as compensation.

## Privacy behavior

A visitor must check the public-display consent checkbox before upload. Only active photos linked to a granted consent record are returned by the slideshow API. Withdrawing consent hides active photos from future slideshow responses. A removal request is recorded for administrator action. Admin deletion removes the database record from active display and attempts to delete the physical file.

## Security notes and limitations

- Recovery codes are generated with `random_bytes()` and stored as SHA-256 hashes. The raw code is shown once.
- Use HTTPS for any public deployment. Configure secure cookies and web-server access controls there.
- The `.env` file must never be committed.
- Keep upload storage outside the public web root.
- This starter project does not include email-based recovery, multi-factor authentication, image malware scanning, a legal consent template, or automated retention cleanup.
- The bundled Bootstrap CSS/JS is loaded from jsDelivr; an internet connection is needed unless you download and serve Bootstrap locally.
- The slideshow API is intended for a single event display. For a high-traffic public deployment, add caching, observability and a stronger abuse-control strategy.

## Tests

See `tests/manual_test_plan.md` and `tests/test_results.md`. The PHP syntax checks recorded there were executed in the packaging environment. MySQL integration tests must be run in your XAMPP environment.

## Git setup

```powershell
git init
git add .
git commit -m "Initial Visitor Photo Slideshow application"
```

Continue making small, meaningful commits. Verify `.env` is ignored before pushing to GitHub.

## Deployment

No public deployment is included. Add a deployment URL here only after a real deployment is completed and verified.
