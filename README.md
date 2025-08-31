CRUD Operations

A simple PHP-based CRUD (Create, Read, Update, Delete) application designed to manage product data.

📦 Overview

This project provides a basic interface to perform CRUD operations on product records. It utilizes PHP for backend logic and MySQL for database management.

🛠️ Technologies Used

Backend: PHP

Database: MySQL

Frontend: HTML

⚙️ Setup Instructions
Prerequisites

Ensure you have the following installed:

PHP 7.4 or higher

MySQL

A web server like Apache or Nginx

Installation Steps

Clone the repository:

git clone https://github.com/D9pro88o/CRUD-Operations.git
cd CRUD-Operations


Set up the database:

Create a new database in MySQL:

CREATE DATABASE crud_operations;


Import the database schema (if provided) or manually create tables as needed.

Configure database connection:

Edit connect.php to include your database credentials:

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_operations";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


Upload the project files to your web server's root directory.

Access the application via your browser:

http://localhost/CRUD-Operations/main.php

🧩 File Structure

connect.php: Database connection script.

main.php: Main interface for displaying and managing products.

create.php: Form for adding new products.

Edit.php: Form for editing existing products.

Remove.php: Script for deleting products.

Product.php: Class handling product-related operations.

uploads/: Directory for storing uploaded product images.

🛠️ Features

Create: Add new products with details like name, description, price, and image.

Read: View a list of all products.

Update: Edit existing product details.

Delete: Remove products from the database.

🤝 Contributing

Contributions are welcome! To contribute:

Fork the repository.

Create a new branch (git checkout -b feature-name).

Commit your changes (git commit -am 'Add new feature').

Push to the branch (git push origin feature-name).

Create a new Pull Request.
