<?php
require_once '../includes/config.php';
requireLogin();

$message = ''; $msgType = '';

// ──────────────────────────────────────────────
// ACTIONS
// ──────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    // ── CONFIRM: auto-create student record ──
    if ($action == 'confirm') {
        $id = intval($_POST['id']);
        $adm = $pdo->prepare("SELECT * FROM admissions WHERE id = ?");
        $adm->execute([$id]);
        $adm = $adm->fetch();

        if ($adm && $adm['status'] == 'pending') {
            $pdo->prepare("UPDATE admissions SET status='confirmed', updated_by=? WHERE id=?")->execute([$_SESSION['admin_id'], $id]);

            // Check not already in students
            $exists = $pdo->prepare("SELECT id FROM students WHERE admission_id = ?");
            $exists->execute([$id]);
            if (!$exists->fetch()) {
                // Generate student ID  e.g. RMIMT-2026-BCA-0001
                $courseCode = strtoupper(preg_replace('/[^A-Z]/i', '', substr($adm['course'], 0, 3)));
                $count      = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn() + 1;
                $studentId  = 'RMIMT-' . date('Y') . '-' . $courseCode . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

                $ins = $pdo->prepare("INSERT INTO students
                    (admission_id, student_id, session_id, student_name, dob, gender, blood_group, category,
                     phone, email, address, city, state,
                     father_name, father_phone, mother_name,
                     course, previous_qualification, marks_percentage, photo_path, created_by)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $ins->execute([
                    $adm['id'], $studentId, $adm['session_id'], $adm['student_name'],
                    $adm['dob'], $adm['gender'], $adm['blood_group'], $adm['category'],
                    $adm['phone'], $adm['email'], $adm['address'], $adm['city'], $adm['state'],
                    $adm['father_name'], $adm['father_phone'], $adm['mother_name'],
                    $adm['course'], $adm['previous_qualification'], $adm['marks_percentage'],
                    $adm['photo_path'],
                    $_SESSION['admin_id']
                ]);
            }
            $message = "✅ Admission confirmed! Student record created."; $msgType = 'success';
        }
        header("Location: admissions.php?msg=" . urlencode($message)); exit;
    }

    // ── REJECT ──
    if ($action == 'reject') {
        $id = intval($_POST['id']);
        $pdo->prepare("UPDATE admissions SET status='rejected', updated_by=? WHERE id=?")->execute([$_SESSION['admin_id'], $id]);
        header("Location: admissions.php"); exit;
    }

    // ── DELETE ──
    if ($action == 'delete') {
        $id = intval($_POST['id']);
        $pdo->prepare("DELETE FROM admissions WHERE id = ?")->execute([$id]);
        $message = "Record deleted."; $msgType = 'danger';
    }

    // ── ADD / EDIT ──
    if (in_array($action, ['add', 'update'])) {
        $fields = [
            'session_id'           => intval($_POST['session_id'] ?? 0),
            'student_name'         => sanitize($_POST['student_name']),
            'dob'                  => sanitize($_POST['dob']),
            'gender'               => sanitize($_POST['gender']),
            'blood_group'          => sanitize($_POST['blood_group']),
            'religion'             => sanitize($_POST['religion']),
            'category'             => sanitize($_POST['category']),
            'nationality'          => sanitize($_POST['nationality'] ?: 'Indian'),
            'phone'                => sanitize($_POST['phone']),
            'alt_phone'            => sanitize($_POST['alt_phone']),
            'email'                => sanitize($_POST['email']),
            'address'              => sanitize($_POST['address']),
            'city'                 => sanitize($_POST['city']),
            'state'                => sanitize($_POST['state']),
            'pincode'              => sanitize($_POST['pincode']),
            'father_name'          => sanitize($_POST['father_name']),
            'father_occupation'    => sanitize($_POST['father_occupation']),
            'father_phone'         => sanitize($_POST['father_phone']),
            'mother_name'          => sanitize($_POST['mother_name']),
            'mother_occupation'    => sanitize($_POST['mother_occupation']),
            'mother_phone'         => sanitize($_POST['mother_phone']),
            'guardian_name'        => sanitize($_POST['guardian_name']),
            'guardian_relation'    => sanitize($_POST['guardian_relation']),
            'annual_income'        => floatval($_POST['annual_income'] ?: 0),
            'course'               => sanitize($_POST['course']),
            'previous_qualification'=> sanitize($_POST['previous_qualification']),
            'board_university'     => sanitize($_POST['board_university']),
            'passing_year'         => intval($_POST['passing_year'] ?: 0) ?: null,
            'marks_percentage'     => floatval($_POST['marks_percentage'] ?: 0),
            'subjects'             => sanitize($_POST['subjects']),
            'admin_remarks'        => sanitize($_POST['admin_remarks']),
        ];

        // Handle photo upload
        $photo_path = null;
        $appNum = 'RMIMT' . date('Y') . strtoupper(substr(md5(uniqid()), 0, 6));

        if ($action == 'update') {
            $editId = intval($_POST['edit_id']);
            $oldRecord = $pdo->prepare("SELECT photo_path, application_number FROM admissions WHERE id = ?");
            $oldRecord->execute([$editId]);
            $old = $oldRecord->fetch();
            if ($old) {
                $photo_path = $old['photo_path'];
                $appNum = $old['application_number'];
            }
        }

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            $allowed = ['jpg','jpeg','png'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed) && $_FILES['photo']['size'] <= 2097152) {
                $photoName  = 'photo_' . $appNum . '.' . $ext;
                $uploadPath = '../assets/uploads/photos/' . $photoName;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
                    $photo_path = 'assets/uploads/photos/' . $photoName;
                }
            }
        }
        $fields['photo_path'] = $photo_path;

        if ($action == 'add') {
            $fields['application_number'] = $appNum;
            $fields['created_by'] = $_SESSION['admin_id'];
            $cols   = implode(', ', array_keys($fields));
            $params = ':' . implode(', :', array_keys($fields));
            $pdo->prepare("INSERT INTO admissions ($cols) VALUES ($params)")->execute($fields);
            $message = "✅ Admission application added."; $msgType = 'success';
        } else {
            $editId = intval($_POST['edit_id']);
            $fields['updated_by'] = $_SESSION['admin_id'];
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($fields)));
            $pdo->prepare("UPDATE admissions SET $set WHERE id = :id")->execute(array_merge($fields, [':id' => $editId]));
            // Also sync student record if confirmed
            $pdo->prepare("UPDATE students SET student_name=:n, phone=:p, email=:e, course=:c WHERE admission_id=:id")->execute([
                ':n' => $fields['student_name'], ':p' => $fields['phone'], ':e' => $fields['email'],
                ':c' => $fields['course'], ':id' => $editId
            ]);
            $message = "✅ Record updated."; $msgType = 'success';
        }
    }
}

