<?php
session_start();

// Ensure transactions array exists
if (!isset($_SESSION['transactions'])) {
    $_SESSION['transactions'] = [];
}

// Get filter values
$filterYear = $_GET['year'] ?? date('Y');
$filterType = $_GET['type'] ?? '';

// Prepare data for charts
$monthlyData = [];
$categoryData = [];
$transactions = $_SESSION['transactions'];

// Initialize monthly data
$months = [];
for ($i = 1; $i <= 12; $i++) {
    $month = str_pad($i, 2, '0', STR_PAD_LEFT);
    $monthName = date('M', mktime(0, 0, 0, $i, 1));
    $months[$month] = $monthName;
    $monthlyData[$month] = ['income' => 0, 'expense' => 0];
}

// Process transactions
foreach ($transactions as $transaction) {
    $year = date('Y', strtotime($transaction['date']));
    $month = date('m', strtotime($transaction['date']));
    $type = $transaction['type'];
    $category = $transaction['category'];
    $amount = $transaction['amount'];
    
    // Skip if not matching year filter
    if ($year != $filterYear) continue;
    
    // Skip if not matching type filter
    if ($filterType && $type !== $filterType) continue;
    
    // Update monthly data
    if (isset($monthlyData[$month])) {
        $monthlyData[$month][$type] += $amount;
    }
    
    // Update category data
    if (!isset($categoryData[$type][$category])) {
        $categoryData[$type][$category] = 0;
    }
    $categoryData[$type][$category] += $amount;
}

// Prepare data for charts
$monthsList = array_values($months);
$incomeData = array_column($monthlyData, 'income');
$expenseData = array_column($monthlyData, 'expense');

// Get available years for filter
$years = [];
if (!empty($transactions)) {
    $years = array_unique(array_map(fn($t) => date('Y', strtotime($t['date'])), $transactions));
    rsort($years);
    if (!in_array(date('Y'), $years)) {
        $years[] = date('Y');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            margin: auto;
            height: 300px;
            margin-bottom: 2rem;
        }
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
                        <a class="nav-link" href="transactions.php">Transactions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php">Reports</a>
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
            <h2>Financial Reports</h2>
            <form method="get" class="d-flex gap-2">
                <select name="year" class="form-select" onchange="this.form.submit()">
                    <?php foreach ($years as $year): ?>
                        <option value="<?php echo $year; ?>" <?php echo $year == $filterYear ? 'selected' : ''; ?>>
                            <?php echo $year; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">All Transactions</option>
                    <option value="income" <?php echo $filterType === 'income' ? 'selected' : ''; ?>>Income Only</option>
                    <option value="expense" <?php echo $filterType === 'expense' ? 'selected' : ''; ?>>Expenses Only</option>
                </select>
            </form>
        </div>

        <!-- Monthly Summary Chart -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Monthly Summary - <?php echo $filterYear; ?></h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Income by Category -->
            <?php if (empty($filterType) || $filterType === 'income'): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Income by Category</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($categoryData['income'])): ?>
                            <div class="chart-container">
                                <canvas id="incomeChart"></canvas>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-4">No income data available</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Expenses by Category -->
            <?php if (empty($filterType) || $filterType === 'expense'): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Expenses by Category</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($categoryData['expense'])): ?>
                            <div class="chart-container">
                                <canvas id="expenseChart"></canvas>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-4">No expense data available</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Monthly Summary Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($monthsList); ?>,
                datasets: [
                    {
                        label: 'Income',
                        data: <?php echo json_encode($incomeData); ?>,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: <?php echo json_encode($expenseData); ?>,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgba(220, 53, 69, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ₹' + context.raw.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Income by Category Chart
        <?php if (!empty($categoryData['income'])): ?>
        const incomeCtx = document.getElementById('incomeChart').getContext('2d');
        new Chart(incomeCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($categoryData['income'])); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($categoryData['income'])); ?>,
                    backgroundColor: [
                        '#28a745', '#20c997', '#17a2b8', '#6f42c1', '#fd7e14',
                        '#ffc107', '#e83e8c', '#6c757d', '#007bff', '#6610f2'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const value = context.raw;
                                const percentage = Math.round((value / total) * 100);
                                return `${context.label}: ₹${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>

        // Expenses by Category Chart
        <?php if (!empty($categoryData['expense'])): ?>
        const expenseCtx = document.getElementById('expenseChart').getContext('2d');
        new Chart(expenseCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($categoryData['expense'])); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($categoryData['expense'])); ?>,
                    backgroundColor: [
                        '#dc3545', '#fd7e14', '#ffc107', '#20c997', '#17a2b8',
                        '#6f42c1', '#e83e8c', '#6c757d', '#007bff', '#6610f2'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const value = context.raw;
                                const percentage = Math.round((value / total) * 100);
                                return `${context.label}: ₹${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
