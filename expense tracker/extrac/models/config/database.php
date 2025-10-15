<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');     // Default XAMPP username
define('DB_PASSWORD', '');         // Default XAMPP password is empty
define('DB_NAME', 'expense_tracker');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Initialize database tables if they don't exist
function initializeDatabase() {
    $conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD);
    
    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if ($conn->query($sql) === FALSE) {
        die("Error creating database: " . $conn->error);
    }
    
    // Select the database
    $conn->select_db(DB_NAME);
    
    // Create categories table
    $sql = "CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('income', 'expense') NOT NULL,
        name VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_category (type, name)
    )";
    
    if ($conn->query($sql) === FALSE) {
        die("Error creating categories table: " . $conn->error);
    }
    
    // Create transactions table
    $sql = "CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type ENUM('income', 'expense') NOT NULL,
        category_id INT NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        description TEXT,
        date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
    )";
    
    if ($conn->query($sql) === FALSE) {
        die("Error creating transactions table: " . $conn->error);
    }
    
    // Insert default categories if they don't exist
    $defaultCategories = [
        'income' => ['Salary', 'Freelance', 'Investments', 'Gifts'],
        'expense' => ['Food', 'Transportation', 'Bills', 'Shopping', 'Entertainment', 'Others']
    ];
    
    foreach ($defaultCategories as $type => $categories) {
        foreach ($categories as $category) {
            $stmt = $conn->prepare("INSERT IGNORE INTO categories (type, name) VALUES (?, ?)");
            $stmt->bind_param("ss", $type, $category);
            $stmt->execute();
            $stmt->close();
        }
    }
    
    $conn->close();
}

// Call initialize function when this file is included
initializeDatabase();
?>
