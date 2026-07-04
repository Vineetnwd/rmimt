<?php
require_once '../includes/config.php';
requireLogin();

$message = ''; $msgType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'update') {
        $id = intval($_POST['id']);
        $roll    = sanitize($_POST['roll_number']);
        $section = sanitize($_POST['section']);
        $year    = intval($_POST['year_of_study']);
        $status  = sanitize($_POST['status']);
        $pdo->prepare("UPDATE students SET roll_number=?, section=?, year_of_study=?, status=?, updated_by=? WHERE id=?")
            ->execute([$roll, $section, $year, $status, $_SESSION['admin_id'], $id]);
        $message = "✅ Student record updated."; $msgType = 'success';
    }
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        $pdo->prepare("DELETE FROM students WHERE id=?")->execute([$id]);
        $message = "Student record deleted."; $msgType = 'danger';
    }
}

// Filters
$statusFilter  = $_GET['status'] ?? 'all';
$courseFilter  = $_GET['course'] ?? 'all';
$sessionFilter = $_GET['session'] ?? 'all';
$search        = trim($_GET['search'] ?? '');

$sql = "SELECT st.*, s.session_name, a.application_number, a.dob, a.gender, a.blood_group, a.father_name, a.father_phone, a.city, a.state, a.category, a.marks_percentage
        FROM students st
        LEFT JOIN academic_sessions s ON st.session_id = s.id
        LEFT JOIN admissions a ON st.admission_id = a.id
        WHERE 1=1";
$params = [];
if ($statusFilter  != 'all') { $sql .= " AND st.status=?"; $params[] = $statusFilter; }
if ($courseFilter   != 'all') { $sql .= " AND st.course=?"; $params[] = $courseFilter; }
if ($sessionFilter  != 'all') { $sql .= " AND st.session_id=?"; $params[] = $sessionFilter; }
if ($search)                   { $sql .= " AND (st.student_name LIKE ? OR st.student_id LIKE ? OR st.phone LIKE ? OR st.roll_number LIKE ?)"; $s="%$search%"; $params[]=$s;$params[]=$s;$params[]=$s;$params[]=$s; }
$staffCond = "";
$staffWhere = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCond = " AND created_by = $adminId";
    $staffWhere = " WHERE created_by = $adminId";
    $sql .= " AND st.created_by = $adminId";
}
$sql .= " ORDER BY st.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$students = $stmt->fetchAll();

$sessions       = $pdo->query("SELECT * FROM academic_sessions ORDER BY start_date DESC")->fetchAll();
$totalStudents  = $pdo->query("SELECT COUNT(*) FROM students" . ($staffWhere ?: ''))->fetchColumn();
$activeStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE status='active'" . $staffCond)->fetchColumn();
$courses        = $pdo->query("SELECT DISTINCT course FROM students" . ($staffWhere ?: '') . " ORDER BY course")->fetchAll(PDO::FETCH_COLUMN);

