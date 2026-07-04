<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(rgba(10, 50, 123, 0.9), rgba(15, 23, 42, 0.9)), url("https://images.unsplash.com/photo-1541829019-259276a7f9cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80") center/cover;
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section { padding: 4rem 0; background: var(--white); }
    .facility-card {
        background: var(--bg-light);
        border: 1px solid #e2e8f0;
        border-radius: var(--border-radius-lg);
        padding: 2.5rem;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(10, 50, 123, 0.05);
        border-color: var(--primary-light);
    }
    .facility-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: var(--primary);
    }
</style>';
include 'includes/header.php'; 
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">Infrastructure</h4>
        <h1>Campus Facilities</h1>
        <p>State-of-the-art infrastructure designed to foster excellence and learning</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Our Premium Amenities</h2>
            <p class="text-muted mt-1">We provide an inspiring environment with modern amenities to support holistic development.</p>
        </div>

        <div class="grid grid-3 mt-2">
            <div class="facility-card">
                <div>
                    <div class="facility-icon">🔬</div>
                    <h3 class="mb-1">Advanced Laboratories</h3>
                    <p class="text-muted">Separate, high-spec labs for physics, chemistry, civil modeling, electrical machines, and mechanical workshops. Students get extensive hand-on practical hours under professional guidance.</p>
                </div>
            </div>

            <div class="facility-card">
                <div>
                    <div class="facility-icon">💻</div>
                    <h3 class="mb-1">Digital Computing Center</h3>
                    <p class="text-muted">Fully air-conditioned computer centers equipped with high-speed Intel multi-core workstations, licensed software stacks, and unlimited 100 Mbps fiber-optic internet connectivity.</p>
                </div>
            </div>

            <div class="facility-card">
                <div>
                    <div class="facility-icon">📚</div>
                    <h3 class="mb-1">Modern Central Library</h3>
                    <p class="text-muted">Spacious library holding over 10,000 reference books, national and international research journals, daily news indices, and access to digital portals like DELNET & NPTEL.</p>
                </div>
            </div>

            <div class="facility-card">
                <div>
                    <div class="facility-icon">🏫</div>
                    <h3 class="mb-1">Smart Classrooms</h3>
                    <p class="text-muted">Interactive multimedia digital boards, ergonomic seating layouts, acoustic wall designs, and modern projectors to make classroom lectures engaging and visually immersive.</p>
                </div>
            </div>

            <div class="facility-card">
                <div>
                    <div class="facility-icon">🏠</div>
                    <h3 class="mb-1">Premium Hostels</h3>
                    <p class="text-muted">Fully secure, separate in-campus residential hostels for boys and girls. Equipped with hot water systems, high-speed Wi-Fi, modern dining halls, and 24/7 security control.</p>
                </div>
            </div>

            <div class="facility-card">
                <div>
                    <div class="facility-icon">🚌</div>
                    <h3 class="mb-1">Free Transport Network</h3>
                    <p class="text-muted">A dedicated fleet of modern safety-compliant college buses connecting the campus with Gopalganj, Siwan, and surrounding areas. Free of charge within a 25 KM radius.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-section" style="background: var(--bg-light); border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="container grid grid-2" style="align-items: center;">
        <div>
            <h2 class="mb-1" style="color: var(--primary);">Holistic Student Campus Life</h2>
            <p class="mb-1 text-muted" style="line-height: 1.8;">
                At RMIMT, learning extends beyond the classroom walls. We provide massive indoor and outdoor sports grounds supporting cricket, football, basketball, table tennis, and badminton tournaments. 
            </p>
            <p class="mb-2 text-muted" style="line-height: 1.8;">
                Various student clubs are active inside RMIMT covering coding, robotics, dramatic arts, public speaking, entrepreneurship cells, and green community initiatives to help nourish raw creative talents.
            </p>
            <a href="apply.php" class="btn btn-secondary">Join RMIMT Today</a>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Campus Life" style="width: 100%; border-radius: var(--border-radius-lg); box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
