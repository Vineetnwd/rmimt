<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary), var(--bg-dark));
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section {
        padding: 4rem 0;
        background: var(--white);
    }
</style>';
include 'includes/header.php'; 
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">About Us</h4>
        <h1>Institute Overview</h1>
        <p>Building professionals of tomorrow!</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <div class="glass-card" style="max-width: 900px; margin: 0 auto; padding: 3rem;">
            <h2 class="mb-2" style="color: var(--primary);">Welcome to RMIMT</h2>
            <p class="mb-1" style="font-size: 1.1rem; line-height: 1.8;">
                Established in **2026** as a pioneering center of academic excellence, **R M Institute of Management and Technology (RMIMT)** is committed to providing top-tier, industry-relevant higher education. Located in Bishambhrapur, Manjhagarh, Gopalganj, Bihar, our newly constructed campus is designed to foster visual learning, digital innovation, and holistic career development.
            </p>
            <p class="mb-2" style="font-size: 1.1rem; line-height: 1.8;">
                Being a newly founded institution, we boast 100% brand-new, modern facilities—including smart interactive boards, digital research libraries, and specialized technical labs. We are proud to launch our founding batch (Session 2026-2029) under the direct approvals of AICTE, New Delhi, and affiliations with top universities (AKU &amp; SBTE Patna).
            </p>
            
            <div class="grid grid-2 mt-2">
                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--secondary);">
                    <h3 class="mb-1">Our Vision</h3>
                    <p class="text-muted">To be a leading center of excellence in education, equipping students with the skills and knowledge needed to excel in a rapidly evolving global landscape.</p>
                </div>
                <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
                    <h3 class="mb-1">Our Mission</h3>
                    <p class="text-muted">To empower students through quality education, practical training, and continuous career support, ensuring 100% placement assistance and holistic growth.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
