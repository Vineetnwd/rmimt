<?php
require_once '../includes/config.php';
requireLogin();

$message = '';
$msgType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = "All fields are required.";
        $msgType = "danger";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password and confirmation password do not match.";
        $msgType = "danger";
    } elseif (strlen($new_password) < 6) {
        $message = "New password must be at least 6 characters long.";
        $msgType = "danger";
    } else {
        // Fetch user from db
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password_hash'])) {
            // Update
            $new_hash = password_hash($new_password, PASSWORD_BCRYPT);
            $update = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $update->execute([$new_hash, $_SESSION['admin_id']]);
            $message = "Password updated successfully!";
            $msgType = "success";
        } else {
            $message = "Incorrect current password.";
            $msgType = "danger";
        }
    }
}

$pageTitle = "Change Password | RMIMT Admin";
$pageHeader = "Account Settings";
$badgeText = "Security";
include 'header.php';
?>

<div style="max-width: 600px; margin: 2rem auto;">
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="panel">
        <div class="panel-header">
            <h3>🔐 Change Password</h3>
        </div>
        <div class="panel-body">
            <form action="change_password.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Current Password *</label>
                    <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
                </div>
                <hr style="border: none; border-top: 1px solid var(--border); margin: 1.5rem 0;">
                <div class="form-group">
                    <label class="form-label">New Password *</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Minimum 6 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm New Password *</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full" style="padding: 0.8rem; font-weight: 700; margin-top: 1rem;">
                    🔄 Update Password
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
