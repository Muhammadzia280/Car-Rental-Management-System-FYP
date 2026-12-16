# Car Rental Management System — Final Year Project

Academic web application | B.Sc. Software Engineering | September 2024

A web-based car rental prototype that combines a vehicle catalogue and booking interface with PHP-based form handling, MySQL data storage and a booking dashboard.

## Project information

- **Students:** Muhammad Zia and Nawaz Sharif
- **University:** University of Science & Technology, Bannu, Pakistan
- **Session:** 2020–2024
- **Supervisor:** Engr. Muhammad Irfan
- **Co-supervisor:** Engr. Shahzad Khan

## Features represented in the source

- Fleet and rental offers pages
- Booking form with pickup and return details
- PHP booking submission and MySQL persistence
- Username/password authentication using password hashes
- Dashboard retrieving booking records from a PHP JSON endpoint
- Responsive frontend with Bootstrap and JavaScript

## Technology stack

HTML5 · CSS3 · JavaScript · Bootstrap · jQuery · PHP (MySQLi) · MySQL/MariaDB

## Project structure

```text
index.html                 Home page
fleet.html                 Vehicle catalogue
offers.html                Rental offers
login.html                 Login interface
dashboard.html             Booking dashboard
css/                       Stylesheets
js/                        JavaScript and form handling
php/                       Authentication, database and booking handlers
database/schema.sql        Reconstructed empty database schema
images/                    Website assets
fonts/                     Font assets
vendor/                    Frontend dependencies
```

## Download the complete project

The repository contains the browsable source code and the complete prepared project archive, including images, fonts and bundled dependencies. For local execution, download [`Car-Rental-Management-System-FYP.zip`](Car-Rental-Management-System-FYP.zip) and extract it into a folder named `car-rental`. Binary assets are packaged in the ZIP rather than expanded into the repository tree.

## Local setup (XAMPP)

1. Extract the complete project ZIP and copy the project folder into XAMPP's `htdocs` directory, naming it `car-rental`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/` and import `database/schema.sql`.
4. Configure PHP environment variables `DB_HOST`, `DB_USER`, `DB_PASSWORD`, and `DB_NAME` if your local database differs from the defaults. Never commit a real password.
5. Create an administrator in the `users` table using a bcrypt/password_hash-generated password hash (not plaintext) and role `admin`. For example, generate a hash locally with PHP CLI using `password_hash()`, then enter the username, hash and role in phpMyAdmin.
6. Open `http://localhost/car-rental/`; the login page is `http://localhost/car-rental/login.html`.

## Academic status and maintenance notes

The archived source was recovered from the original XAMPP project directory. The local database files and account/customer records are intentionally excluded. The included empty SQL schema is reconstructed from the PHP queries, not an exact SQL export. The repository preparation also replaces embedded database credentials with environment configuration, adds a server-side admin check to booking retrieval and uses a prepared statement for booking insertion. These changes are not part of the original 2024 submission.

This is an academic prototype, not a production-ready rental system. End-to-end execution with Apache/PHP and MySQL has not been verified after recovery. Additional security, testing, validation and deployment work is required before use with real customers.

## Acknowledgements and third-party assets

The frontend includes a PHPJabbers car rental website template; original credits are retained where present. Third-party libraries and assets remain subject to their respective licenses. No new open-source license is granted for third-party material by this repository. Confirm template/asset redistribution rights and both project authors' consent before making the repository public.
