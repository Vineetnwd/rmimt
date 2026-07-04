<?php
require_once '../includes/config.php';
requireLogin();

$staffCond = "";
$staffWhere = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCond = " AND st.created_by = $adminId";
    $staffWhere = " WHERE st.created_by = $adminId";
}

// Fetch all students for search select dropdown
$studentsList = $pdo->query("
    SELECT st.admission_id, st.student_name, st.student_id, st.course, s.session_name 
    FROM students st 
    JOIN academic_sessions s ON st.session_id = s.id 
    $staffWhere
    ORDER BY st.student_name
")->fetchAll();

$admission_id = null;
if (isset($_GET['admission_id'])) {
    $admission_id = intval($_GET['admission_id']);
}

$student = null;
$structures = [];
$transactions = [];
$totalStructured = 0;
$totalPaid = 0;
$netDues = 0;

if ($admission_id) {
    // Fetch student details
    $stmt = $pdo->prepare("
        SELECT st.*, s.session_name, a.application_number, a.phone, a.email, a.address, a.city, a.state, a.pincode 
        FROM students st 
        JOIN academic_sessions s ON st.session_id = s.id 
        JOIN admissions a ON st.admission_id = a.id 
        WHERE st.admission_id = ?$staffCond
    ");
    $stmt->execute([$admission_id]);
    $student = $stmt->fetch();

    if ($student) {
        // Fetch fee structures
        $stmt = $pdo->prepare("SELECT * FROM fee_structures WHERE course = ? AND session_id = ?");
        $stmt->execute([$student['course'], $student['session_id']]);
        $structures = $stmt->fetchAll();

        // Fetch transactions
        $stmt = $pdo->prepare("SELECT * FROM fee_transactions WHERE admission_id = ?" . str_replace("st.", "", $staffCond) . " ORDER BY payment_date DESC, id DESC");
        $stmt->execute([$admission_id]);
        $transactions = $stmt->fetchAll();

        // Compute math
        foreach ($structures as $fs) {
            $totalStructured += floatval($fs['amount']);
        }
        foreach ($transactions as $txn) {
            $totalPaid += floatval($txn['amount_paid']);
        }
        $netDues = $totalStructured - $totalPaid;
    }
}
?>
<?php
$pageTitle = "Student Fee Ledger | RMIMT Admin";
$pageHeader = "Student Fee Ledger";
$badgeText = "Finance";
$extraHead = '<style>
    /* Sleek Ghost Scrollbar Styles */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent; 
    }
    ::-webkit-scrollbar-thumb {
        background: rgba(156, 163, 175, 0.3) !important;
        border-radius: 10px !important;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: rgba(156, 163, 175, 0.5) !important; 
    }
    * {
        scrollbar-width: thin;
        scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
    }

    .ledger-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }
    .student-profile-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 1.5rem;
        box-shadow: var(--shadow);
        margin-bottom: 1.75rem;
        display: flex;
        gap: 1.5rem;
        align-items: center;
    }
    .student-profile-photo {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        overflow: hidden;
        background: #f1f5f9;
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .student-profile-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .student-profile-photo span {
        font-size: 2.5rem;
        color: #94a3b8;
    }
    .student-profile-details h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 0.25rem;
    }
    .student-profile-details p {
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .print-btn-container {
        display: flex;
        gap: 0.5rem;
    }
    .print-header {
        display: none;
    }
    
    @media (max-width: 768px) {
        .student-profile-card {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 1.25rem;
            gap: 1rem;
        }

        .student-profile-photo {
            width: 70px;
            height: 70px;
        }

        .student-profile-details h2 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .student-profile-details p {
            font-size: 0.82rem;
            line-height: 1.5;
            margin-bottom: 0.4rem;
        }

        /* Handle long pipe-separated strings cleanly on narrow viewports */
        .student-profile-details p strong {
            display: inline-block;
            margin-top: 0.1rem;
        }

        .ledger-summary-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            padding: 1rem !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 1rem !important;
            box-sizing: border-box;
            width: 100%;
        }

        .stat-info {
            text-align: left;
        }

        .stat-info h3 {
            font-size: 0.8rem !important;
            margin-bottom: 0.2rem;
        }

        .stat-info .value {
            font-size: 1.3rem !important;
        }

        .inline-form {
            flex-direction: column !important;
            gap: 1rem !important;
            align-items: stretch !important;
        }

        .filter-actions {
            display: flex;
            gap: 0.5rem;
            width: 100%;
        }

        .filter-actions .btn {
            flex: 1;
            justify-content: center;
        }
    }

    @media print {
        @page { margin: 1cm; }
        body {
            background: white;
            color: #000;
            padding: 0;
            font-size: 11px;
        }
        .sidebar, .topbar, .no-print, .print-btn-container, .stat-trend, .student-profile-photo {
            display: none !important;
        }
        .print-header {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0A327B;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .print-header .institute-info img {
            max-height: 70px;
            margin-bottom: 5px;
        }
        .print-header .institute-info p {
            margin: 0; color: #64748b; font-size: 0.9rem;
        }
        .print-header .ledger-title {
            text-align: right;
        }
        .print-header .ledger-title h2 {
            margin: 0; color: #E67E22; font-size: 1.5rem; text-transform: uppercase;
        }
        .print-header .ledger-title p {
            margin: 5px 0 0; font-weight: 600; color: #1e293b;
        }
        .admin-main {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .page-content {
            padding: 0 !important;
        }
        .student-profile-card, .panel, .stat-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 4px !important;
            break-inside: avoid;
        }
        .data-table th, .data-table td {
            white-space: normal !important;
            padding: 0.4rem !important;
        }
        .stat-card {
            padding: 0.75rem !important;
            gap: 0.5rem !important;
        }
        .stat-icon {
            width: 32px !important;
            height: 32px !important;
            font-size: 1rem !important;
        }
        .stat-info h3 {
            font-size: 0.65rem !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .stat-info .value {
            font-size: 1.15rem !important;
            word-break: break-word;
        }
    }
</style>';
include 'header.php';
?>

<!-- Search Student Bar (no-print) -->
<div class="panel mb-2 no-print">
    <div class="panel-body" style="padding:1.25rem 1.5rem;">
        <form method="GET" class="inline-form">
            <div style="flex:1; min-width:280px;">
                <label class="form-label">Search / Select Student</label>
                <select name="admission_id" class="form-control" onchange="this.form.submit()" required>
                    <option value="">— Select Student —</option>
                    <?php foreach ($studentsList as $sl): ?>
                        <option value="<?php echo $sl['admission_id']; ?>" <?php echo $admission_id == $sl['admission_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sl['student_name'] . ' (' . $sl['student_id'] . ') — ' . $sl['course'] . ' [' . $sl['session_name'] . ']'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">📊 View Ledger</button>
                <?php if ($admission_id): ?>
                    <a href="ledger.php" class="btn btn-outline">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if ($student): ?>

    <!-- Actions bar (no-print) -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;" class="no-print">
        <div>
            <a href="fees.php" class="btn btn-success">💰 Collect Payment</a>
        </div>
        <div class="print-btn-container">
            <button onclick="window.print()" class="btn btn-primary">🖨 Print Statement</button>
        </div>
    </div>

    <!-- Print Header -->
    <div class="print-header">
        <div class="institute-info">
            <img src="../assets/images/rmimt_logo.png" alt="RMIMT Logo">
            <p>Bishambhrapur, Manjhagarh, Gopalganj, Bihar</p>
        </div>
        <div class="ledger-title">
            <h2>Student Fee Ledger</h2>
            <p>Printed: <?php echo date('d M Y'); ?></p>
        </div>
    </div>

    <!-- Student Profile Summary -->
    <div class="student-profile-card">
        <div class="student-profile-photo">
            <?php if (!empty($student['photo_path'])): ?>
                <img src="../<?php echo htmlspecialchars($student['photo_path']); ?>" alt="Student Photo">
            <?php else: ?>
                <span>👤</span>
            <?php endif; ?>
        </div>
        <div class="student-profile-details">
            <h2><?php echo htmlspecialchars($student['student_name']); ?></h2>
            <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?> &nbsp;|&nbsp;
                <strong>App No:</strong> <?php echo htmlspecialchars($student['application_number']); ?></p>
            <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?> &nbsp;|&nbsp;
                <strong>Session:</strong> <?php echo htmlspecialchars($student['session_name']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone']); ?> &nbsp;|&nbsp;
                <strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
        </div>
    </div>

    <!-- Financial Summary Cards -->
    <div class="ledger-summary-grid">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <h3>Total Structured</h3>
                <div class="value">₹<?php echo number_format($totalStructured, 2); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">💰</div>
            <div class="stat-info">
                <h3>Total Paid</h3>
                <div class="value" style="color: var(--success);">₹<?php echo number_format($totalPaid, 2); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <h3>Outstanding Dues</h3>
                <div class="value" style="color: <?php echo $netDues > 0 ? 'var(--danger)' : 'var(--success)'; ?>;">
                    ₹<?php echo number_format($netDues, 2); ?>
                </div>
            </div>
            <?php if ($netDues <= 0): ?>
                <span class="stat-trend trend-up" style="background:#f0fdf4; color:var(--success);">Paid</span>
            <?php else: ?>
                <span class="stat-trend trend-up" style="background:#fef2f2; color:var(--danger);">Dues</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Detailed Breakdown by Fee Type -->
    <div class="panel mb-2">
        <div class="panel-header">
            <h3>📊 Fee Breakdown Ledger</h3>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fee Category</th>
                        <th>Total Structured (INR)</th>
                        <th>Paid To Date (INR)</th>
                        <th>Outstanding Balance (INR)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Accumulate payments by type
                    $paidByType = [];
                    foreach ($transactions as $txn) {
                        $t = $txn['fee_type'];
                        $paidByType[$t] = ($paidByType[$t] ?? 0) + floatval($txn['amount_paid']);
                    }

                    // Render structured items
                    $matchedTypes = [];
                    foreach ($structures as $fs):
                        $type = $fs['fee_type'];
                        $matchedTypes[] = $type;
                        $structAmt = floatval($fs['amount']);
                        $paidAmt = $paidByType[$type] ?? 0;
                        $balAmt = $structAmt - $paidAmt;
                        ?>
                        <tr>
                            <td><strong><?php echo ucfirst($type); ?> Fee</strong></td>
                            <td>₹<?php echo number_format($structAmt, 2); ?></td>
                            <td style="color:var(--success); font-weight:600;">₹<?php echo number_format($paidAmt, 2); ?></td>
                            <td style="color:<?php echo $balAmt > 0 ? 'var(--danger)' : 'var(--success)'; ?>; font-weight:600;">
                                ₹<?php echo number_format($balAmt, 2); ?>
                            </td>
                            <td>
                                <?php if ($balAmt <= 0): ?>
                                    <span class="badge badge-success">Fully Paid</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Due</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Check if any transaction happened for a type NOT in structures (like Other or Consolidated) -->
                    <?php
                    $unstructuredPaid = 0;
                    foreach ($paidByType as $type => $amt) {
                        if (!in_array($type, $matchedTypes)) {
                            $unstructuredPaid += $amt;
                        }
                    }
                    if ($unstructuredPaid > 0):
                        ?>
                        <tr>
                            <td><strong>Other / Miscellaneous Payments</strong></td>
                            <td>₹0.00</td>
                            <td style="color:var(--success); font-weight:600;">
                                ₹<?php echo number_format($unstructuredPaid, 2); ?></td>
                            <td style="color:var(--success); font-weight:600;">
                                -₹<?php echo number_format($unstructuredPaid, 2); ?> <small>(Advance)</small></td>
                            <td><span class="badge badge-info">Extra / Misc</span></td>
                        </tr>
                    <?php endif; ?>

                    <tr class="total-row" style="font-weight:700; background:#f8fafc;">
                        <td>TOTAL SUMMARY</td>
                        <td>₹<?php echo number_format($totalStructured, 2); ?></td>
                        <td style="color:var(--success);">₹<?php echo number_format($totalPaid, 2); ?></td>
                        <td style="color:<?php echo $netDues > 0 ? 'var(--danger)' : 'var(--success)'; ?>;">
                            ₹<?php echo number_format($netDues, 2); ?></td>
                        <td>
                            <?php if ($netDues <= 0): ?>
                                <span class="badge badge-success">No Dues</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Outstanding Dues</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="panel">
        <div class="panel-header">
            <h3>🧾 Transaction History (Receipts Issued)</h3>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Payment Date</th>
                        <th>Fee Category</th>
                        <th>Payment Mode</th>
                        <th>Reference Number</th>
                        <th>Amount Paid</th>
                        <th class="no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $txn): ?>
                        <tr>
                            <td><code
                                    style="background:#f1f5f9; padding:0.2rem 0.5rem; border-radius:4px; font-size:0.78rem;"><?php echo $txn['receipt_number']; ?></code>
                            </td>
                            <td><?php echo date('d M Y', strtotime($txn['payment_date'])); ?></td>
                            <td><span class="badge badge-muted"><?php echo ucfirst($txn['fee_type']); ?></span></td>
                            <td><span class="badge badge-info"><?php echo ucfirst($txn['payment_mode']); ?></span></td>
                            <td><?php echo htmlspecialchars($txn['transaction_reference'] ?: 'N/A'); ?></td>
                            <td><strong
                                    style="color:var(--success);">₹<?php echo number_format($txn['amount_paid'], 2); ?></strong>
                            </td>
                            <td class="no-print"><a href="receipt.php?id=<?php echo $txn['id']; ?>" target="_blank"
                                    class="btn btn-sm btn-outline">🖨 Print</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="7" class="empty-state">No payment transactions recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php else: ?>
    <!-- Empty State Prompt -->
    <div class="panel">
        <div class="panel-body" style="text-align:center; padding:5rem 2rem; color:var(--text-muted);">
            <div style="font-size:4rem; opacity:0.3; margin-bottom:1.5rem;">🧾</div>
            <h2>No Student Selected</h2>
            <p style="margin-top:0.5rem; font-size:0.95rem;">Please select a student from the dropdown above to view their
                financial ledger.</p>
        </div>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>