# Secure File Upload Module (PHP + MySQL)

This project was created as part of a machine test. The objective was to develop a simple and secure file upload system using PHP and MySQL, with user login, file validation, and activity logging. The interface is kept minimal so the focus stays on functionality.

## Overview

- Login authentication (credentials stored in the database)
- Secure file upload after login
- Server-side file validation (type + size)
- Sanitized and unique file naming
- Uploaded files stored in an "uploads" directory
- Page to list and download uploaded files
- Log table that records every upload attempt (file name, IP, status, timestamp)

---

## Setup Instructions (XAMPP)

### 1. Place the project folder

Copy the folder `secure-upload` to your XAMPP `htdocs` directory:

**Windows:**
C:\xampp\htdocs\secure-upload

**macOS:**
/Applications/XAMPP/xamppfiles/htdocs/secure-upload

---

### 2. Start Apache and MySQL

Open the XAMPP Control Panel and start:

- Apache  
- MySQL

---

### 3. Create the database

Open phpMyAdmin in a browser:

http://localhost/phpmyadmin

Create a database (example name):

file_upload_db

---

### 4. Create required tables

Run the SQL below inside your database:

CREATE TABLE user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    filename VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(id)
);

CREATE TABLE logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    ip_address VARCHAR(50),
    file_name VARCHAR(255),
    status VARCHAR(50),
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

---

### 5. Insert a login user

Run:

INSERT INTO user (username, password)
VALUES ('admin', 'admin123');

(For real applications, passwords should be hashed.)

---

## Configure the Database Connection

The database configuration is in `db.php`.  
Make sure the values match your MySQL setup:

$host = "localhost";
$user = "root";
$pass = "";
$db   = "file_upload_db";

---

## How to Run the Project

### On Windows
1. Start Apache and MySQL from XAMPP.
2. Open this URL in your browser:

http://localhost/secure-upload/login.php

3. Log in using the credentials you inserted.
4. You will be redirected to the upload page.

### On macOS
1. Start Apache and MySQL from the XAMPP Manager.
2. Visit:

http://localhost/secure-upload/login.php

3. Log in and use the upload features.

If file uploads don’t save on macOS, adjust folder permissions:

sudo chmod -R 777 /Applications/XAMPP/xamppfiles/htdocs/secure-upload/uploads

---

## Notes

- Allowed file types and limits are handled in `upload.php`.
- The `uploads` folder is intentionally empty in GitHub.
- The project is designed to run locally as part of the assignment.
- The UI is basic and meant to demonstrate functionality clearly.

---

## Author

Developed by Gayathri Govind K
