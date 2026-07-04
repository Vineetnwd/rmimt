<?php
require_once '../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];
    if (in_array($action, ['contacted', 'closed'])) {
        $pdo->prepare("UPDATE enquiries SET status=?, updated_by=? WHERE id=?")->execute([$action, $_SESSION['admin_id'], $id]);
    }
    header("Location: enquiries.php"); exit;
}

$staffCond = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCond = " AND created_by = $adminId";
}

$statusFilter = $_GET['status'] ?? 'all';
$whereClause = ($statusFilter != 'all' ? " WHERE status=?" : " WHERE 1=1") . $staffCond;
$sql = "SELECT * FROM enquiries" . $whereClause . " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$statusFilter != 'all' ? $stmt->execute([$statusFilter]) : $stmt->execute();
$enquiries = $stmt->fetchAll();

$newCount       = $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status='new'" . $staffCond)->fetchColumn();
$contactedCount = $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status='contacted'" . $staffCond)->fetchColumn();
$closedCount    = $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status='closed'" . $staffCond)->fetchColumn();
?>
<?php
$pageTitle = "Manage Enquiries | RMIMT Admin";
$pageHeader = "Admission Enquiries";
$badgeText = "Students";
include 'header.php';
?>

        <!-- Status Filter Tabs -->
        <div class="g3 mb-2">
            <a href="enquiries.php?status=all" class="stat-card" style="text-decoration:none; <?php echo $statusFilter=='all'?'border:2px solid var(--primary-light);':''; ?>">
                <div class="stat-icon purple">💬</div>
                <div class="stat-info"><h3>All Enquiries</h3><div class="value"><?php echo $newCount+$contactedCount+$closedCount; ?></div></div>
            </a>
            <a href="enquiries.php?status=new" class="stat-card" style="text-decoration:none; <?php echo $statusFilter=='new'?'border:2px solid var(--warning);':''; ?>">
                <div class="stat-icon orange">🆕</div>
                <div class="stat-info"><h3>New / Unread</h3><div class="value" style="color:var(--warning);"><?php echo $newCount; ?></div></div>
            </a>
            <a href="enquiries.php?status=contacted" class="stat-card" style="text-decoration:none; <?php echo $statusFilter=='contacted'?'border:2px solid var(--success);':''; ?>">
                <div class="stat-icon green">📞</div>
                <div class="stat-info"><h3>Contacted</h3><div class="value" style="color:var(--success);"><?php echo $contactedCount; ?></div></div>
            </a>
        </div>

        <!-- Table -->
        <div class="panel">
            <div class="panel-header">
                <h3>Enquiry List</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo count($enquiries); ?> records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Enquirer</th>
                            <th>Course Interested</th>
                            <th>Message</th>
                            <th>Received On</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enquiries as $row): ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:0.6rem;">
                                    <div class="avatar"><?php echo strtoupper(substr($row['student_name'],0,1)); ?></div>
                                    <div>
                                        <div style="font-weight:700;"><?php echo htmlspecialchars($row['student_name']); ?></div>
                                        <div style="font-size:0.75rem; color:var(--text-muted);">📞 <?php echo htmlspecialchars($row['phone']); ?></div>
                                        <div style="font-size:0.75rem; color:var(--text-muted);">📧 <?php echo htmlspecialchars($row['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-info"><?php echo htmlspecialchars($row['course_interested']); ?></span></td>
                            <td>
                                <div style="max-width:220px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-size:0.82rem; color:var(--text-muted);" title="<?php echo htmlspecialchars($row['message']); ?>">
                                    <?php echo htmlspecialchars($row['message'] ?: '—'); ?>
                                </div>
                            </td>
                            <td style="font-size:0.82rem; color:var(--text-muted);"><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                            <td>
                                <span class="badge <?php echo $row['status']=='new' ? 'badge-warning' : ($row['status']=='contacted' ? 'badge-success' : 'badge-muted'); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'new'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="action" value="contacted">
                                    <button type="submit" class="btn btn-sm btn-success">📞 Contacted</button>
                                </form>
                                <?php elseif ($row['status'] == 'contacted'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="action" value="closed">
                                    <button type="submit" class="btn btn-sm btn-outline">✓ Close</button>
                                </form>
                                <?php else: ?>
                                <span style="font-size:0.75rem; color:var(--text-muted);">Closed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($enquiries)): ?>
                        <tr><td colspan="6"><div class="empty-state"><div class="icon">📭</div>No enquiries found.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
<?php include 'footer.php'; ?>
