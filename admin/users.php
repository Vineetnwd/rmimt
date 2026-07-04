<?php
require_once '../includes/config.php';
requireLogin();

// Restrict access to admin role only
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'admin') {
    header("Location: dashboard.php");
    exit;
}

$message = '';
$msgType = '';

// Add / Edit User Form Processing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $full_name = sanitize($_POST['full_name']);
    $role = sanitize($_POST['role']);
    $status = sanitize($_POST['status']);
    
    // Determine if editing
    $edit_id = isset($_POST['edit_id']) ? intval($_POST['edit_id']) : 0;

    if (empty($username) || empty($full_name) || empty($role) || empty($status)) {
        $message = "Please fill in all required fields.";
        $msgType = "danger";
    } else {
        if ($edit_id > 0) {
            // Check if username is taken by another user
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $edit_id]);
            if ($stmt->fetchColumn() > 0) {
                $message = "Username is already taken.";
                $msgType = "danger";
            } else {
                // Update user details
                if (!empty($_POST['password'])) {
                    $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, password_hash = ?, full_name = ?, role = ?, status = ?, updated_by = ? WHERE id = ?");
                    $stmt->execute([$username, $password_hash, $full_name, $role, $status, $_SESSION['admin_id'], $edit_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, full_name = ?, role = ?, status = ?, updated_by = ? WHERE id = ?");
                    $stmt->execute([$username, $full_name, $role, $status, $_SESSION['admin_id'], $edit_id]);
                }
                $message = "User '{$full_name}' updated successfully.";
                $msgType = "success";
            }
        } else {
            // Add New User
            $password = $_POST['password'];
            if (empty($password)) {
                $message = "Password is required for new users.";
                $msgType = "danger";
            } else {
                // Check if username is taken
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->fetchColumn() > 0) {
                    $message = "Username is already taken.";
                    $msgType = "danger";
                } else {
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, role, status, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$username, $password_hash, $full_name, $role, $status, $_SESSION['admin_id']]);
                    $message = "User '{$full_name}' created successfully.";
                    $msgType = "success";
                }
            }
        }
    }
}

// Delete User
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if ($delete_id === $_SESSION['admin_id']) {
        $message = "You cannot delete your own account.";
        $msgType = "danger";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);
        $message = "User deleted successfully.";
        $msgType = "success";
    }
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Edit Prefill
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $editUser = $stmt->fetch();
}

$pageTitle = "User Management | RMIMT Admin";
$pageHeader = "User Account Management";
$badgeText = "Admin Portal";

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
        .g2 {
            display: flex !important;
            flex-direction: column !important;
            gap: 1rem !important;
        }
    }
</style>';

include 'header.php';
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="g2 mb-2">
    <!-- Form Panel -->
    <div class="panel">
        <div class="panel-header">
            <h3><?php echo $editUser ? '✏️ Edit User Account' : '➕ Create New User'; ?></h3>
            <?php if ($editUser): ?>
                <a href="users.php" class="btn btn-outline btn-sm">Cancel</a>
            <?php endif; ?>
        </div>
        <div class="panel-body">
            <form action="users.php" method="POST">
                <?php if ($editUser): ?>
                    <input type="hidden" name="edit_id" value="<?php echo $editUser['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $editUser ? htmlspecialchars($editUser['full_name']) : ''; ?>" placeholder="Enter full name" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Username *</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $editUser ? htmlspecialchars($editUser['username']) : ''; ?>" placeholder="Enter unique username" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password <?php echo $editUser ? '(leave blank to keep current)' : '*'; ?></label>
                    <input type="password" name="password" class="form-control" placeholder="<?php echo $editUser ? 'Enter new password if changing' : 'Enter password'; ?>" <?php echo $editUser ? '' : 'required'; ?>>
                </div>

                <div class="g2">
                    <div class="form-group">
                        <label class="form-label">System Role *</label>
                        <select name="role" class="form-control" required>
                            <option value="staff" <?php echo ($editUser && $editUser['role'] == 'staff') ? 'selected' : ''; ?>>Staff / Operator</option>
                            <option value="admin" <?php echo ($editUser && $editUser['role'] == 'admin') ? 'selected' : ''; ?>>System Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Account Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="active" <?php echo ($editUser && $editUser['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($editUser && $editUser['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="padding: 0.8rem; font-weight: 700; margin-top: 1rem;">
                    <?php echo $editUser ? '💾 Save Changes' : '👤 Create User'; ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Users List Panel -->
    <div class="panel">
        <div class="panel-header">
            <h3>👥 Active Portal Accounts</h3>
            <span style="font-size:0.85rem; color:var(--text-muted);"><?php echo count($users); ?> accounts total</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User / Name</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($u['full_name']); ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">@<?php echo htmlspecialchars($u['username']); ?></div>
                        </td>
                        <td>
                            <span class="badge <?php echo $u['role'] == 'admin' ? 'badge-success' : 'badge-info'; ?>">
                                <?php echo ucfirst($u['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo $u['status'] == 'active' ? 'badge-success' : 'badge-danger'; ?>" style="<?php echo $u['status'] == 'inactive' ? 'background:#fee2e2; color:#ef4444;' : ''; ?>">
                                <?php echo ucfirst($u['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="users.php?edit=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                            <?php if ($u['id'] !== $_SESSION['admin_id']): ?>
                                <a href="users.php?delete=<?php echo $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user? This cannot be undone.');">🗑️ Delete</a>
                            <?php else: ?>
                                <span style="font-size:0.75rem; color:var(--text-muted); font-style:italic; padding-left:5px;">Self</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
