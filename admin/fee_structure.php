<?php
require_once '../includes/config.php';
requireLogin();

$message = ''; $msgType = '';
$sessions = $pdo->query("SELECT * FROM academic_sessions ORDER BY start_date DESC")->fetchAll();
$currentSession = $pdo->query("SELECT * FROM academic_sessions WHERE is_current = 1 LIMIT 1")->fetch();

// Add or update fee structure
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course      = sanitize($_POST['course']);
    $fee_type    = sanitize($_POST['fee_type']);
    $amount      = floatval($_POST['amount']);
    $description = sanitize($_POST['description'] ?? '');
    $session_id  = intval($_POST['session_id']);

    if (isset($_POST['edit_id']) && $_POST['edit_id']) {
        $stmt = $pdo->prepare("UPDATE fee_structures SET course=?, fee_type=?, amount=?, description=?, session_id=?, updated_by=? WHERE id=?");
        $stmt->execute([$course, $fee_type, $amount, $description, $session_id, $_SESSION['admin_id'], intval($_POST['edit_id'])]);
        $message = "Fee structure updated successfully!"; $msgType = 'success';
    } else {
        $stmt = $pdo->prepare("INSERT INTO fee_structures (course, fee_type, amount, description, session_id, created_by) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$course, $fee_type, $amount, $description, $session_id, $_SESSION['admin_id']]);
        $message = "Fee structure added successfully!"; $msgType = 'success';
    }
}

// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM fee_structures WHERE id = ?")->execute([intval($_GET['delete'])]);
    $message = "Record deleted."; $msgType = 'danger';
}

// Get all structures
$feeStructures = $pdo->query("SELECT f.*, s.session_name FROM fee_structures f LEFT JOIN academic_sessions s ON f.session_id = s.id ORDER BY s.start_date DESC, f.course, f.fee_type")->fetchAll();

// Edit prefill
$editRow = null;
if (isset($_GET['edit'])) {
    $editRow = $pdo->prepare("SELECT * FROM fee_structures WHERE id = ?");
    $editRow->execute([intval($_GET['edit'])]);
    $editRow = $editRow->fetch();
}

$courses = ['BBA (AKU Patna)', 'BCA (AKU Patna)', 'Polytechnic Diploma - Civil Engineering', 'Polytechnic Diploma - Computer Science', 'Polytechnic Diploma - Mechanical Engineering', 'Polytechnic Diploma - Electrical Engineering', 'Polytechnic Diploma - AI & ML'];
$feeTypes = ['tuition' => 'Tuition Fee', 'hostel' => 'Hostel Fee', 'exam' => 'Exam Fee', 'transport' => 'Transport Fee', 'library' => 'Library Fee', 'other' => 'Other Fee'];
?>
<?php
$pageTitle = "Fee Structure | RMIMT Admin";
$pageHeader = "Fee Structure Management";
$badgeText = "Finance";
include 'header.php';
?>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="g2 mb-2">
            <!-- Add/Edit Form -->
            <div class="panel">
                <div class="panel-header">
                    <h3><?php echo $editRow ? '✏️ Edit Fee Entry' : '➕ Add Fee Structure'; ?></h3>
                    <?php if ($editRow): ?><a href="fee_structure.php" class="btn btn-outline btn-sm">Cancel</a><?php endif; ?>
                </div>
                <div class="panel-body">
                    <form action="fee_structure.php" method="POST">
                        <?php if ($editRow): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $editRow['id']; ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label class="form-label">Academic Session *</label>
                            <select name="session_id" class="form-control" required>
                                <option value="">— Select Session —</option>
                                <?php foreach ($sessions as $sess): ?>
                                <option value="<?php echo $sess['id']; ?>" <?php echo ($editRow && $editRow['session_id'] == $sess['id']) ? 'selected' : ($sess['is_current'] && !$editRow ? 'selected' : ''); ?>>
                                    <?php echo $sess['session_name']; ?> <?php echo $sess['is_current'] ? '⭐' : ''; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Course *</label>
                            <select name="course" class="form-control" required>
                                <option value="">— Select Course —</option>
                                <?php foreach ($courses as $c): ?>
                                <option value="<?php echo $c; ?>" <?php echo ($editRow && $editRow['course'] == $c) ? 'selected' : ''; ?>>
                                    <?php echo $c; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fee Type *</label>
                            <select name="fee_type" class="form-control" required>
                                <option value="">— Select Type —</option>
                                <?php foreach ($feeTypes as $k => $v): ?>
                                <option value="<?php echo $k; ?>" <?php echo ($editRow && $editRow['fee_type'] == $k) ? 'selected' : ''; ?>>
                                    <?php echo $v; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount (₹) *</label>
                            <input type="number" step="0.01" min="0" name="amount" class="form-control"
                                value="<?php echo $editRow ? $editRow['amount'] : ''; ?>" required placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description / Note (optional)</label>
                            <input type="text" name="description" class="form-control"
                                value="<?php echo $editRow ? htmlspecialchars($editRow['description']) : ''; ?>"
                                placeholder="e.g. Semester 1 tuition fee">
                        </div>
                        <button type="submit" class="btn btn-primary btn-full" style="padding: 0.75rem;">
                            <?php echo $editRow ? '✅ Update Entry' : '➕ Add to Fee Structure'; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary by course -->
            <div class="panel">
                <div class="panel-header"><h3>📊 Course Fee Summary</h3></div>
                <div class="panel-body">
                    <?php
                    $summary = [];
                    foreach ($feeStructures as $fs) {
                        $key = $fs['course'];
                        if (!isset($summary[$key])) $summary[$key] = 0;
                        $summary[$key] += $fs['amount'];
                    }
                    if (empty($summary)):
                    ?>
                    <div class="empty-state"><div class="icon">📋</div>No fee structure added yet.</div>
                    <?php else: ?>
                    <?php foreach ($summary as $course => $total): ?>
                    <div style="padding: 1rem; background: #f8fafc; border-radius: var(--radius-sm); margin-bottom: 0.75rem; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-weight:600; font-size:0.9rem;"><?php echo htmlspecialchars($course); ?></div>
                            <div style="font-size:0.75rem; color:var(--text-muted);">Total fee components</div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-size:1.25rem; font-weight:800; color:var(--success);">₹<?php echo number_format($total); ?></div>
                            <div style="font-size:0.72rem; color:var(--text-muted);">per year</div>
                        </div>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- Full Table -->
        <div class="panel">
            <div class="panel-header">
                <h3>All Fee Entries</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo count($feeStructures); ?> records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Course</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feeStructures as $fs): ?>
                        <tr>
                            <td><span class="badge badge-info"><?php echo htmlspecialchars($fs['session_name'] ?? '—'); ?></span></td>
                            <td><strong><?php echo htmlspecialchars($fs['course']); ?></strong></td>
                            <td><?php echo ucfirst($fs['fee_type']); ?></td>
                            <td><strong style="color:var(--success);">₹<?php echo number_format($fs['amount'], 2); ?></strong></td>
                            <td style="color:var(--text-muted);"><?php echo htmlspecialchars($fs['description'] ?? '—'); ?></td>
                            <td>
                                <a href="fee_structure.php?edit=<?php echo $fs['id']; ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                                <a href="fee_structure.php?delete=<?php echo $fs['id']; ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this fee entry?');">🗑 Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($feeStructures)): ?>
                        <tr><td colspan="6"><div class="empty-state"><div class="icon">📋</div>No fee structure entries yet.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

<?php include 'footer.php'; ?>
