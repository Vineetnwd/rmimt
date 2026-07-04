<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(rgba(10, 50, 123, 0.9), rgba(15, 23, 42, 0.9)), url("https://images.unsplash.com/photo-1517694712202-14dd9538aa97?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80") center/cover;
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
        <h1>Bachelor of Computer Applications (BCA)</h1>
        <p>3 Years | Affiliated to AKU Patna | Approved by AICTE, New Delhi</p>
    </div>
</div>

<div class="content-section">
    <div class="container grid grid-2">
        <div>
            <h2 class="mb-1" style="color: var(--primary);">Program Overview</h2>
            <p class="mb-2 text-muted" style="line-height: 1.8;">
                Our Bachelor of Computer Applications (BCA) is a premium three-year undergraduate program designed to prepare students for high-flying careers in Information Technology and Software Development. The curriculum balances core programming languages, web design, cloud computing, database structures, and artificial intelligence.
            </p>
            
            <h3 class="mb-1" style="color: var(--primary); font-size: 1.4rem;">Key Highlights</h3>
            <ul style="list-style: none; padding: 0; line-height: 2; margin-bottom: 2rem;">
                <li>✅ <strong>Advanced Labs:</strong> Practice on modern high-speed server environments.</li>
                <li>✅ <strong>Coding Bootcamps:</strong> Extensive coding exercises on Python, Java, and Full-Stack frameworks.</li>
                <li>✅ <strong>Industry Tie-ups:</strong> Exclusive guest lectures by tech-experts from leading software giants.</li>
                <li>✅ <strong>Major Projects:</strong> Build real-world applications as part of your final semester.</li>
            </ul>

            <h3 class="mb-1" style="color: var(--primary); font-size: 1.4rem;">Eligibility Criteria</h3>
            <p class="text-muted mb-2" style="line-height: 1.7;">
                Passed 10+2 (Intermediate) examination with Mathematics or Computer Science as one of the subjects from a recognized Board with at least 45% marks (40% for reserved categories).
            </p>
            
            <div class="mt-2">
                <a href="apply.php" class="btn btn-secondary" style="padding: 1rem 2rem;">Apply for BCA Admission &rarr;</a>
            </div>
        </div>
        
        <div>
            <div class="fee-box" style="box-shadow: 0 10px 30px rgba(10, 50, 123, 0.03); border-radius: var(--border-radius-lg); background: var(--white); padding: 2.5rem;">
                <h3 class="mb-1" style="color: var(--primary); font-size: 1.5rem; border-bottom: 2px solid var(--secondary); padding-bottom: 0.75rem;">BCA Fee Package (2026-2029)</h3>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #cbd5e1; padding: 1.25rem 0;">
                    <span style="color: var(--text-dark); font-weight: 500;">Tuition Fee (3 Years)</span>
                    <strong style="color: var(--primary); font-size: 1.1rem;">₹2,40,000/-</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #cbd5e1; padding: 1.25rem 0;">
                    <span style="color: var(--text-dark); font-weight: 500;">Hostel & Mess (₹48,000/yr)</span>
                    <strong style="color: var(--primary); font-size: 1.1rem;">₹1,44,000/-</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 1.5rem 0; font-size: 1.35rem; color: var(--primary);">
                    <strong>Total Package Fee</strong>
                    <strong style="color: var(--secondary); font-weight: 800;">₹3,84,000/-</strong>
                </div>
                <p class="text-muted mt-1" style="font-size: 0.85rem; line-height: 1.6;">* Bihar Student Credit Card (MNSSBY) accepted. Quick documentation for bank education loan support. Free transportation within 25 KM.</p>
            </div>
        </div>
    </div>
</div>

<!-- Curriculum / Semester Breakdowns Section -->
<div class="content-section" style="background: var(--bg-light); border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <div class="container" style="max-width: 900px;">
        <div class="text-center mb-2">
            <h2>BCA Semester-wise Curriculum</h2>
            <p class="text-muted mt-1">A detailed view of the technical computer applications syllabus across six semesters.</p>
        </div>
        
        <div class="curriculum-accordion">
            <div class="sem-card">
                <div class="sem-trigger">Semester I & II (First Year)</div>
                <div class="sem-content">
                    <span>Computer Fundamentals</span>
                    <span>C Programming Language</span>
                    <span>Web Design (HTML/CSS)</span>
                    <span>Digital Electronics</span>
                    <span>Mathematical Foundations</span>
                    <span>Data Structures using C</span>
                </div>
            </div>
            
            <div class="sem-card">
                <div class="sem-trigger">Semester III & IV (Second Year)</div>
                <div class="sem-content">
                    <span>Object-Oriented Programming (C++)</span>
                    <span>Database Management (DBMS)</span>
                    <span>Operating System Concepts</span>
                    <span>Java Programming Language</span>
                    <span>Software Engineering</span>
                    <span>Computer Networks</span>
                </div>
            </div>
            
            <div class="sem-card">
                <div class="sem-trigger">Semester V & VI (Third Year)</div>
                <div class="sem-content">
                    <span>Web Development (PHP/MySQL)</span>
                    <span>Python Programming</span>
                    <span>Cloud Computing Fundamentals</span>
                    <span>Artificial Intelligence / ML</span>
                    <span>Information Security</span>
                    <span>Capstone Software Project</span>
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
            <p class="text-muted mt-1">Our BCA alumni enjoy lucrative roles in globally recognized technology sectors.</p>
        </div>
        
        <div class="grid grid-3 mt-2 text-center">
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">💻</div>
                <h4 class="mb-1">Software Development</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Start as a Software Developer, Full-Stack Coder, Frontend Specialist, or Application Developer.</p>
            </div>
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🛡️</div>
                <h4 class="mb-1">Systems & Security</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Excellent careers in Database Administration, Network Engineering, and Cybersecurity support.</p>
            </div>
            <div class="glass-card" style="padding: 2rem;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🚀</div>
                <h4 class="mb-1">Emerging Tech Fields</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Explore specialized opportunities in Cloud Architecture, AI engineering, Data Analysis, and UI/UX Designing.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
