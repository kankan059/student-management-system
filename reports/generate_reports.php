<?php
// Include the admin navbar for authentication validation
require_once '../includes/adminNav.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Generation</title>
    <link rel="stylesheet" href="../styles/index.css">
</head>
<body>

    <div class="dashboard-container">
        <div class="main-content-pane">
            
            <h2>System Reporting Engine</h2>
            <p>Select a report category below to export fresh spreadsheet data archives instantly:</p>

            <ul class="report-list-container">
                
                <li class="report-item-card">
                    <div class="report-meta-details">
                        <strong>Student Profile Directory Report</strong>
                        <span>Extracts a master record of all registered student accounts.</span>
                    </div>
                    <a href="export_engine.php?type=students">
                        <button type="button" class="btn-primary">Export Student Directory (.csv)</button>
                    </a>
                </li>
                
                <li class="report-item-card">
                    <div class="report-meta-details">
                        <strong>Academic Performance Report Card Index</strong>
                        <span>Compiles subject marks, cumulative totals, and percentages.</span>
                    </div>
                    <a href="export_engine.php?type=marks">
                        <button type="button" class="btn-primary">Export Performance Index (.csv)</button>
                    </a>
                </li>
                
                <li class="report-item-card">
                    <div class="report-meta-details">
                        <strong>Financial Fee Ledger Report</strong>
                        <span>Outputs tracking metrics on tuition allocations, payments, and dues.</span>
                    </div>
                    <a href="export_engine.php?type=fees">
                        <button type="button" class="btn-primary">Export Financial Ledger (.csv)</button>
                    </a>
                </li>
                
            </ul>

        </div>
    </div>

</body>
</html>