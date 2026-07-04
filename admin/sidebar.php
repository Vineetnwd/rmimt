<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/images/rmimt_logo.png" alt="RMIMT">
        <h2>RMIMT Admin Panel</h2>
    </div>

    <nav class="sidebar-menu">
        <div class="sidebar-section">Main</div>
        <a href="dashboard.php" class="nav-item <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>" title="Dashboard">
            <span class="icon">📊</span> Dashboard
        </a>

        <div class="sidebar-section">Students</div>
        <a href="admissions.php" class="nav-item <?php echo $currentPage == 'admissions.php' ? 'active' : ''; ?>" title="Admissions">
            <span class="icon">📋</span> Admissions
        </a>
        <a href="students.php" class="nav-item <?php echo $currentPage == 'students.php' ? 'active' : ''; ?>" title="Students">
            <span class="icon">🎓</span> Students
        </a>
        <a href="enquiries.php" class="nav-item <?php echo $currentPage == 'enquiries.php' ? 'active' : ''; ?>" title="Enquiries">
            <span class="icon">💬</span> Enquiries
        </a>

        <div class="sidebar-section">Finance</div>
        <a href="fee_structure.php" class="nav-item <?php echo $currentPage == 'fee_structure.php' ? 'active' : ''; ?>" title="Fee Structure">
            <span class="icon">📋</span> Fee Structure
        </a>
        <a href="fees.php" class="nav-item <?php echo $currentPage == 'fees.php' ? 'active' : ''; ?>" title="Collect Fee">
            <span class="icon">💰</span> Collect Fee
        </a>
        <a href="ledger.php" class="nav-item <?php echo $currentPage == 'ledger.php' ? 'active' : ''; ?>" title="Fee Ledger">
            <span class="icon">🧾</span> Fee Ledger
        </a>

        <div class="sidebar-section">Settings</div>
        <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin'): ?>
        <a href="users.php" class="nav-item <?php echo $currentPage == 'users.php' ? 'active' : ''; ?>" title="User Management">
            <span class="icon">👥</span> User Management
        </a>
        <?php endif; ?>
        <a href="sessions.php" class="nav-item <?php echo $currentPage == 'sessions.php' ? 'active' : ''; ?>" title="Academic Sessions">
            <span class="icon">📅</span> Academic Sessions
        </a>
        <a href="media.php" class="nav-item <?php echo $currentPage == 'media.php' ? 'active' : ''; ?>" title="Media Gallery">
            <span class="icon">🖼️</span> Media Gallery
        </a>
        <a href="change_password.php" class="nav-item <?php echo $currentPage == 'change_password.php' ? 'active' : ''; ?>" title="Change Password">
            <span class="icon">🔐</span> Change Password
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item" style="color: #f87171;" title="Logout">
            <span class="icon">🚪</span> Logout
        </a>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const topbar = document.querySelector(".topbar");
    if (topbar) {
        // Create toggle button
        const toggleBtn = document.createElement("button");
        toggleBtn.type = "button";
        toggleBtn.className = "sidebar-toggle-btn";
        toggleBtn.setAttribute("aria-label", "Toggle Sidebar");
        toggleBtn.innerHTML = "☰";
        
        // Prepend it to the topbar
        topbar.insertBefore(toggleBtn, topbar.firstChild);
        
        const isMobile = window.matchMedia("(max-width: 768px)").matches;
        const isTablet = window.matchMedia("(min-width: 769px) and (max-width: 1024px)").matches;
        const isDesktop = window.matchMedia("(min-width: 1025px)").matches;

        // Handle desktop & tablet toggle persistence
        if (isTablet) {
            // Default to collapsed on tablet unless user explicitly set it to false (expanded)
            if (localStorage.getItem("admin-sidebar-collapsed") !== "false") {
                document.body.classList.add("sidebar-collapsed");
            }
        } else if (isDesktop) {
            // Default to expanded on larger screens unless user explicitly collapsed it
            if (localStorage.getItem("admin-sidebar-collapsed") === "true") {
                document.body.classList.add("sidebar-collapsed");
            }
        }
        
        // Toggle click handler
        toggleBtn.addEventListener("click", function(e) {
            e.stopPropagation();
            if (window.matchMedia("(max-width: 768px)").matches) {
                document.body.classList.toggle("sidebar-mobile-active");
            } else {
                document.body.classList.toggle("sidebar-collapsed");
                const isCollapsed = document.body.classList.contains("sidebar-collapsed");
                localStorage.setItem("admin-sidebar-collapsed", isCollapsed);
            }
        });
    }

    // Close mobile sidebar when clicking outside
    document.addEventListener("click", function(e) {
        if (window.matchMedia("(max-width: 768px)").matches && document.body.classList.contains("sidebar-mobile-active")) {
            const sidebar = document.querySelector(".sidebar");
            const toggleBtn = document.querySelector(".sidebar-toggle-btn");
            if (sidebar && !sidebar.contains(e.target) && (!toggleBtn || !toggleBtn.contains(e.target))) {
                document.body.classList.remove("sidebar-mobile-active");
            }
        }
    });
});
</script>
