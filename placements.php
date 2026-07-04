<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(rgba(10, 50, 123, 0.9), rgba(15, 23, 42, 0.9)), url("https://images.unsplash.com/photo-1521791136368-1a9bde71138f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80") center/cover;
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section { padding: 4rem 0; background: var(--white); }
    .recruiter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }
    .recruiter-logo-box {
        background: var(--bg-light);
        border: 1px solid #e2e8f0;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
        height: 80px;
    }
    .recruiter-logo-box:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(10, 50, 123, 0.05);
        border-color: var(--primary-light);
    }
    .recruiter-logo-box img {
        max-height: 45px;
        max-width: 100%;
        object-fit: contain;
    }
</style>';
include 'includes/header.php'; 
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">Careers</h4>
        <h1>Training & Placements</h1>
        <p>100% Placement assistance with leading global MNCs and industrial giants</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <!-- Placement Statistics -->
        <div class="grid grid-3 text-center mb-2" style="margin-bottom: 4rem;">
            <div class="glass-card" style="padding: 2.5rem 1.5rem; border-top: 5px solid var(--primary);">
                <h3 style="font-size: 3rem; color: var(--primary); margin-bottom: 0.5rem;">₹6.5 LPA</h3>
                <h4 style="color: var(--text-dark);">Highest Package</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Bagged by our BCA software development graduates.</p>
            </div>
            <div class="glass-card" style="padding: 2.5rem 1.5rem; border-top: 5px solid var(--secondary);">
                <h3 style="font-size: 3rem; color: var(--secondary); margin-bottom: 0.5rem;">150+</h3>
                <h4 style="color: var(--text-dark);">Recruiting Partners</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Global technology firms, electrical units, and banks.</p>
            </div>
            <div class="glass-card" style="padding: 2.5rem 1.5rem; border-top: 5px solid var(--primary-light);">
                <h3 style="font-size: 3rem; color: var(--primary-light); margin-bottom: 0.5rem;">98%</h3>
                <h4 style="color: var(--text-dark);">Success Placement Record</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Highly consistent annual hires across core domains.</p>
            </div>
        </div>

        <div class="grid grid-2" style="align-items: center; margin-bottom: 4rem;">
            <div>
                <h2 class="mb-1" style="color: var(--primary);">Active Training & Placement Cell (T&P)</h2>
                <p class="mb-1 text-muted" style="line-height: 1.8;">
                    Our Training & Placement Cell works tirelessly throughout the year to connect students with elite careers. We understand that matching the curriculum with industry standards is vital.
                </p>
                <p class="mb-2 text-muted" style="line-height: 1.8;">
                    From the 2nd year onwards, students undergo daily mock interviews, resume styling workshops, programming bootcamps, soft-skills training, and leadership development programs.
                </p>
                <ul style="list-style: none; padding: 0; line-height: 2; margin-bottom: 2rem;">
                    <li>🔥 Mandatory Industrial Internship attachments.</li>
                    <li>🔥 Weekly mock Technical & HR interview rounds.</li>
                    <li>🔥 Dedicated language and soft-skills labs.</li>
                    <li>🔥 Active corporate industrial visits organized.</li>
                </ul>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Placement cell training" style="width: 100%; border-radius: var(--border-radius-lg); box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            </div>
        </div>

        <!-- Recruiters Logos -->
        <div class="text-center mb-1">
            <h2>Our Prestigious Corporate Recruiters</h2>
            <p class="text-muted mt-1">Our students have successfully joined premium global and national organizations.</p>
        </div>

        <div class="recruiter-grid">
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/150x50/transparent/cc0000?text=Toyota&font=montserrat" alt="Toyota">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/220x50/transparent/e31837?text=Tech+Mahindra&font=montserrat" alt="Tech Mahindra">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/120x50/transparent/0f4c9c?text=TCS&font=montserrat" alt="TCS">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/160x50/transparent/97144d?text=Axis+Bank&font=montserrat" alt="Axis Bank">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/180x50/transparent/f26522?text=ICICI+Bank&font=montserrat" alt="ICICI Bank">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/220x50/transparent/005daa?text=Bajaj+Finserv&font=montserrat" alt="Bajaj Finserv">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/200x50/transparent/003399?text=Tata+Motors&font=montserrat" alt="Tata Motors">
            </div>
            <div class="recruiter-logo-box">
                <img src="https://placehold.co/180x50/transparent/005a9c?text=Microsoft&font=montserrat" alt="Microsoft">
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
