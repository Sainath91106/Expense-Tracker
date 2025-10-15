<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    $type = $_POST['type'] ?? '';
    $category = trim($_POST['category'] ?? '');
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    
    // Validate required fields
    $errors = [];
    
    if (!in_array($type, ['income', 'expense'])) {
        $errors[] = 'Invalid transaction type';
    }
    
    if (empty($category)) {
        $errors[] = 'Category is required';
    }
    
    if ($amount === false || $amount <= 0) {
        $errors[] = 'Please enter a valid amount';
    }
    
    if (empty($date) || !strtotime($date)) {
        $errors[] = 'Please enter a valid date';
    }
    
    // If no errors, add the transaction
    if (empty($errors)) {
        // Initialize transactions array if not exists
        if (!isset($_SESSION['transactions'])) {
            $_SESSION['transactions'] = [];
        }
        
        // Add the new transaction
        $_SESSION['transactions'][] = [
            'type' => $type,
            'category' => $category,
            'amount' => (float)$amount,
            'date' => $date,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Redirect to transactions page with success message
        $_SESSION['success_message'] = 'Transaction added successfully!';
        header('Location: transactions.php');
        exit();
    } else {
        // Store errors in session and redirect back
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
        exit();
    }
} else {
    // If not a POST request, redirect to home
    header('Location: index.php');
    exit();
}
