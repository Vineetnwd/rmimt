<?php
require_once '../includes/config.php';
requireLogin();

$message = ''; $msgType = '';

// Add / Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action == 'add' || $action == 'update') {
        $name       = sanitize($_POST['session_name']);
        $start      = sanitize($_POST['start_date']);
        $end        = sanitize($_POST['end_date']);
        $isCurrent  = isset($_POST['is_current']) ? 1 : 0;
        $status     = sanitize($_POST['status']);

        if ($isCurrent) {
            // Unset all others first
            $pdo->query("UPDATE academic_sessions SET is_current = 0");
        }

        if ($action == 'add') {
            $pdo->prepare("INSERT INTO academic_sessions (session_name, start_date, end_date, is_current, status, created_by) VALUES (?,?,?,?,?,?)")
                ->execute([$name, $start, $end, $isCurrent, $status, $_SESSION['admin_id']]);
            $message = "✅ Session '$name' added."; $msgType = 'success';
        } else {
            $id = intval($_POST['edit_id']);
            $pdo->prepare("UPDATE academic_sessions SET session_name=?, start_date=?, end_date=?, is_current=?, status=?, updated_by=? WHERE id=?")
                ->execute([$name, $start, $end, $isCurrent, $status, $_SESSION['admin_id'], $id]);
            $message = "✅ Session updated."; $msgType = 'success';
        }
    }
    if (($_POST['action'] ?? '') == 'delete') {
        $id = intval($_POST['id']);
        $pdo->prepare("DELETE FROM academic_sessions WHERE id=?")->execute([$id]);
        $message = "Session deleted."; $msgType = 'danger';
    }
}

$sessions = $pdo->query("SELECT s.*, (SELECT COUNT(*) FROM admissions a WHERE a.session_id = s.id) AS adm_count, (SELECT COUNT(*) FROM students st WHERE st.session_id = s.id) AS stu_count FROM academic_sessions s ORDER BY start_date DESC")->fetchAll();

