<?php
session_start();

// Handle transaction deletion
if (isset($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    if (isset($_SESSION['transactions'][$index])) {
        array_splice($_SESSION['transactions'], $index, 1);
    }
    header('Location: transactions.php');
    exit();
}

// Get all transactions in reverse chronological order
$transactions = array_reverse($_SESSION['transactions'] ?? []);

// Apply filters
$filterType = $_GET['type'] ?? '';
$filterCategory = $_GET['category'] ?? '';
$filterMonth = $_GET['month'] ?? '';

if ($filterType) {
    $transactions = array_filter($transactions, fn($t) => $t['type'] === $filterType);
}
if ($filterCategory) {
    $transactions = array_filter($transactions, fn($t) => $t['category'] === $filterCategory);
}
if ($filterMonth) {
    $transactions = array_filter($transactions, fn($t) => date('Y-m', strtotime($t['date'])) === $filterMonth);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .transaction-type-income { color: #198754; }
        .transaction-type-expense { color: #dc3545; }
    </style>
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
            <h2>Transaction History</h2>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New
            </a>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Filters</h5>
            </div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="income" <?php echo $filterType === 'income' ? 'selected' : ''; ?>>Income</option>
                            <option value="expense" <?php echo $filterType === 'expense' ? 'selected' : ''; ?>>Expense</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <?php
                            $allCategories = [];
                            if (isset($_SESSION['categories'])) {
                                $allCategories = array_merge(
                                    array_map(fn($c) => ['type' => 'income', 'name' => $c], $_SESSION['categories']['income'] ?? []),
                                    array_map(fn($c) => ['type' => 'expense', 'name' => $c], $_SESSION['categories']['expense'] ?? [])
                                );
                                
                                foreach ($allCategories as $category) {
                                    $selected = $filterCategory === $category['name'] ? 'selected' : '';
                                    echo "<option value='" . htmlspecialchars($category['name']) . "' $selected>" . 
                                         htmlspecialchars(ucfirst($category['type']) . ': ' . $category['name']) . 
                                         "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Month</label>
                        <input type="month" name="month" class="form-control" value="<?php echo htmlspecialchars($filterMonth); ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Apply Filters</button>
                        <a href="transactions.php" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($transactions)): ?>
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-receipt" style="font-size: 3rem; color: #6c757d;"></i>
                        </div>
                        <h5>No transactions found</h5>
                        <p class="text-muted">Try adjusting your filters or add a new transaction.</p>
                        <a href="index.php" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-lg"></i> Add Transaction
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $index => $transaction): 
                                    $isIncome = $transaction['type'] === 'income';
                                    $originalIndex = count($_SESSION['transactions']) - 1 - $index;
                                ?>
                                    <tr>
                                        <td><?php echo date('d M Y', strtotime($transaction['date'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $isIncome ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($transaction['type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($transaction['category']); ?></td>
                                        <td><?php echo htmlspecialchars($transaction['description'] ?? '-'); ?></td>
                                        <td class="text-end <?php echo $isIncome ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo ($isIncome ? '+' : '-') . '₹' . number_format($transaction['amount'], 2); ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <a href="edit_transaction.php?id=<?php echo $originalIndex; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="transactions.php?delete=<?php echo $originalIndex; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this transaction?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
