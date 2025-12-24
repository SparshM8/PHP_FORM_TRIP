# AIMT Travel Form (first)

Small demo project: a travel form with server-side insertion into a MySQL database.

## Quick start (local with XAMPP)
1. Copy the `first` folder into your webroot, e.g. `C:/xampp/htdocs/testing/first`.
2. Start **Apache** and **MySQL** via XAMPP control panel.
3. Create the database and table:
   - Import `setup.sql` in phpMyAdmin, or run:
     ```bash
     mysql -u root -p < first/setup.sql
     ```
4. Update DB credentials if needed in `index.php` (top of file).
5. Open `http://localhost/testing/first/index.php` in your browser and submit a test entry.

## Screenshots

(Images included in this folder: `ss1.png`, `ss2.png`, `ss3.png`, `ss4.png`)

![Form — desktop view](ss1.png)

![Form — mobile view](ss2.png)

![Success message with animation](ss3.png)

![DB insertion example](ss4.png)

---

## What I added
- `setup.sql` — creates database `php_practice` and table `trip`.
- Server-side: prepared statement + basic validation (name required, email validated, numeric age).
- Client-side: JavaScript validation and inline feedback (extracted to `index.js`).
- Accessibility: added semantic `<label>` elements, per-field error messages, `aria-*` attributes, and keyboard-friendly focus behavior.
- Styling: improved success/error message styles and added styles for labels and field-level errors in `style.css`.
- Optional features: added optional transactional email (uses PHP's `mail()` by default; supports PHPMailer + SMTP when configured) and a single-page inline success message (no redirect). See configuration notes below.

### Email & redirect configuration
- By default the project attempts to send email notifications using PHP's `mail()` function. Update `$adminEmail` and `$emailFrom` in `first/index.php` to your preferred addresses.
- To use SMTP (recommended for reliable delivery):
  1. Install PHPMailer with Composer in the `first/` directory (or globally):
     ```bash
     cd first
     composer require phpmailer/phpmailer
     ```
  2. Set `$useSMTP = true` and configure `$smtpHost`, `$smtpUser`, `$smtpPass`, `$smtpPort`, `$smtpSecure` at the top of `first/index.php`.
  3. PHPMailer will be auto-loaded from `vendor/autoload.php` if present.
- If an email send fails, the form will show an error message (the submission is still stored in the DB).

## Next steps (optional)
- Make `Email` unique (uncomment the ALTER line in `setup.sql`).
- Improve accessibility (add explicit `<label>` elements and ARIA attributes).
- Add email notifications or redirect after success.
- Replace inline JS with a separate script file if preferred.

If you want, I can add the remaining improvements (accessibility, redirect, email) now — tell me which one to prioritize.