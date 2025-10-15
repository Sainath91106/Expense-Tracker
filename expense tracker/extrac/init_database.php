<?php
// Include the database configuration
require_once __DIR__ . '/config/database.php';

// Create a new connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists\n";
} else {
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Categories table created successfully\n";
} else {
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Transactions table created successfully\n";
} else {
    die("Error creating transactions table: " . $conn->error);
}

// Insert default categories
$defaultCategories = [
    'income' => ['Salary', 'Freelance', 'Investments', 'Gifts'],
    'expense' => ['Food', 'Transportation', 'Bills', 'Shopping', 'Entertainment', 'Others']
];

foreach ($defaultCategories as $type => $categories) {
    foreach ($categories as $category) {
        $stmt = $conn->prepare("INSERT IGNORE INTO categories (type, name) VALUES (?, ?)");
        $stmt->bind_param("ss", $type, $category);
        
        if ($stmt->execute()) {
            echo "Added category: $type - $category\n";
        } else {
            echo "Error adding category $type - $category: " . $stmt->error . "\n";
        }
        
        $stmt->close();
    }
}

echo "Database initialization completed successfully!\n";
$conn->close();
?>