if (isset($_GET['msg'])) { $message = htmlspecialchars($_GET['msg']); $msgType = 'success'; }

// ──────────────────────────────────────────────
// FETCH DATA
// ──────────────────────────────────────────────
$statusFilter = $_GET['status'] ?? 'all';
$courseFilter = $_GET['course'] ?? 'all';
$sessionFilter= $_GET['session'] ?? 'all';
$search       = trim($_GET['search'] ?? '');

$sql = "SELECT a.*, s.session_name FROM admissions a LEFT JOIN academic_sessions s ON a.session_id = s.id WHERE 1=1";
$params = [];
if ($statusFilter != 'all') { $sql .= " AND a.status=?"; $params[] = $statusFilter; }
if ($courseFilter  != 'all') { $sql .= " AND a.course=?"; $params[] = $courseFilter; }
if ($sessionFilter != 'all') { $sql .= " AND a.session_id=?"; $params[] = $sessionFilter; }
if ($search)                 { $sql .= " AND (a.student_name LIKE ? OR a.application_number LIKE ? OR a.phone LIKE ?)"; $s="%$search%"; $params[]=$s; $params[]=$s; $params[]=$s; }
$staffCond = "";
$staffWhere = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCond = " AND created_by = $adminId";
    $staffWhere = " WHERE created_by = $adminId";
    $sql .= " AND a.created_by = $adminId";
}
$sql .= " ORDER BY a.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$admissions = $stmt->fetchAll();

