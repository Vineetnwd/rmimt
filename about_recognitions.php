<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(135deg, var(--secondary), var(--accent));
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section {
        padding: 4rem 0;
        background: var(--bg-light);
    }
    .recognition-card {
        background: var(--white);
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        text-align: center;
        border-top: 4px solid var(--primary);
    }
</style>';
include 'includes/header.php'; 
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--bg-dark); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">About Us</h4>
        <h1>Recognitions & Affiliations</h1>
        <p>100% Government recognized programs</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Accreditation & Quality</h2>
            <p class="text-muted mt-1">We maintain the highest standards of educational quality and are proudly recognized by top national bodies.</p>
        </div>

        <div class="grid grid-3 mt-2">
            <div class="recognition-card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📜</div>
                <h3 class="mb-1">AICTE Approved</h3>
                <p class="text-muted">All our courses are approved by the All India Council for Technical Education, New Delhi.</p>
            </div>
            <div class="recognition-card" style="border-top-color: var(--secondary);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏛️</div>
                <h3 class="mb-1">University Affiliations</h3>
                <p class="text-muted">BBA & BCA are affiliated to AKU Patna. Polytechnic courses are affiliated to SBTE Patna.</p>
            </div>
            <div class="recognition-card">
                <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
                <h3 class="mb-1">Certifications</h3>
                <p class="text-muted">Certified by ISO, MSME, and the National Council for Teacher Education (NCTE).</p>
            </div>
        </div>

        <div class="text-center mt-2" style="margin-top: 4rem;">
            <h2>Government Initiatives</h2>
            <p class="text-muted mt-1 mb-2">Proudly associated with key government initiatives to empower the youth.</p>
        </div>

        <div class="grid grid-2">
            <div class="glass-card" style="display:flex; align-items: center; gap: 1.5rem; padding: 2rem;">
                <div style="font-size: 3rem;">🇮🇳</div>
                <div>
                    <h3 class="mb-1">Digital India & Skill India</h3>
                    <p class="text-muted">Actively participating in making India digitally empowered and providing skill-based training to students.</p>
                </div>
            </div>
            <div class="glass-card" style="display:flex; align-items: center; gap: 1.5rem; padding: 2rem; border-color: var(--secondary);">
                <div style="font-size: 3rem;">🎓</div>
                <div>
                    <h3 class="mb-1">Bihar Student Credit Card</h3>
                    <p class="text-muted">We accept the Bihar Student Credit Card scheme to make education accessible to everyone without financial barriers.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
