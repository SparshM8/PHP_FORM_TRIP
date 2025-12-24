Test suite (basic)

This folder contains a simple CLI test script to exercise the form and optionally verify database insertion.

Prerequisites
- PHP CLI with cURL support
- Web server running the project (XAMPP) at the URL you pass to the script (default: http://localhost/testing/first/index.php)

Run the POST test
- Basic usage:
  php tests/test_submit.php

- With a custom URL and email:
  php tests/test_submit.php --url=http://localhost/testing/first/index.php --email=test@example.com

- To also verify database insertion (requires DB credentials):
  php tests/test_submit.php --db-user=root --db-pass= --db-name=php_practice

Notes
- The script posts a sample payload and checks for a thank-you message or redirection to `thankyou.php`.
- Database verification is optional and only runs when both `--db-user` and `--db-name` are provided.
