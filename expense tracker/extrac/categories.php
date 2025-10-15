<?php
session_start();

// Initialize categories if not exists
if (!isset($_SESSION['categories'])) {
    $_SESSION['categories'] = [
        'income' => ['Salary', 'Freelance', 'Investments', 'Gifts'],
        'expense' => ['Food', 'Transportation', 'Bills', 'Shopping', 'Entertainment', 'Others']
    ];
}

// Handle category actions
$message = '';
$messageType = '';

// Add new category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $type = $_POST['type'] ?? '';
    $name = trim($_POST['name'] ?? '');
    
    if (empty($name)) {
        $message = 'Category name cannot be empty';
        $messageType = 'danger';
    } elseif (in_array($name, $_SESSION['categories'][$type] ?? [])) {
        $message = 'This category already exists';
        $messageType = 'warning';
    } else {
        $_SESSION['categories'][$type][] = $name;
        $message = 'Category added successfully';
        $messageType = 'success';
    }
}

// Delete category
if (isset($_GET['delete_type']) && isset($_GET['delete_name'])) {
    $deleteType = $_GET['delete_type'];
    $deleteName = $_GET['delete_name'];
    
    if (isset($_SESSION['categories'][$deleteType])) {
        $index = array_search($deleteName, $_SESSION['categories'][$deleteType]);
        if ($index !== false) {
            // Check if category is in use
            $inUse = false;
            foreach ($_SESSION['transactions'] ?? [] as $transaction) {
                if ($transaction['type'] === $deleteType && $transaction['category'] === $deleteName) {
                    $inUse = true;
                    break;
                }
            }
            
            if ($inUse) {
                $message = 'Cannot delete category: it is being used in transactions';
                $messageType = 'danger';
            } else {
                array_splice($_SESSION['categories'][$deleteType], $index, 1);
                $message = 'Category deleted successfully';
                $messageType = 'success';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Expense Tracker</title>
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
            <h2>Manage Categories</h2>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Category</h5>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select" required>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="add_category" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg"></i> Add
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories List -->
        <div class="row">
            <!-- Income Categories -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Income Categories</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($_SESSION['categories']['income'])): ?>
                            <p class="text-muted p-3 mb-0">No income categories found</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($_SESSION['categories']['income'] as $category): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo htmlspecialchars($category); ?>
                                        <div>
                                            <a href="edit_category.php?type=income&name=<?php echo urlencode($category); ?>" 
                                               class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="?delete_type=income&delete_name=<?php echo urlencode($category); ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Expense Categories -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Expense Categories</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($_SESSION['categories']['expense'])): ?>
                            <p class="text-muted p-3 mb-0">No expense categories found</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($_SESSION['categories']['expense'] as $category): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo htmlspecialchars($category); ?>
                                        <div>
                                            <a href="edit_category.php?type=expense&name=<?php echo urlencode($category); ?>" 
                                               class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="?delete_type=expense&delete_name=<?php echo urlencode($category); ?>" 
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Are you sure you want to delete this category? This action cannot be undone.')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
