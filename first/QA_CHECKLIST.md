Project QA checklist

Manual checks
1. Start Apache + MySQL (XAMPP).
2. Import `setup.sql` or confirm `php_practice.trip` exists.
3. Open `http://localhost/testing/first/index.php` in the browser.
4. Submit the form with valid data — confirm an inline success message appears (the form is hidden and you can submit another response).
5. Test client-side validation: leave required fields empty and verify inline error messages appear.
6. Test server-side validation: disable JS in the browser and submit an invalid email — verify the form shows a server-side error and no DB insert happens.
7. Check DB: confirm a new row in `trip` with the submitted email.
8. Test email: set `$sendEmail = true` and configure SMTP if needed, then submit and verify admin receives an email (or check error message if sending fails).
9. Accessibility checks: tab through the form, verify labels are announced by screen readers, field error messages appear on validation failures.

Automated checks
- Run the basic automated POST test:
  php tests/test_submit.php
- Optionally verify DB: add `--db-user` and `--db-name` arguments.

Notes
- If email sending fails, submissions are still stored in the database. Check `first/README.md` for configuration details.