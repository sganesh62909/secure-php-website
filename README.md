# Secure Product Search Website

## Project Overview

A secure electronic product search website developed using PHP, MariaDB, HTML, CSS, and JavaScript. This project demonstrates defense-in-depth against SQL injection and cross-site scripting (XSS).

## Technologies Used

- PHP 8.3.6
- MariaDB 10.11.14
- PHP Data Objects (PDO)
- HTML5, CSS3, and JavaScript
- GitHub Codespaces

## Security Features

- PDO prepared statements
- Client-side and server-side input validation
- Least-privilege database permissions
- Environment-based database credentials
- Safe DOM rendering using textContent
- Content Security Policy
- HTTP method restrictions
- Secure exception handling
- Separation of internal files from the public document root

## Setup Instructions

1. Install PHP, PDO MySQL, and MariaDB.
2. Start the MariaDB service.
3. Execute setup.sql to initialize the database.
4. Create a store_reader database account with SELECT-only permissions on secure_store.products.
5. Configure DB_USER and DB_PASSWORD environment variables.
6. Start the PHP development server with the public directory as its document root on port 8000.
7. Open the private forwarded port in GitHub Codespaces.

## Security Testing Results

| Test | Observed Result |
|---|---|
| Valid product search | HTTP 200 |
| Client-side SQL injection | Rejected |
| Client-side XSS | Rejected |
| Server-side SQL injection | HTTP 400 |
| Server-side XSS | HTTP 400 |
| Unsupported POST request | HTTP 405 |
| Direct access to setup.sql | HTTP 404 |
| Direct access to db.php | HTTP 404 |
| Unauthorized database update | Permission denied |
| Independent PDO test | Zero records for injection input |
| Independent DOM rendering test | Zero script elements created |

## Limitations

This application is an educational prototype. The completed tests demonstrate selected security controls but do not constitute a comprehensive security audit. Production deployment would require HTTPS, rate limiting, monitoring, secure secret management, and additional testing.

## Academic Context

Assignment 14 – Secure Software Design, University of the Cumberlands.

## References

- Kohnfelder (2021). Designing Secure Software.
- OWASP SQL Injection Prevention Cheat Sheet.
- OWASP Cross Site Scripting Prevention Cheat Sheet.
- NIST Secure Software Development Framework (SP 800-218).