$editRow = null;
if (isset($_GET['edit'])) {
    $e = $pdo->prepare("SELECT * FROM academic_sessions WHERE id=?"); $e->execute([intval($_GET['edit'])]); $editRow = $e->fetch();
}
?>
<?php
$pageTitle = "Academic Sessions | RMIMT Admin";
$pageHeader = "Academic Sessions";
$badgeText = "Settings";
include 'header.php';
?>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div style="background:#fffbeb;border:1px solid #fbbf24;border-radius:10px;padding:1rem 1.25rem;margin-bottom:1.5rem;font-size:0.875rem;color:#92400e;">
            <strong>💡 How Session-Locked Fees Work:</strong> When you set a fee structure for session "2026-2027", all students enrolled in that session will always pay those fees, even if you update fees for "2027-2028" next year. Each fee structure entry is linked to a specific session, so fees never fluctuate for existing students.
        </div>

        <div class="g2 mb-2">
            <!-- Add / Edit Form -->
            <div class="panel">
                <div class="panel-header">
                    <h3><?php echo $editRow ? '✏️ Edit Session' : '➕ Add New Session'; ?></h3>
                    <?php if ($editRow): ?><a href="sessions.php" class="btn btn-outline btn-sm">Cancel</a><?php endif; ?>
                </div>
                <div class="panel-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?php echo $editRow ? 'update' : 'add'; ?>">
                        <?php if ($editRow): ?><input type="hidden" name="edit_id" value="<?php echo $editRow['id']; ?>"><?php endif; ?>

                        <div class="form-group">
                            <label class="form-label">Session Name * (e.g. 2026-2027)</label>
                            <input type="text" name="session_name" class="form-control" required
                                pattern="\d{4}-\d{4}" placeholder="YYYY-YYYY"
                                value="<?php echo htmlspecialchars($editRow['session_name'] ?? ''); ?>">
                        </div>
                        <div class="g2">
                            <div class="form-group">
                                <label class="form-label">Start Date *</label>
                                <input type="date" name="start_date" class="form-control" required
                                    value="<?php echo $editRow['start_date'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">End Date *</label>
                                <input type="date" name="end_date" class="form-control" required
                                    value="<?php echo $editRow['end_date'] ?? ''; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active" <?php echo ($editRow['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($editRow['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group" style="display:flex;align-items:center;gap:0.75rem;">
                            <input type="checkbox" name="is_current" id="is_current" value="1"
                                <?php echo ($editRow['is_current'] ?? 0) ? 'checked' : ''; ?>>
                            <label for="is_current" style="margin:0;font-weight:600;cursor:pointer;">
                                ⭐ Mark as Current Session (for admission form & fee calculations)
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full" style="padding:0.75rem;">
                            <?php echo $editRow ? '💾 Update Session' : '➕ Add Session'; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Info Card -->
            <div class="panel">
                <div class="panel-header"><h3>📌 Why Sessions Matter</h3></div>
                <div class="panel-body">
                    <div style="display:flex;flex-direction:column;gap:1rem;">
                        <div style="padding:1rem;background:#f0fdf4;border-radius:8px;border-left:4px solid var(--success);">
                            <h4 style="color:var(--success);margin-bottom:0.3rem;font-size:0.9rem;">✅ Fee Locking</h4>
                            <p style="font-size:0.82rem;color:var(--text-muted);">Each fee structure is tied to a session. A 2026-27 student always pays 2026-27 fees.</p>
                        </div>
                        <div style="padding:1rem;background:#eff6ff;border-radius:8px;border-left:4px solid var(--info);">
                            <h4 style="color:var(--info);margin-bottom:0.3rem;font-size:0.9rem;">📋 Admissions</h4>
                            <p style="font-size:0.82rem;color:var(--text-muted);">The current session is auto-selected when a new admission is submitted online.</p>
                        </div>
                        <div style="padding:1rem;background:#faf5ff;border-radius:8px;border-left:4px solid #8b5cf6;">
                            <h4 style="color:#7c3aed;margin-bottom:0.3rem;font-size:0.9rem;">🔄 Year Change</h4>
                            <p style="font-size:0.82rem;color:var(--text-muted);">When a new academic year starts, add a new session, set it as current, and define new fee structures for that session.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sessions Table -->
        <div class="panel">
            <div class="panel-header">
                <h3>All Academic Sessions</h3>
                <span style="font-size:0.8rem;color:var(--text-muted);"><?php echo count($sessions); ?> sessions</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Duration</th>
                            <th>Admissions</th>
                            <th>Students</th>
                            <th>Status</th>
                            <th>Current</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sessions as $sess): ?>
                        <tr>
                            <td><strong style="font-size:1rem;"><?php echo htmlspecialchars($sess['session_name']); ?></strong></td>
                            <td style="font-size:0.82rem;color:var(--text-muted);">
                                <?php echo date('d M Y', strtotime($sess['start_date'])); ?> — <?php echo date('d M Y', strtotime($sess['end_date'])); ?>
                            </td>
                            <td><span class="badge badge-info"><?php echo $sess['adm_count']; ?> Applications</span></td>
                            <td><span class="badge badge-success"><?php echo $sess['stu_count']; ?> Students</span></td>
                            <td>
                                <span class="badge <?php echo $sess['status'] == 'active' ? 'badge-success' : 'badge-muted'; ?>">
                                    <?php echo ucfirst($sess['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($sess['is_current']): ?>
                                <span style="font-size:1.2rem;" title="Current Session">⭐</span>
                                <?php else: ?>
                                <span style="font-size:0.75rem;color:var(--text-muted);">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="sessions.php?edit=<?php echo $sess['id']; ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                                <?php if (!$sess['is_current'] && $sess['stu_count'] == 0 && $sess['adm_count'] == 0): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $sess['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this session?');">🗑</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($sessions)): ?>
                        <tr><td colspan="7"><div class="empty-state"><div class="icon">📅</div>No sessions yet. Add the current academic year above.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

<?php include 'footer.php'; ?>
