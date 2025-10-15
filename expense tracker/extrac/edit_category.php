<?php
session_start();

// Check if type and name parameters are provided
if (!isset($_GET['type']) || !isset($_GET['name']) || !isset($_SESSION['categories'][$_GET['type']])) {
    header('Location: categories.php');
    exit();
}

$type = $_GET['type'];
$oldName = $_GET['name'];

// Check if category exists
if (!in_array($oldName, $_SESSION['categories'][$type])) {
    $_SESSION['error_message'] = 'Category not found';
    header('Location: categories.php');
    exit();
}

$newName = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['name'] ?? '');
    
    if (empty($newName)) {
        $error = 'Category name cannot be empty';
    } elseif ($newName !== $oldName && in_array($newName, $_SESSION['categories'][$type])) {
        $error = 'This category already exists';
    } else {
        // Update category name
        $index = array_search($oldName, $_SESSION['categories'][$type]);
        if ($index !== false) {
            $_SESSION['categories'][$type][$index] = $newName;
            
            // Update all transactions with the old category name
            foreach ($_SESSION['transactions'] as &$transaction) {
                if ($transaction['type'] === $type && $transaction['category'] === $oldName) {
                    $transaction['category'] = $newName;
                }
            }
            
            $_SESSION['success_message'] = 'Category updated successfully';
            header('Location: categories.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - Expense Tracker</title>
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
                        <a class="nav-link" href="transactions.php">Transactions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="categories.php">Categories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Edit Category</h2>
            <a href="categories.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <input type="text" class="form-control" value="<?php echo ucfirst($type); ?>" disabled>
                        <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($newName ?: $oldName); ?>" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Changes
                        </button>
                        <a href="categories.php" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
