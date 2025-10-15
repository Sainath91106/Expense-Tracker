<?php
session_start();

// Check if transaction ID is provided
if (!isset($_GET['id']) || !isset($_SESSION['transactions'][$_GET['id']])) {
    header('Location: transactions.php');
    exit();
}

$transactionId = (int)$_GET['id'];
$transaction = $_SESSION['transactions'][$transactionId];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and update transaction
    $type = $_POST['type'] ?? '';
    $category = trim($_POST['category'] ?? '');
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT);
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    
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
    
    if (empty($errors)) {
        // Update the transaction
        $_SESSION['transactions'][$transactionId] = [
            'type' => $type,
            'category' => $category,
            'amount' => (float)$amount,
            'date' => $date,
            'description' => $description,
            'created_at' => $transaction['created_at'] ?? date('Y-m-d H:i:s')
        ];
        
        $_SESSION['success_message'] = 'Transaction updated successfully!';
        header('Location: transactions.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Expense Tracker</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="transactions.php">Transactions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Categories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Transaction</h2>
            <a href="transactions.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Transactions
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select class="form-select" name="type" id="transactionType" required>
                                    <option value="income" <?php echo $transaction['type'] === 'income' ? 'selected' : ''; ?>>Income</option>
                                    <option value="expense" <?php echo $transaction['type'] === 'expense' ? 'selected' : ''; ?>>Expense</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" id="categorySelect" required>
                                    <?php 
                                    $type = $transaction['type'];
                                    foreach ($_SESSION['categories'][$type] as $category): 
                                        $selected = ($category === $transaction['category']) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo htmlspecialchars($category); ?>" <?php echo $selected; ?>>
                                            <?php echo htmlspecialchars($category); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Amount (₹)</label>
                                <input type="number" class="form-control" name="amount" step="0.01" min="0.01" 
                                       value="<?php echo htmlspecialchars($transaction['amount']); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" 
                                       value="<?php echo htmlspecialchars($transaction['date']); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" name="description" 
                               value="<?php echo htmlspecialchars($transaction['description'] ?? ''); ?>" 
                               placeholder="Enter description">
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Changes
                        </button>
                        <a href="transactions.php?delete=<?php echo $transactionId; ?>" 
                           class="btn btn-outline-danger"
                           onclick="return confirm('Are you sure you want to delete this transaction?')">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Update category dropdown based on transaction type
        document.getElementById('transactionType').addEventListener('change', function() {
            const type = this.value;
            const categorySelect = document.getElementById('categorySelect');
            categorySelect.innerHTML = '';
            
            <?php 
            foreach (['income', 'expense'] as $type) {
                echo "if (type === '$type') {";
                foreach ($_SESSION['categories'][$type] as $category) {
                    echo "const option = document.createElement('option');";
                    echo "option.value = '" . addslashes($category) . "';";
                    echo "option.textContent = '" . addslashes($category) . "';";
                    echo "categorySelect.appendChild(option);";
                }
                echo "}";
            }
            ?>
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
