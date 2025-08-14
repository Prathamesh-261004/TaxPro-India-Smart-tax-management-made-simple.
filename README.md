# TaxPro India - Setup Guide

## Overview
TaxPro India is a smart tax management web application with secure email OTP verification for user authentication.
It allows users to manage their tax-related services, upload/download documents, and access reports easily.

## Requirements
- XAMPP/WAMP server (PHP >= 7.4, MySQL)
- Composer (for dependency management)
- Internet connection (for sending OTP emails)

## Installation Steps
1. Download and extract the TaxPro India source code into your XAMPP 'htdocs' folder.
2. Import the `database.sql` file into your MySQL server using phpMyAdmin.
3. Install PHPMailer via Composer:
   ```bash
   composer require phpmailer/phpmailer
   ```
4. Open `db_connect.php` and update database credentials.
5. Open `otp_email.php` and update your SMTP email credentials:
   - Host
   - Username
   - Password
   - Port
6. Start Apache and MySQL in XAMPP.
7. Access the app via: `http://localhost/tax`

## Email OTP Setup
- The OTP is sent via PHPMailer to the registered email during login or registration.
- OTP is valid for a short period (default: 5 minutes).
- If OTP expires, request a new one.

## Features
- User registration & login with email OTP authentication.
- Secure document upload & download.
- Service request tracking.
- Responsive design with animations.

## Default Admin Credentials
Username: admin@example.com
Password: admin123

---
© 2025 TaxPro India

