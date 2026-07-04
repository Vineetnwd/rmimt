<?php
require_once '../includes/config.php';
requireLogin();

$staffCond = "";
$staffWhere = "";
$staffWhereTxns = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCond = " AND created_by = $adminId";
    $staffWhere = " WHERE created_by = $adminId";
    $staffWhereTxns = " WHERE t.created_by = $adminId";
}

// Fetch stats
$totalStudents     = $pdo->query("SELECT COUNT(*) FROM admissions" . ($staffWhere ?: ''))->fetchColumn();
$confirmedStudents = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status = 'confirmed'" . $staffCond)->fetchColumn();
$pendingAdmissions = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status = 'pending'" . $staffCond)->fetchColumn();
$newEnquiries      = $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status = 'new'" . $staffCond)->fetchColumn();
$totalFees         = $pdo->query("SELECT COALESCE(SUM(amount_paid),0) FROM fee_transactions" . ($staffWhere ?: ''))->fetchColumn();
$todayFees         = $pdo->query("SELECT COALESCE(SUM(amount_paid),0) FROM fee_transactions WHERE DATE(payment_date) = CURDATE()" . $staffCond)->fetchColumn();
$thisMonthFees     = $pdo->query("SELECT COALESCE(SUM(amount_paid),0) FROM fee_transactions WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())" . $staffCond)->fetchColumn();

// Recent admissions
$recentAdmissions = $pdo->query("SELECT student_name, course, phone, status, photo_path, created_at FROM admissions" . ($staffWhere ?: '') . " ORDER BY created_at DESC LIMIT 7")->fetchAll();

// Recent transactions
$recentTxns = $pdo->query("SELECT t.id, t.receipt_number, t.amount_paid, t.payment_mode, t.payment_date, a.student_name, a.course FROM fee_transactions t JOIN admissions a ON t.admission_id = a.id" . ($staffWhereTxns ?: '') . " ORDER BY t.created_at DESC LIMIT 5")->fetchAll();

// Course-wise breakdown
$courseStats = $pdo->query("SELECT course, COUNT(*) as total, SUM(CASE WHEN status='confirmed' THEN 1 ELSE 0 END) as confirmed FROM admissions" . ($staffWhere ?: '') . " GROUP BY course")->fetchAll();
?>
<?php
$pageTitle = "Dashboard | RMIMT Admin";
$pageHeader = "Dashboard Overview";
$badgeText = "Admin";
$topbarAction = '<span style="font-size:0.85rem; color: var(--text-muted);">' . date('l, d F Y') . '</span>';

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

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr !important;
            gap: 0.75rem !important;
        }
        
        .stat-card {
            padding: 1rem !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 1rem !important;
            box-sizing: border-box;
            width: 100%;
            position: relative;
        }

        .stat-info {
            text-align: left;
        }

        .stat-info h3 {
            font-size: 0.8rem !important;
            margin-bottom: 0.2rem;
            white-space: normal !important;
        }

        .stat-info .value {
            font-size: 1.3rem !important;
            margin-bottom: 0.1rem;
        }
        
        .stat-trend {
            position: absolute !important;
            top: 1rem !important;
            right: 1rem !important;
            margin: 0 !important;
        }

        .g2 {
            display: flex !important;
            flex-direction: column !important;
            gap: 1rem !important;
        }
    }
</style>';

