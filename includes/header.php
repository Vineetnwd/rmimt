<?php
require_once __DIR__ . '/config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get current page name to highlight active link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_SHORT_NAME; ?> | <?php echo SITE_NAME; ?></title>
    <meta name="description"
        content="Join <?php echo SITE_NAME; ?>. Admissions Open for Founding Batch (Session 2026-2029). Empowering Education, Building Careers, Shaping Futures.">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/images/rmimt_logo.png">
    <link rel="stylesheet" href="assets/css/index.css?v=<?php echo time(); ?>">
    <?php if (isset($extra_css))
        echo $extra_css; ?>
</head>

<body>

    <!-- Top Contact Bar -->
    <div class="top-bar">
        <div class="container">
            <div style="display: flex; align-items: center; gap: 4px;">
                <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="color: var(--secondary);"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                <span>Admission Helpline: <strong><?php echo SITE_PHONE; ?></strong></span>
            </div>
            <div style="display: flex; align-items: center; gap: 1.5rem;">
                <a href="mailto:<?php echo SITE_EMAIL; ?>" style="display: inline-flex; align-items: center; gap: 4px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="color: var(--secondary);"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                    <span><?php echo SITE_EMAIL; ?></span>
                </a>
                <a href="admin/login.php" target="_blank" style="border-left: 1px solid rgba(255,255,255,0.3); padding-left: 1rem; display: inline-flex; align-items: center; gap: 4px;">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round" style="color: var(--secondary);"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                    <span>Login</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <img src="assets/images/logo.png" alt="RMIMT Logo">
            </a>
            <button class="mobile-toggle hide-desktop"
                onclick="document.querySelector('.nav-links').classList.toggle('active'); this.classList.toggle('active');"
                aria-label="Toggle Menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <div class="nav-links">
                <a href="index.php"
                    style="<?php echo $current_page == 'index.php' ? 'color: var(--primary); font-weight: 700;' : ''; ?>">Home</a>

                <div class="dropdown">
                    <a href="#"
                        style="cursor: pointer; <?php echo strpos($current_page, 'about_') !== false ? 'color: var(--primary); font-weight: 700;' : ''; ?>">About
                        ▾</a>
                    <div class="dropdown-content">
                        <a href="about_overview.php">Institute Overview</a>
                        <a href="about_recognitions.php">Recognitions & Govt. Ties</a>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#"
                        style="cursor: pointer; <?php echo strpos($current_page, 'course_') !== false ? 'color: var(--primary); font-weight: 700;' : ''; ?>">Academics
                        ▾</a>
                    <div class="dropdown-content">
                        <a href="course_bba.php">BBA (AKU Patna)</a>
                        <a href="course_bca.php">BCA (AKU Patna)</a>
                        <a href="course_polytechnic.php">Polytechnic Diploma</a>
                    </div>
                </div>

                <div class="dropdown">
                    <a href="#"
                        style="cursor: pointer; <?php echo (strpos($current_page, 'media_') !== false || $current_page == 'facilities.php' || $current_page == 'placements.php') ? 'color: var(--primary); font-weight: 700;' : ''; ?>">Campus
                        Life
                        ▾</a>
                    <div class="dropdown-content">
                        <a href="facilities.php">Campus Facilities</a>
                        <a href="placements.php">Placement Record</a>
                        <a href="media_campus.php">Media Gallery</a>
                        <a href="media_events.php">Events & Seminars</a>
                    </div>
                </div>

                <a href="contact.php"
                    style="<?php echo $current_page == 'contact.php' ? 'color: var(--primary); font-weight: 700;' : ''; ?>">Contact</a>
                <a href="apply.php" class="btn btn-secondary" style="padding: 0.5rem 1rem;">Admissions Open 26/27</a>
            </div>
        </div>
    </nav>