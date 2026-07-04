<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(rgba(10, 50, 123, 0.9), rgba(15, 23, 42, 0.9)), url("https://images.unsplash.com/photo-1581092160562-40aa08e78837?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80") center/cover;
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section { padding: 4rem 0; background: var(--white); }
    .fee-box {
        background: #f8fafc;
        padding: 2rem;
        border-radius: var(--border-radius);
        border: 1px solid #e2e8f0;
        text-align: center;
    }
</style>';
include 'includes/header.php'; 
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">Academics</h4>
        <h1>Polytechnic (Diploma)</h1>
        <p>Civil, Computer, Mechanical, Electrical & AI | Affiliated to SBTE Patna</p>
    </div>
</div>

<div class="content-section">
    <div class="container grid grid-2">
        <div>
            <h2 class="mb-1" style="color: var(--primary);">Program Overview</h2>
            <p class="mb-2 text-muted" style="line-height: 1.8;">
                Our Polytechnic Diploma programs are meticulously crafted to deliver strong, application-oriented engineering knowledge. By balancing robust classroom concepts with exhaustive laboratory sessions, we mold students into high-quality technical professionals equipped for the engineering challenges of tomorrow.
            </p>
            
            <h3 class="mb-1" style="color: var(--primary); font-size: 1.4rem;">Specializations Offered</h3>
            <ul style="list-style: none; padding: 0; line-height: 2; margin-bottom: 2rem;">
                <li>⚙️ <strong>Civil Engineering:</strong> Learn structural planning, modern surveying, and green construction techniques.</li>
                <li>💻 <strong>Computer Science:</strong> Master modern programming, software deployment, database systems, and networking.</li>
                <li>🔧 <strong>Mechanical Engineering:</strong> Practice on workshop machinery, thermal engineering, design modeling, and production.</li>
                <li>⚡ <strong>Electrical Engineering:</strong> Understand power grids, electrical machines, microcontrollers, and modern electronics.</li>
                <li>🤖 <strong>Artificial Intelligence (AI):</strong> Master machine learning, automation concepts, and state-of-the-art predictive modeling.</li>
            </ul>

            <h3 class="mb-1" style="color: var(--primary); font-size: 1.4rem;">Eligibility Criteria</h3>
            <p class="text-muted mb-2" style="line-height: 1.7;">
                <strong>Regular Entry:</strong> Passed Class 10 (matriculation) from any recognized board with minimum 35% marks.<br>
                <strong>Lateral Entry:</strong> Passed 10+2 (Science / Vocational) or 2 Years ITI from a recognized board.
            </p>
            
            <div class="mt-2">
                <a href="apply.php" class="btn btn-secondary" style="padding: 1rem 2rem;">Apply for Polytechnic Admission &rarr;</a>
            </div>
        </div>
        
        <div>
            <div class="fee-box" style="box-shadow: 0 10px 30px rgba(10, 50, 123, 0.03); border-radius: var(--border-radius-lg); background: var(--white); padding: 2.5rem;">
                <h3 class="mb-1" style="color: var(--primary); font-size: 1.5rem; border-bottom: 2px solid var(--secondary); padding-bottom: 0.75rem;">Polytechnic Fee Package (2026-2029)</h3>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #cbd5e1; padding: 1.25rem 0;">
                    <span style="color: var(--text-dark); font-weight: 500;">Tuition Fee (Diploma)</span>
                    <strong style="color: var(--primary); font-size: 1.1rem;">₹2,28,000/-</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #cbd5e1; padding: 1.25rem 0;">
                    <span style="color: var(--text-dark); font-weight: 500;">Hostel & Mess (₹48,000/yr)</span>
                    <strong style="color: var(--primary); font-size: 1.1rem;">₹1,44,000/-</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 1.5rem 0; font-size: 1.35rem; color: var(--primary);">
                    <strong>Total Package Fee</strong>
                    <strong style="color: var(--secondary); font-weight: 800;">₹3,72,000/-</strong>
                </div>
                <p class="text-muted mt-1" style="font-size: 0.85rem; line-height: 1.6;">* Bihar Student Credit Card (MNSSBY) accepted. Education loans are supported with custom bank documents. Free transportation within 25 KM.</p>
            </div>
        </div>
    </div>
</div>

<!-- Curriculum / Semester Breakdowns Section -->
<div class="content-section" style="background: var(--bg-light); border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="container" style="max-width: 900px;">
        <div class="text-center mb-2">
            <h2>Diploma Semester Curriculum</h2>
            <p class="text-muted mt-1">A detailed view of the engineering syllabus modules across academic terms.</p>
        </div>
        
        <div class="curriculum-accordion">
            <div class="sem-card">
                <div class="sem-trigger">Semester I & II (Common Engineering)</div>
                <div class="sem-content">
                    <span>Applied Mathematics</span>
                    <span>Applied Physics</span>
                    <span>Applied Chemistry</span>
                    <span>Engineering Drawing</span>
                    <span>Basic Workshop Practice</span>
                    <span>Communication Skills</span>
                </div>
            </div>
            
            <div class="sem-card">
                <div class="sem-trigger">Semester III & IV (Core Specializations)</div>
                <div class="sem-content">
                    <span>Structural Analysis / OOPs</span>
                    <span>Thermal Engineering / Java</span>
                    <span>Electrical Machines / Surveying</span>
                    <span>Fluid Mechanics / Circuits</span>
                    <span>Digital Electronics</span>
                    <span>Advanced Laboratory Sessions</span>
                </div>
            </div>
            
            <div class="sem-card">
                <div class="sem-trigger">Semester V & VI (Advanced Engineering & Projects)</div>
                <div class="sem-content">
                    <span>Design of Structures / PHP</span>
                    <span>Microcontrollers / AI</span>
                    <span>Power Systems / Automation</span>
                    <span>CAD-CAM Design Modeling</span>
                    <span>Entrepreneurship Dev.</span>
                    <span>Major Industrial Capstone</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Career Opportunities Section -->
<div class="content-section">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Career Prospects & Scope</h2>
            <p class="text-muted mt-1">Diploma engineers enjoy massive career scopes across public and private industrial domains.</p>
        </div>
        
        <div class="grid grid-3 mt-2 text-center">
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🏢</div>
                <h4 class="mb-1">Public Sector / Govt Jobs</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Excellent careers in Railway Recruitment Board (RRB), SSC JE, State Power Grids, and ISRO.</p>
            </div>
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🔧</div>
                <h4 class="mb-1">Manufacturing & Tech MNCs</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Join as Junior Engineer, Production Executive, Quality Controller, or Cloud Support Executive.</p>
            </div>
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚀</div>
                <h4 class="mb-1">Higher Education Options</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Smooth transition directly to B.Tech / B.E. 2nd Year (Lateral Entry) to complete advanced degrees.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