include 'header.php';
?>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">🎓</div>
                <div class="stat-info">
                    <h3>Total Applications</h3>
                    <div class="value"><?php echo $totalStudents; ?></div>
                    <div class="sub"><?php echo $confirmedStudents; ?> confirmed</div>
                </div>
                <span class="stat-trend trend-up">+Active</span>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">⏳</div>
                <div class="stat-info">
                    <h3>Pending Admissions</h3>
                    <div class="value" style="color: var(--warning);"><?php echo $pendingAdmissions; ?></div>
                    <div class="sub">Awaiting review</div>
                </div>
                <?php if($pendingAdmissions > 0): ?>
                <span class="stat-trend trend-up" style="background:#fffbeb; color: var(--warning);">Action!</span>
                <?php endif; ?>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">💬</div>
                <div class="stat-info">
                    <h3>New Enquiries</h3>
                    <div class="value" style="color: var(--info);"><?php echo $newEnquiries; ?></div>
                    <div class="sub">Unread messages</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">💰</div>
                <div class="stat-info">
                    <h3>Total Fee Collected</h3>
                    <div class="value" style="color: var(--success); font-size: 1.4rem;">₹<?php echo number_format($totalFees); ?></div>
                    <div class="sub">This month: ₹<?php echo number_format($thisMonthFees); ?></div>
                </div>
            </div>
        </div>

        <!-- Course Breakdown + Quick Actions -->
        <div class="g2 mb-2">
            <!-- Course Breakdown -->
            <div class="panel">
                <div class="panel-header">
                    <h3>Course-wise Enrollment</h3>
                    <a href="admissions.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="panel-body" style="padding: 0;">
                    <div style="overflow-x:auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Total</th>
                                    <th>Confirmed</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courseStats as $cs): 
                                    $pct = $cs['total'] > 0 ? round(($cs['confirmed'] / $cs['total']) * 100) : 0;
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($cs['course']); ?></strong></td>
                                    <td><?php echo $cs['total']; ?></td>
                                    <td><span class="badge badge-success"><?php echo $cs['confirmed']; ?></span></td>
                                    <td>
                                        <div style="background:#e2e8f0; border-radius:10px; height:6px; width:80px;">
                                            <div style="background: var(--primary-light); height:6px; border-radius:10px; width:<?php echo $pct; ?>%;"></div>
                                        </div>
                                        <small style="color:var(--text-muted); font-size:0.7rem;"><?php echo $pct; ?>%</small>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($courseStats)): ?>
                                <tr><td colspan="4" class="empty-state">No admissions yet</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="panel">
                <div class="panel-header"><h3>Quick Actions</h3></div>
                <div class="panel-body">
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <a href="admissions.php" class="btn btn-primary btn-full" style="padding: 0.75rem;">🎓 &nbsp; Manage Admissions</a>
                        <a href="fees.php" class="btn btn-success btn-full" style="padding: 0.75rem;">💰 &nbsp; Collect Student Fee</a>
                        <a href="fee_structure.php" class="btn btn-outline btn-full" style="padding: 0.75rem;">📋 &nbsp; Manage Fee Structure</a>
                        <a href="enquiries.php" class="btn btn-outline btn-full" style="padding: 0.75rem;">💬 &nbsp; View Enquiries</a>
                        <a href="media.php" class="btn btn-outline btn-full" style="padding: 0.75rem;">🖼️ &nbsp; Manage Media Gallery</a>
                    </div>
                    <hr style="border: none; border-top: 1px solid var(--border); margin: 1.25rem 0;">
                    <div class="g2">
                        <div style="text-align: center; padding: 1rem; background: #f0fdf4; border-radius: var(--radius-sm);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--success);">₹<?php echo number_format($todayFees); ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">Today's Collection</div>
                        </div>
                        <div style="text-align: center; padding: 1rem; background: #eff6ff; border-radius: var(--radius-sm);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--info);">₹<?php echo number_format($thisMonthFees); ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">This Month</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Tables -->
        <div class="g2">
            <!-- Recent Admissions -->
            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Applications</h3>
                    <a href="admissions.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAdmissions as $row): ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.6rem;">
                                        <div class="avatar" style="overflow:hidden;">
                                            <?php if (!empty($row['photo_path'])): ?>
                                                <img src="../<?php echo htmlspecialchars($row['photo_path']); ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                            <?php else: ?>
                                                <?php echo strtoupper(substr($row['student_name'],0,1)); ?>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <div style="font-weight:600;"><?php echo htmlspecialchars($row['student_name']); ?></div>
                                            <div style="font-size:0.75rem; color:var(--text-muted);"><?php echo htmlspecialchars($row['phone']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.82rem;"><?php echo htmlspecialchars($row['course']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['status']=='confirmed' ? 'badge-success' : ($row['status']=='pending' ? 'badge-warning' : 'badge-danger'); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentAdmissions)): ?>
                            <tr><td colspan="3"><div class="empty-state"><div class="icon">📭</div>No applications yet</div></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="panel">
                <div class="panel-header">
                    <h3>Recent Payments</h3>
                    <a href="fees.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Amount</th>
                                <th>Mode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTxns as $txn): ?>
                            <tr>
                                <td>
                                    <div style="font-weight:600;"><?php echo htmlspecialchars($txn['student_name']); ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);"><?php echo $txn['receipt_number']; ?></div>
                                </td>
                                <td><strong style="color:var(--success);">₹<?php echo number_format($txn['amount_paid']); ?></strong></td>
                                <td><span class="badge badge-info"><?php echo ucfirst($txn['payment_mode']); ?></span></td>
                                <td><a href="receipt.php?id=<?php echo $txn['id']; ?>" target="_blank" class="btn btn-sm btn-outline">🖨 Print</a></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentTxns)): ?>
                            <tr><td colspan="4"><div class="empty-state"><div class="icon">💳</div>No transactions yet</div></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

<?php include 'footer.php'; ?>