$totalCount     = $pdo->query("SELECT COUNT(*) FROM admissions" . ($staffWhere ?: ''))->fetchColumn();
$pendingCount   = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status='pending'" . $staffCond)->fetchColumn();
$confirmedCount = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status='confirmed'" . $staffCond)->fetchColumn();
$rejectedCount  = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status='rejected'" . $staffCond)->fetchColumn();
$sessions       = $pdo->query("SELECT * FROM academic_sessions ORDER BY start_date DESC")->fetchAll();
$courses        = ['BBA (AKU Patna)', 'BCA (AKU Patna)', 'Polytechnic Diploma - Civil Engineering', 'Polytechnic Diploma - Computer Science', 'Polytechnic Diploma - Mechanical Engineering', 'Polytechnic Diploma - Electrical Engineering', 'Polytechnic Diploma - AI & ML'];

// Prefill for edit
$editRow = null;
if (isset($_GET['edit'])) {
    $e_sql = "SELECT * FROM admissions WHERE id=?";
    if ($_SESSION['admin_role'] == 'staff') {
        $e_sql .= " AND created_by = " . intval($_SESSION['admin_id']);
    }
    $e = $pdo->prepare($e_sql); $e->execute([intval($_GET['edit'])]); $editRow = $e->fetch();
}
$showForm = isset($_GET['add']) || $editRow;
?>
<?php
$pageTitle = "Manage Admissions | RMIMT Admin";
$pageHeader = $editRow ? 'Edit Admission' : ($showForm ? 'Add New Admission' : 'Manage Admissions');
$badgeText = "Students";
$topbarAction = $showForm ? '<a href="admissions.php" class="btn btn-outline">← <span class="hide-mobile">Back to List</span></a>' : '<a href="admissions.php?add=1" class="btn btn-primary">➕ <span class="hide-mobile">Add New</span></a>';
$extraHead = '<style>
    .form-section { font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--primary); border-left:3px solid var(--secondary); padding-left:0.6rem; margin:1.5rem 0 0.75rem; }
    .fg3 { display:grid; grid-template-columns:repeat(3,1fr); gap:0.75rem; }
    .fg2 { display:grid; grid-template-columns:repeat(2,1fr); gap:0.75rem; }
    .fg4 { display:grid; grid-template-columns:repeat(4,1fr); gap:0.75rem; }