// Edit prefill
$editRow = null;
if (isset($_GET['edit'])) {
    $e_sql = "SELECT * FROM students WHERE id=?";
    if ($_SESSION['admin_role'] == 'staff') {
        $e_sql .= " AND created_by = " . intval($_SESSION['admin_id']);
    }
    $e = $pdo->prepare($e_sql); $e->execute([intval($_GET['edit'])]); $editRow = $e->fetch();
}
?>
<?php
$pageTitle = "Students | RMIMT Admin";
$pageHeader = "Students Directory";
$badgeText = "Students";
$topbarAction = '<span style="font-size:0.85rem; color:var(--text-muted);">' . $totalStudents . ' enrolled</span>';
include 'header.php';
?>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($editRow): ?>
        <!-- Edit Form -->
        <div class="panel mb-2">
            <div class="panel-header">
                <h3>✏️ Edit Student – <?php echo htmlspecialchars($editRow['student_name']); ?></h3>
                <a href="students.php" class="btn btn-outline btn-sm">← Back</a>
            </div>
            <div class="panel-body">
                <form method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo $editRow['id']; ?>">
                    <div class="g4">
                        <div class="form-group">
                            <label class="form-label">Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" value="<?php echo htmlspecialchars($editRow['roll_number'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section</label>
                            <input type="text" name="section" class="form-control" value="<?php echo htmlspecialchars($editRow['section'] ?? ''); ?>" placeholder="e.g. A">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year of Study</label>
                            <select name="year_of_study" class="form-control">
                                <?php for ($y=1;$y<=4;$y++): ?>
                                <option value="<?php echo $y; ?>" <?php echo ($editRow['year_of_study'] ?? 1) == $y ? 'selected' : ''; ?>>Year <?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['active','inactive','graduated','dropped'] as $sv): ?>
                                <option value="<?php echo $sv; ?>" <?php echo $editRow['status'] == $sv ? 'selected' : ''; ?>><?php echo ucfirst($sv); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="g4 mb-2">
            <div class="stat-card">
                <div class="stat-icon blue">🎓</div>
                <div class="stat-info"><h3>Total Enrolled</h3><div class="value"><?php echo $totalStudents; ?></div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">✅</div>
                <div class="stat-info"><h3>Active Students</h3><div class="value" style="color:var(--success);"><?php echo $activeStudents; ?></div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">🏫</div>
                <div class="stat-info">
                    <h3>Courses Running</h3>
                    <div class="value" style="color:var(--warning);"><?php echo count($courses); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple">📅</div>
                <div class="stat-info">
                    <h3>Sessions</h3>
                    <div class="value" style="color:var(--info);"><?php echo count($sessions); ?></div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="panel mb-2">
            <div class="panel-body">
                <form method="GET" class="inline-form">
                    <div style="flex:2;min-width:200px;">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Name, Student ID, Roll No..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div style="min-width:170px;">
                        <label class="form-label">Course</label>
                        <select name="course" class="form-control">
                            <option value="all">All Courses</option>
                            <?php foreach ($courses as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo $courseFilter==$c?'selected':''; ?>><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="min-width:150px;">
                        <label class="form-label">Session</label>
                        <select name="session" class="form-control">
                            <option value="all">All Sessions</option>
                            <?php foreach ($sessions as $sess): ?>
                            <option value="<?php echo $sess['id']; ?>" <?php echo $sessionFilter==$sess['id']?'selected':''; ?>><?php echo $sess['session_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="min-width:130px;">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="all">All</option>
                            <?php foreach (['active','inactive','graduated','dropped'] as $sv): ?>
                            <option value="<?php echo $sv; ?>" <?php echo $statusFilter==$sv?'selected':''; ?>><?php echo ucfirst($sv); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                        <a href="students.php" class="btn btn-outline">✕ Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="panel">
            <div class="panel-header">
                <h3>Student Records</h3>
                <span style="font-size:0.8rem;color:var(--text-muted);"><?php echo count($students); ?> shown</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Session</th>
                            <th>Roll / Year</th>
                            <th>Parent</th>
                            <th>Marks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $st): ?>
                        <tr>
                            <td><code style="background:#f1f5f9;padding:0.2rem 0.4rem;border-radius:4px;font-size:0.72rem;font-weight:600;"><?php echo $st['student_id']; ?></code></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:0.5rem;">
                                    <div class="avatar" style="width:30px;height:30px;font-size:0.75rem; overflow:hidden;">
                                        <?php if (!empty($st['photo_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($st['photo_path']); ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($st['student_name'],0,1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;font-size:0.875rem;"><?php echo htmlspecialchars($st['student_name']); ?></div>
                                        <div style="font-size:0.72rem;color:var(--text-muted);">📞 <?php echo $st['phone']; ?></div>
                                        <div style="font-size:0.72rem;color:var(--text-muted);">📧 <?php echo $st['email']; ?></div>
                                        <div style="font-size:0.72rem;color:var(--text-muted);">
                                            <?php echo $st['blood_group'] ? '🩸 '.$st['blood_group'].' &nbsp;' : ''; ?>
                                            <?php echo $st['category'] ? '| '.strtoupper($st['category']) : ''; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-info" style="font-size:0.7rem;"><?php echo htmlspecialchars($st['course']); ?></span></td>
                            <td style="font-size:0.8rem;"><?php echo $st['session_name'] ?? '—'; ?></td>
                            <td>
                                <div style="font-size:0.82rem;font-weight:600;"><?php echo $st['roll_number'] ? '#'.$st['roll_number'] : '—'; ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);">Yr <?php echo $st['year_of_study']; ?><?php echo $st['section'] ? ' / Sec.'.$st['section'] : ''; ?></div>
                            </td>
                            <td>
                                <div style="font-size:0.82rem;font-weight:600;"><?php echo htmlspecialchars($st['father_name'] ?? '—'); ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?php echo $st['father_phone'] ?? ''; ?></div>
                            </td>
                            <td>
                                <?php if ($st['marks_percentage']): ?>
                                <div style="font-weight:700;color:var(--success);"><?php echo $st['marks_percentage']; ?>%</div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?php echo $st['previous_qualification'] ?? ''; ?></div>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo match($st['status']) { 'active'=>'badge-success', 'graduated'=>'badge-info', 'dropped'=>'badge-danger', default=>'badge-muted' }; ?>">
                                    <?php echo ucfirst($st['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:0.4rem;">
                                <a href="students.php?edit=<?php echo $st['id']; ?>" class="btn btn-sm btn-outline">✏️</a>
                                <a href="fees.php" class="btn btn-sm btn-outline" title="Collect Fee">💰</a>
                                <a href="ledger.php?admission_id=<?php echo $st['admission_id']; ?>" class="btn btn-sm btn-outline" title="View Ledger">🧾</a>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $st['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Remove this student record?');">🗑</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($students)): ?>
                        <tr><td colspan="9"><div class="empty-state"><div class="icon">🎓</div>No student records found. Confirm admissions to auto-populate.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
<?php include 'footer.php'; ?>
