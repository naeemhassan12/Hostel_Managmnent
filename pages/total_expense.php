<?php
include "config/db.php";

//  GET MONTH & YEAR 
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$year  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

// Sanitize
$month = mysqli_real_escape_string($conn, $month);
$year  = mysqli_real_escape_string($conn, $year);

//  MONTHS ARRAY 
$months = [
    1 => "January", 2 => "February", 3 => "March",
    4 => "April", 5 => "May", 6 => "June",
    7 => "July", 8 => "August", 9 => "September",
    10 => "October", 11 => "November", 12 => "December"
];

//  HANDLE FORM SUBMISSION 
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['generate'])) {
    $month = (int)$_GET['month'];
    $year  = (int)$_GET['year'];

    // Redirect to ensure page=total_expense stays
    header("Location: index.php?page=total_expense&month=$month&year=$year");
    exit;
}

//  FETCH TRANSACTIONS 
$transactions_sql = "SELECT t.transaction_type, t.amount, t.payment_method, t.description, t.transaction_date, 
                     tc.name AS category_name
                     FROM transactions t
                     LEFT JOIN categories tc ON t.category_id = tc.id
                     WHERE MONTH(t.transaction_date) = '$month'
                     AND YEAR(t.transaction_date) = '$year'
                     ORDER BY t.transaction_date ASC";
$transactions_result = mysqli_query($conn, $transactions_sql);

//  CALCULATE TOTALS 
$total_income = 0;
$total_expense = 0;
$transactions = [];
if(mysqli_num_rows($transactions_result) > 0){
    while ($row = mysqli_fetch_assoc($transactions_result)) {
        $transactions[] = $row;
        if ($row['transaction_type'] == 'income') {
            $total_income += $row['amount'];
        } else {
            $total_expense += $row['amount'];
        }
    }
}

// PROFIT OR LOSS 
$profit_loss = $total_income - $total_expense;
?>

<div class="container">
    <h2 class="mb-4">Profit & Loss Report (<?php echo $months[$month] . " - $year"; ?>)</h2>

    <!-- Month / Year Form -->
    <form method="GET" class="row g-3 mb-4" action="index.php">
        <input type="hidden" name="page" value="total_expense">
        <div class="col-md-3">
            <label>Month</label>
            <select name="month" class="form-control" required>
                <?php foreach ($months as $num => $name): ?>
                    <option value="<?php echo $num; ?>" <?php if ($num == $month) echo "selected"; ?>>
                        <?php echo $name; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Year</label>
            <input type="number" name="year" class="form-control" value="<?php echo $year; ?>" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" name="generate" class="btn btn-primary w-100">Generate Report</button>
        </div>
    </form>

    <!-- Transactions Table -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Reports</div>
        <div class="card-body p-0">
            <table class="table table-bordered m-0">
                <thead class="table-secondary">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Payment Method</th>
                        <th>Description</th>
                        <th>Amount (Rs)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($transactions) > 0): ?>
                        <?php foreach ($transactions as $row): ?>
                            <tr>
                                <td><?= $row['transaction_date'] ?></td>
                                <td><?= ucfirst($row['transaction_type']) ?></td>
                                <td><?= $row['category_name'] ?: "-" ?></td>
                                <td><?= ucfirst($row['payment_method']) ?></td>
                                <td><?= $row['description'] ?: "-" ?></td>
                                <td><?= number_format($row['amount'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No transactions found for this month</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <th colspan="5" class="text-end">Total Income</th>
                        <th>Rs <?= number_format($total_income, 2) ?></th>
                    </tr>
                    <tr class="table-danger">
                        <th colspan="5" class="text-end">Total Expenses</th>
                        <th>Rs <?= number_format($total_expense, 2) ?></th>
                    </tr>
                    <tr class="<?= $profit_loss >= 0 ? 'table-primary' : 'table-warning'; ?>">
                        <th colspan="5" class="text-end"><?= $profit_loss >= 0 ? 'Profit' : 'Loss' ?></th>
                        <th>Rs <?= number_format($profit_loss, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