</style>';
include 'header.php';
?>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($showForm): ?>
        <!-- ══════════════════════════════════════════ ADD/EDIT FORM ══ -->
        <div class="panel">
            <div class="panel-header">
                <h3><?php echo $editRow ? '✏️ Edit Admission – ' . htmlspecialchars($editRow['student_name']) : '➕ New Admission Application'; ?></h3>
            </div>
            <div class="panel-body">
            <form method="POST" action="admissions.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $editRow ? 'update' : 'add'; ?>">
                <?php if ($editRow): ?><input type="hidden" name="edit_id" value="<?php echo $editRow['id']; ?>"><?php endif; ?>

                <div class="form-section">Session</div>
                <div class="fg2">
                    <div class="form-group">
                        <label class="form-label">Academic Session *</label>
                        <select name="session_id" class="form-control" required>
                            <option value="">— Select Session —</option>
                            <?php foreach ($sessions as $sess): ?>
                            <option value="<?php echo $sess['id']; ?>" <?php echo ($editRow && $editRow['session_id'] == $sess['id']) ? 'selected' : ($sess['is_current'] ? 'selected' : ''); ?>>
                                <?php echo $sess['session_name']; ?> <?php echo $sess['is_current'] ? '(Current)' : ''; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-section">Personal Information</div>
                <div class="fg2">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="student_name" class="form-control" required value="<?php echo htmlspecialchars($editRow['student_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date of Birth *</label>
                        <input type="date" name="dob" class="form-control" required value="<?php echo $editRow['dob'] ?? ''; ?>">
                    </div>
                </div>
                <div class="fg4">
                    <div class="form-group">
                        <label class="form-label">Gender *</label>
                        <select name="gender" class="form-control" required>
                            <option value="">Select</option>
                            <?php foreach (['male','female','other'] as $g): ?>
                            <option value="<?php echo $g; ?>" <?php echo ($editRow['gender'] ?? '') == $g ? 'selected' : ''; ?>><?php echo ucfirst($g); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-control">
                            <option value="">Unknown</option>
                            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                            <option <?php echo ($editRow['blood_group'] ?? '') == $bg ? 'selected' : ''; ?>><?php echo $bg; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-control" required>
                            <?php foreach (['general'=>'General','obc'=>'OBC','sc'=>'SC','st'=>'ST','ews'=>'EWS'] as $k=>$v): ?>
                            <option value="<?php echo $k; ?>" <?php echo ($editRow['category'] ?? 'general') == $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nationality</label>
                        <input type="text" name="nationality" class="form-control" value="<?php echo htmlspecialchars($editRow['nationality'] ?? 'Indian'); ?>">
                    </div>
                </div>
                <div class="fg2">
                    <div class="form-group">
                        <label class="form-label">Religion</label>
                        <input type="text" name="religion" class="form-control" value="<?php echo htmlspecialchars($editRow['religion'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-section">Contact</div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">Mobile *</label>
                        <input type="tel" name="phone" class="form-control" required value="<?php echo htmlspecialchars($editRow['phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alternate Mobile</label>
                        <input type="tel" name="alt_phone" class="form-control" value="<?php echo htmlspecialchars($editRow['alt_phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($editRow['email'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Address *</label>
                    <textarea name="address" class="form-control" rows="2" required><?php echo htmlspecialchars($editRow['address'] ?? ''); ?></textarea>
                </div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">City *</label>
                        <input type="text" name="city" class="form-control" required value="<?php echo htmlspecialchars($editRow['city'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">State *</label>
                        <input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($editRow['state'] ?? 'Bihar'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">PIN Code</label>
                        <input type="text" name="pincode" class="form-control" maxlength="6" value="<?php echo htmlspecialchars($editRow['pincode'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-section">Parent / Guardian</div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">Father's Name *</label>
                        <input type="text" name="father_name" class="form-control" required value="<?php echo htmlspecialchars($editRow['father_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Occupation</label>
                        <input type="text" name="father_occupation" class="form-control" value="<?php echo htmlspecialchars($editRow['father_occupation'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Phone</label>
                        <input type="tel" name="father_phone" class="form-control" value="<?php echo htmlspecialchars($editRow['father_phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">Mother's Name</label>
                        <input type="text" name="mother_name" class="form-control" value="<?php echo htmlspecialchars($editRow['mother_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Occupation</label>
                        <input type="text" name="mother_occupation" class="form-control" value="<?php echo htmlspecialchars($editRow['mother_occupation'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Phone</label>
                        <input type="tel" name="mother_phone" class="form-control" value="<?php echo htmlspecialchars($editRow['mother_phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">Guardian (if diff.)</label>
                        <input type="text" name="guardian_name" class="form-control" value="<?php echo htmlspecialchars($editRow['guardian_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Relation</label>
                        <input type="text" name="guardian_relation" class="form-control" value="<?php echo htmlspecialchars($editRow['guardian_relation'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Annual Income (₹)</label>
                        <input type="number" name="annual_income" class="form-control" value="<?php echo $editRow['annual_income'] ?? ''; ?>">
                    </div>
                </div>

                <div class="form-section">Academic Details</div>
                <div class="fg2">
                    <div class="form-group">
                        <label class="form-label">Course *</label>
                        <select name="course" class="form-control" required>
                            <option value="">— Select Course —</option>
                            <?php foreach ($courses as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo ($editRow['course'] ?? '') == $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Previous Qualification *</label>
                        <select name="previous_qualification" class="form-control" required>
                            <?php foreach (['10th (Matric)','12th (Intermediate)','Diploma','Graduation'] as $pq): ?>
                            <option <?php echo ($editRow['previous_qualification'] ?? '') == $pq ? 'selected' : ''; ?>><?php echo $pq; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="fg3">
                    <div class="form-group">
                        <label class="form-label">Board / University</label>
                        <input type="text" name="board_university" class="form-control" value="<?php echo htmlspecialchars($editRow['board_university'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year of Passing</label>
                        <input type="number" name="passing_year" class="form-control" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo $editRow['passing_year'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Marks % *</label>
                        <input type="number" step="0.01" min="0" max="100" name="marks_percentage" class="form-control" required value="<?php echo $editRow['marks_percentage'] ?? ''; ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subjects</label>
                    <input type="text" name="subjects" class="form-control" value="<?php echo htmlspecialchars($editRow['subjects'] ?? ''); ?>">
                </div>

                <div class="form-section">📷 Passport Photo</div>
                <div style="display:flex; gap:2rem; align-items:flex-start;">
                    <div style="flex:1;">
                        <div class="form-group">
                            <label class="form-label">Upload Photo (JPG/PNG, max 2MB)</label>
                            <input type="file" name="photo" accept="image/jpeg,image/png" class="form-control" style="padding:0.5rem;" onchange="adminPreviewPhoto(this)">
                            <small style="color:var(--text-muted);font-size:0.78rem;">Passport size, white background preferred</small>
                        </div>
                    </div>
                    <div style="text-align:center;">
                        <div id="adminPhotoPreview" style="width:110px;height:140px;border:2px solid var(--border);border-radius:8px;overflow:hidden;background:#f8fafc;display:flex;align-items:center;justify-content:center;">
                            <?php if (!empty($editRow['photo_path'])): ?>
                            <img src="../<?php echo htmlspecialchars($editRow['photo_path']); ?>" style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                            <span style="font-size:2rem;color:#94a3b8;">👤</span>
                            <?php endif; ?>
                        </div>
                        <small style="color:var(--text-muted);font-size:0.72rem;display:block;margin-top:0.3rem;">Current Photo</small>
                    </div>
                </div>

                <div class="form-section">Admin Remarks</div>
                <div class="form-group">
                    <textarea name="admin_remarks" class="form-control" rows="2" placeholder="Internal notes..."><?php echo htmlspecialchars($editRow['admin_remarks'] ?? ''); ?></textarea>
                </div>

                <div style="display:flex; gap:1rem; padding-top:1rem; border-top:1px solid var(--border); margin-top:1rem;">
                    <button type="submit" class="btn btn-primary" style="padding:0.7rem 2rem;"><?php echo $editRow ? '💾 Update Record' : '➕ Add Application'; ?></button>
                    <a href="admissions.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
            </div>
        </div>

        <?php else: ?>
        <!-- ══════════════════════════════════════════ LIST VIEW ══ -->
        <div class="g4 mb-2">
            <?php foreach ([['all','All','📋','','var(--primary-light)'],['pending','Pending','⏳','warning','var(--warning)'],['confirmed','Confirmed','✅','success','var(--success)'],['rejected','Rejected','❌','danger','var(--danger)']] as [$s,$l,$ic,$cls,$col]): ?>
            <a href="admissions.php?status=<?php echo $s; ?>" class="stat-card" style="text-decoration:none; <?php echo $statusFilter==$s?'border:2px solid '.$col.';':''; ?>">
                <div class="stat-icon <?php echo $cls ?: 'blue'; ?>"><?php echo $ic; ?></div>
                <div class="stat-info">
                    <h3><?php echo $l; ?></h3>
                    <div class="value" style="color:<?php echo $col; ?>;"><?php 
                        $q_where = ($s!='all' ? " WHERE status='$s'" : "");
                        if ($_SESSION['admin_role'] == 'staff') {
                            $q_where .= ($q_where ? " AND " : " WHERE ") . "created_by = " . intval($_SESSION['admin_id']);
                        }
                        echo $pdo->query("SELECT COUNT(*) FROM admissions" . $q_where)->fetchColumn(); 
                    ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Filters -->
        <div class="panel mb-2">
            <div class="panel-body" style="padding:1rem 1.5rem;">
                <form method="GET" class="inline-form">
                    <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
                    <div style="flex:2; min-width:200px;">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Name, App no., Phone..." value="<?php echo htmlspecialchars($search); ?>">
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
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">🔍 Search</button>
                        <a href="admissions.php" class="btn btn-outline">✕ Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h3>Student Applications</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo count($admissions); ?> records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>App. No.</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Session</th>
                            <th>Parent</th>
                            <th>Qualification</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admissions as $row): ?>
                        <tr>
                            <td><code style="background:#f1f5f9;padding:0.2rem 0.4rem;border-radius:4px;font-size:0.75rem;"><?php echo $row['application_number']; ?></code></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:0.5rem;">
                                    <div class="avatar" style="width:30px;height:30px;font-size:0.75rem; overflow:hidden;">
                                        <?php if (!empty($row['photo_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($row['photo_path']); ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($row['student_name'],0,1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;font-size:0.875rem;"><?php echo htmlspecialchars($row['student_name']); ?></div>
                                        <div style="font-size:0.72rem;color:var(--text-muted);">📞 <?php echo $row['phone']; ?></div>
                                        <div style="font-size:0.72rem;color:var(--text-muted);">📧 <?php echo $row['email']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-info" style="font-size:0.7rem;"><?php echo htmlspecialchars($row['course']); ?></span></td>
                            <td style="font-size:0.8rem;"><?php echo htmlspecialchars($row['session_name'] ?? '—'); ?></td>
                            <td>
                                <div style="font-size:0.82rem;font-weight:600;"><?php echo htmlspecialchars($row['father_name'] ?? '—'); ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?php echo $row['father_phone'] ?? ''; ?></div>
                            </td>
                            <td>
                                <div style="font-size:0.8rem;"><?php echo htmlspecialchars($row['previous_qualification'] ?? '—'); ?></div>
                                <div style="font-size:0.72rem;color:var(--text-muted);"><?php echo $row['marks_percentage'] ? $row['marks_percentage'].'%' : ''; ?></div>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-muted);"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td>
                                <span class="badge <?php echo $row['status']=='confirmed'?'badge-success':($row['status']=='pending'?'badge-warning':'badge-danger'); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                                <a href="admissions.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline" title="Edit">✏️</a>
                                <a href="../print_application.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-sm btn-outline" title="Print Application">🖨</a>
                                <?php if ($row['status'] == 'pending'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="confirm">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirm and create student record?');" title="Confirm">✅</button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this application?');" title="Reject">✗</button>
                                </form>
                                <?php elseif ($row['status'] == 'confirmed'): ?>
                                <a href="fees.php" class="btn btn-sm btn-outline" title="Collect Fee">💰</a>
                                <?php endif; ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Permanently delete this record? This cannot be undone.');" title="Delete">🗑</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($admissions)): ?>
                        <tr><td colspan="9"><div class="empty-state"><div class="icon">📭</div>No admissions found.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
<?php
$extraFooter = '<script>
function adminPreviewPhoto(input) {
    const preview = document.getElementById(\'adminPhotoPreview\');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 2097152) {
            alert(\'Photo size must be under 2MB.\');
            input.value = \'\';
            preview.innerHTML = \'<span style="font-size:2rem;color:#94a3b8;">👤</span>\';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = \'<img src="\' + e.target.result + \'" style="width:100%;height:100%;object-fit:cover;">\';
        };
        reader.readAsDataURL(file);
    }
}
</script>';
include 'footer.php';
?>
