<?php
require_once '../includes/config.php';
requireLogin();

// Handle media upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload') {
    $title = sanitize($_POST['title']);
    $media_type = sanitize($_POST['media_type']);
    $status = 'active';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('media_') . '.' . $ext;
            $upload_path = '../assets/uploads/media/' . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $db_path = 'assets/uploads/media/' . $new_filename;
                $stmt = $pdo->prepare("INSERT INTO media (title, media_type, image_path, status, created_by) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $media_type, $db_path, $status, $_SESSION['admin_id']]);
                $success = "Media uploaded successfully!";
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.";
        }
    } else {
        $error = "Please select an image to upload.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image_path FROM media WHERE id = ?");
    $stmt->execute([$id]);
    $media = $stmt->fetch();
    
    if ($media) {
        if (file_exists('../' . $media['image_path'])) {
            unlink('../' . $media['image_path']);
        }
        $pdo->prepare("DELETE FROM media WHERE id = ?")->execute([$id]);
        $success = "Media deleted successfully!";
    }
}

// Fetch media
$media_items = $pdo->query("SELECT * FROM media ORDER BY created_at DESC")->fetchAll();
?>
<?php
$pageTitle = "Manage Media - RMIMT Admin";
$pageHeader = "Media Gallery";
$badgeText = "Content";
include 'header.php';
?>

        <?php if (isset($success)): ?>
            <div class="alert alert-success" style="padding: 1rem; background: #d1fae5; color: var(--success); border-radius: 8px; margin-bottom: 1.5rem;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="padding: 1rem; background: #fee2e2; color: var(--danger); border-radius: 8px; margin-bottom: 1.5rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <!-- Upload Panel -->
        <div class="panel mb-2">
            <div class="panel-header">
                <h3>📤 Upload New Media</h3>
            </div>
            <div class="panel-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload">
                    <div class="g3">
                        <div class="form-group">
                            <label class="form-label">Title/Caption *</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Annual Sports Meet 2026">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category *</label>
                            <select name="media_type" class="form-control" required>
                                <option value="campus">Campus Gallery</option>
                                <option value="events">Events & Seminars</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Image File *</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required style="padding: 0.45rem 0.75rem;">
                        </div>
                    </div>
                    <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary" style="padding: 0.6rem 2rem;">📤 Upload Media</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Media Items Panel -->
        <div class="panel">
            <div class="panel-header">
                <h3>📷 Uploaded Media Gallery</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo count($media_items); ?> records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 120px;">Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Uploaded On</th>
                            <th style="width: 100px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($media_items as $item): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo $item['image_path']; ?>" alt="<?php echo sanitize($item['title']); ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            </td>
                            <td><strong style="color: var(--text-dark);"><?php echo sanitize($item['title']); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $item['media_type'] == 'campus' ? 'badge-success' : 'badge-warning'; ?>">
                                    <?php echo $item['media_type'] == 'campus' ? 'Campus' : 'Events & Seminars'; ?>
                                </span>
                            </td>
                            <td style="color: var(--text-muted);"><?php echo date('d M Y', strtotime($item['created_at'])); ?></td>
                            <td style="text-align: center;">
                                <a href="?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this image?');" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">🗑 Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($media_items)): ?>
                        <tr>
                            <td colspan="5" style="padding: 3rem; color: var(--text-muted); text-align: center;">
                                <div style="font-size: 2rem; margin-bottom: 0.5rem;">📷</div>
                                No media uploaded yet.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

<?php include 'footer.php'; ?>
