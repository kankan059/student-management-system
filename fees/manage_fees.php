<?php
// Include the database connection file
require_once '../config/db.php';

// Include the admin navbar for authentication validation
require_once '../includes/adminNav.php';

$message = "";
$error = "";

// 1. HANDLE RECORD NEW INVOICE OR INITIAL FEE STRUCTURE
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['set_fee'])) {
    $student_id = $_POST['student_id'];
    $total_fee = $_POST['total_fee'];

    $insert_sql = "INSERT INTO fees (student_id, total_fee, amount_paid) VALUES (?, ?, 0.00)
                   ON DUPLICATE KEY UPDATE total_fee = ?";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ddd", $student_id, $total_fee, $total_fee);

    if ($stmt->execute()) {
        $message = "Fee structural allocation recorded successfully!";
    } else {
        $error = "Failed to store fee allocation configuration.";
    }
}

// 2. HANDLE RECORD SUBSEQUENT FEE PAYMENT TRANSACTION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['collect_payment'])) {
    $student_id = $_POST['student_id'];
    $payment_amount = $_POST['payment_amount'];
    $current_date = date('Y-m-d');

    // Fetch active ledger metrics to calculate thresholds
    $check_sql = "SELECT total_fee, amount_paid FROM fees WHERE student_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $ledger = $check_stmt->get_result()->fetch_assoc();

    if ($ledger) {
        $pending_balance = $ledger['total_fee'] - $ledger['amount_paid'];
        
        if ($payment_amount > $pending_balance) {
            $error = "Transaction Rejected: Amount exceeds the maximum pending due balance of " . $pending_balance;
        } else {
            // Update transaction aggregates securely
            $pay_sql = "UPDATE fees SET amount_paid = amount_paid + ?, payment_date = ? WHERE student_id = ?";
            $pay_stmt = $conn->prepare($pay_sql);
            $pay_stmt->bind_param("dsi", $payment_amount, $current_date, $student_id);

            if ($pay_stmt->execute()) {
                $message = "Payment transaction recorded successfully!";
            } else {
                $error = "Failed to commit fee transaction.";
            }
        }
    } else {
        $error = "Invoice Configuration Not Found: Set the total fee allocation first.";
    }
}

// Fetch all student profile metrics for inputs selection
$students_list = $conn->query("SELECT id, name FROM students");

// 3. FETCH COMPLETE FEE STATUS LEDGER REPORT
$ledger_sql = "SELECT s.id as student_id, s.name as student_name, f.total_fee, f.amount_paid, f.payment_date 
               FROM students s 
               INNER JOIN fees f ON s.id = f.student_id";
$ledger_result = $conn->query($ledger_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Fees</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>Fee Management Module</h2>

            <?php if(!empty($message)): ?>
                <div class="alert-msg success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error)): ?>
                <div class="alert-msg error"><?php echo $error; ?></div>
            <?php endif; ?>

            <fieldset>
                <legend>Set Student Base Fee Allocation</legend>
                <form action="manage_fees.php" method="POST" class="crud-form">
                    <select name="student_id" required>
                        <option value="">-- Choose Student --</option>
                        <?php while($st = $students_list->fetch_assoc()): ?>
                            <option value="<?php echo $st['id']; ?>"><?php echo $st['id'] . " - " . htmlspecialchars($st['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="number" step="0.01" name="total_fee" placeholder="Total Allocated Fee" min="0" required>
                    <button type="submit" name="set_fee" class="btn-primary">Assign Allocation</button>
                </form>
            </fieldset>

            <fieldset>
                <legend>Collect Student Fee Payment</legend>
                <form action="manage_fees.php" method="POST" class="crud-form">
                    <select name="student_id" required>
                        <option value="">-- Choose Student --</option>
                        <?php 
                        $students_list->data_seek(0); // Reset query pointer mapping
                        while($st = $students_list->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $st['id']; ?>"><?php echo $st['id'] . " - " . htmlspecialchars($st['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <input type="number" step="0.01" name="payment_amount" placeholder="Amount to Pay" min="0.01" required>
                    <button type="submit" name="collect_payment" class="btn-primary">Post Payment</button>
                </form>
            </fieldset>

            <h3>Aggregated System Fee Balances</h3>
            
            <div class="data-table-container">
                <table class="custom-grid-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Total Invoiced Allocation</th>
                            <th>Aggregated Amount Paid</th>
                            <th>Outstanding Pending Balance</th>
                            <th>Last Transaction Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ledger_result && $ledger_result->num_rows > 0): ?>
                            <?php while($row = $ledger_result->fetch_assoc()): 
                                $pending = $row['total_fee'] - $row['amount_paid'];
                            ?>
                                <tr>
                                    <td><?php echo $row['student_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td>$<?php echo number_format($row['total_fee'], 2); ?></td>
                                    <td>$<?php echo number_format($row['amount_paid'], 2); ?></td>
                                    <td>
                                        <strong style="color: <?php echo ($pending > 0) ? '#c0392b' : 'var(--primary-dark)'; ?>;">
                                            $<?php echo number_format($pending, 2); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo $row['payment_date'] ? $row['payment_date'] : 'No Transactions'; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" align="center">No invoice allocation files or payment statements are logged yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>