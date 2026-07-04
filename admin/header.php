<?php
// admin/header.php
// Unified header layout for the administrative panel
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'RMIMT Admin'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <?php if (isset($extraHead)): echo $extraHead; endif; ?>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
    <div class="topbar">
        <h1><?php echo $pageHeader ?? $pageTitle ?? 'Admin Panel'; ?></h1>
        <div class="topbar-right">
            <?php if (isset($topbarAction)): echo $topbarAction; endif; ?>
            <span class="topbar-badge"><?php echo $badgeText ?? 'Admin'; ?></span>
        </div>
    </div>
    <div class="page-content">
