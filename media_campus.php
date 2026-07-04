<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(135deg, var(--bg-dark), var(--primary));
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section { padding: 4rem 0; background: var(--bg-light); }
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }
    .gallery-item {
        width: 100%;
        height: 250px;
        background-color: #cbd5e1;
        border-radius: var(--border-radius);
        overflow: hidden;
        position: relative;
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .gallery-item:hover img {
        transform: scale(1.05);
    }
    .gallery-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 0.5rem;
        text-align: center;
    }
</style>';
include 'includes/header.php'; 

$stmt = $pdo->prepare("SELECT * FROM media WHERE media_type = 'campus' AND status = 'active' ORDER BY created_at DESC");
$stmt->execute();
$campus_media = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">Media</h4>
        <h1>Campus Gallery</h1>
        <p>Explore our excellent sports, gaming, and smart classroom facilities.</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <div class="gallery-grid">
            <?php foreach ($campus_media as $media): ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($media['image_path']); ?>" alt="<?php echo htmlspecialchars($media['title']); ?>">
                <div class="gallery-caption"><?php echo htmlspecialchars($media['title']); ?></div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($campus_media)): ?>
                <p style="grid-column: 1 / -1; text-align: center; color: var(--text-muted);">No campus images uploaded yet. Admin can upload them from the dashboard.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
