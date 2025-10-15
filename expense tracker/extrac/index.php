<?php
session_start();

// Initialize transactions array in session if not exists
if (!isset($_SESSION['transactions'])) {
    $_SESSION['transactions'] = [];
}

// Initialize categories if not exists
if (!isset($_SESSION['categories'])) {
    $_SESSION['categories'] = [
        'income' => ['Salary', 'Freelance', 'Investments', 'Gifts'],
        'expense' => ['Food', 'Transportation', 'Bills', 'Shopping', 'Entertainment', 'Others']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Expense Tracker</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="transactions.php">Transactions</a>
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
        <!-- Dashboard Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Income</h5>
                        <p class="card-text h4">
                            <?php
                            $totalIncome = array_reduce($_SESSION['transactions'], function($carry, $item) {
                                return $carry + ($item['type'] === 'income' ? $item['amount'] : 0);
                            }, 0);
                            echo '₹' . number_format($totalIncome, 2);
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Expenses</h5>
                        <p class="card-text h4">
                            <?php
                            $totalExpense = array_reduce($_SESSION['transactions'], function($carry, $item) {
                                return $carry + ($item['type'] === 'expense' ? $item['amount'] : 0);
                            }, 0);
                            echo '₹' . number_format($totalExpense, 2);
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Balance</h5>
                        <p class="card-text h4">
                            <?php
                            $balance = $totalIncome - $totalExpense;
                            echo '₹' . number_format($balance, 2);
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Transaction Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Transaction</h5>
            </div>
            <div class="card-body">
                <form action="add_transaction.php" method="post">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select class="form-select" name="type" id="transactionType" required>
                                    <option value="income">Income</option>
                                    <option value="expense">Expense</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" id="categorySelect" required>
                                    <?php foreach ($_SESSION['categories']['income'] as $category): ?>
                                        <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Amount (₹)</label>
                                <input type="number" class="form-control" name="amount" step="0.01" min="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" name="description" placeholder="Enter description">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Transaction</button>
                </form>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Transactions</h5>
                <a href="transactions.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($_SESSION['transactions'])): ?>
                    <p class="text-muted text-center py-4">No transactions yet. Add your first transaction above!</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recentTransactions = array_slice(array_reverse($_SESSION['transactions']), 0, 5);
                                foreach ($recentTransactions as $transaction): 
                                    $isIncome = $transaction['type'] === 'income';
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
</body>
</html>
