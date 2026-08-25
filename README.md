# PHP Travel Form

A practical **PHP and MySQL form-handling project** that demonstrates server-side validation, prepared SQL statements, client-side feedback, and database persistence through a simple travel form.

## Features

- Server-side form processing with PHP.
- MySQL persistence through the included `setup.sql` schema.
- Prepared statements and basic input validation.
- Client-side validation with inline field feedback.
- Semantic labels, ARIA attributes, and keyboard-friendly interaction.
- Optional email notification flow with PHP `mail()` or PHPMailer SMTP configuration.
- Responsive styling and included screenshots in [`first/`](first/).

## Project structure

```text
PHP_FORM_TRIP/
├── first/
│   ├── index.php       # Form and server-side processing
│   ├── index.js        # Client-side validation and feedback
│   ├── style.css       # UI styles
│   ├── setup.sql       # Database and table definition
│   └── README.md       # Detailed setup and screenshots
├── 01.php              # Additional PHP practice file
├── 02.php              # Additional PHP practice file
└── PHP Complete Guide.pdf
```

## Local setup with XAMPP

1. Copy the repository's `first` directory into the XAMPP web root, for example `C:/xampp/htdocs/testing/first`.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Import [`first/setup.sql`](first/setup.sql) through phpMyAdmin or run:

   ```bash
   mysql -u root -p < first/setup.sql
   ```

4. Review the database credentials near the top of [`first/index.php`](first/index.php) and update them for your local environment.
5. Open `http://localhost/testing/first/index.php` in a browser and submit a test entry.

## Optional SMTP configuration

For reliable email delivery, install PHPMailer inside `first/` and configure the SMTP values documented in [`first/README.md`](first/README.md). Do not commit passwords, API keys, or production SMTP credentials.

## Security note

This is an educational project. Before deploying it publicly, add environment-based secret management, CSRF protection, stricter server-side validation, rate limiting, production error handling, and a privacy-conscious data-retention policy.

## Author

**Sparsh Mishra** — [GitHub](https://github.com/SparshM8) · [Portfolio](https://sparshm8.in/)
