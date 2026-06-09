<?php
// Include the database connection file
require_once '../config/db.php';

// Include the student navbar for session verification and validation
require_once '../includes/studentNav.php';

$current_user = $_SESSION['username'];

// 1. FETCH THE STUDENT ID BASED ON CURRENT SESSION USERNAME
$student_query = "SELECT id FROM students WHERE username = ?";
$stmt = $conn->prepare($student_query);
$stmt->bind_param("s", $current_user);
$stmt->execute();
$student_result = $stmt->get_result();

$ledger_found = false;

if ($student_result->num_rows == 1) {
    $student_row = $student_result->fetch_assoc();
    $student_id = $student_row['id'];

    // 2. FETCH MATCHING ACCOUNT LEDGER TRANSACTION INVOICE VALUES
    $fee_query = "SELECT total_fee, amount_paid, payment_date FROM fees WHERE student_id = ?";
    $fee_stmt = $conn->prepare($fee_query);
    $fee_stmt->bind_param("i", $student_id);
    $fee_stmt->execute();
    $fee_result = $fee_stmt->get_result();

    if ($fee_result->num_rows == 1) {
        $ledger_data = $fee_result->fetch_assoc();
        $pending_balance = $ledger_data['total_fee'] - $ledger_data['amount_paid'];
        $ledger_found = true;
    }
} else {
    die("Error: Student record profile could not be localized.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Fee Status</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            <div style="width:100% ;" >
                <button class="btn-primary no-print-btn" onclick="window.print()" style="margin-bottom: 25px; display: flex; justify-content: center; ">Print Fee Statement</button>
            </div>

            <h2>My Personal Fee Statements</h2>

            <fieldset>
                <legend>Financial Statement Status Overview</legend>
                <?php if ($ledger_found): ?>
                    
                    <table class="profile-info-table">
                        <tr>
                            <td><strong>Total Course Tuition Fee:</strong></td>
                            <td>$<?php echo number_format($ledger_data['total_fee'], 2); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Total Amount Transacted/Paid:</strong></td>
                            <td style="color: var(--primary-dark); font-weight: 600;">$<?php echo number_format($ledger_data['amount_paid'], 2); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Net Outstanding Pending Due:</strong></td>
                            <td>
                                <strong style="color: <?php echo ($pending_balance > 0) ? '#c0392b' : 'var(--primary-dark)'; ?>;">
                                    $<?php echo number_format($pending_balance, 2); ?>
                                </strong>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Last Recorded Payment Date:</strong></td>
                            <td><?php echo $ledger_data['payment_date'] ? $ledger_data['payment_date'] : 'No records yet'; ?></td>
                        </tr>
                    </table>
                    
                <?php else: ?>
                    <div class="instruction-highlight-box" style="margin-top: 0;">
                        <strong>Notice:</strong> No fee configuration model invoices have been generated for your student account profile yet.
                    </div>
                <?php endif; ?>
            </fieldset>

        </div>
    </div>

</body>
</html>