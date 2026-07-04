<?php
require_once 'includes/config.php';
include 'includes/header.php';
?>

<style>
    .hero-slider {
        position: relative;
        width: 100%;
        max-width: 1650px;
        margin: 0 auto;
        aspect-ratio: 3 / 1;
        max-height: 550px;
        overflow: hidden;
        background: var(--bg-dark);
    }

    .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 1s ease-in-out;
        z-index: 1;
    }

    .hero-slide.active {
        opacity: 1;
        z-index: 2;
    }

    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .slider-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        color: var(--white);
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: var(--transition);
        user-select: none;
    }

    .slider-nav-btn:hover {
        background: var(--secondary);
        color: var(--white);
        border-color: var(--secondary);
        transform: translateY(-50%) scale(1.1);
    }

    .slider-nav-btn.prev {
        left: 20px;
    }

    .slider-nav-btn.next {
        right: 20px;
    }

    @media (max-width: 768px) {
        .slider-nav-btn {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }

        .slider-nav-btn.prev {
            left: 10px;
        }

        .slider-nav-btn.next {
            right: 10px;
        }
    }

    .slider-dots {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        z-index: 10;
    }

    .slider-dots .dot {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.4);
        cursor: pointer;
        transition: var(--transition);
        border: 2px solid transparent;
    }

    .slider-dots .dot:hover {
        background: rgba(255, 255, 255, 0.8);
    }

    .slider-dots .dot.active {
        background: var(--secondary);
        transform: scale(1.25);
        border-color: var(--white);
    }

    .features {
        padding: 5rem 0;
        background-color: var(--white);
    }

    .feature-icon {
        font-size: 2.5rem;
        color: var(--secondary);
        margin-bottom: 1rem;
    }

    .course-card {
        text-align: center;
        padding: 2.5rem;
        border-top: 5px solid var(--primary);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .course-card h3 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .course-card .badge {
        margin-bottom: 1rem;
        display: inline-block;
    }

    .cta-section {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: var(--white);
        padding: 4rem 0;
        text-align: center;
    }

    .cta-section h2 {
        color: var(--white);
    }

    .fee-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1.5rem;
        background: var(--white);
        color: var(--text-dark);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .fee-table th,
    .fee-table td {
        padding: 1rem;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .fee-table th {
        background: var(--primary);
        color: white;
    }
</style>

<div class="hero-slider">
    <!-- Slide 1 -->
    <div class="hero-slide active">
        <img src="assets/images/slider1.webp" alt="R M Institute of Management and Technology - Campus Slide 1">
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide">
        <img src="assets/images/slider2.webp" alt="R M Institute of Management and Technology - Campus Slide 2">
    </div>

    <!-- Slide 3 -->
    <div class="hero-slide">
        <img src="assets/images/slider3.webp" alt="R M Institute of Management and Technology - Campus Slide 3">
    </div>

    <!-- Slider Arrow Navigation Buttons -->
    <span class="slider-nav-btn prev" onclick="plusSlides(-1)">&larr;</span>
    <span class="slider-nav-btn next" onclick="plusSlides(1)">&rarr;</span>

    <!-- Navigation Dots -->
    <div class="slider-dots">
        <span class="dot active" onclick="currentSlide(0)"></span>
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
    </div>
</div>

<script>
    let slideIndex = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dots .dot');
    let slideTimer;

    function showSlide(index) {
        if (index >= slides.length) {
            slideIndex = 0;
        } else if (index < 0) {
            slideIndex = slides.length - 1;
        } else {
            slideIndex = index;
        }

        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        slides[slideIndex].classList.add('active');
        dots[slideIndex].classList.add('active');
    }

    function plusSlides(direction) {
        showSlide(slideIndex + direction);
        resetTimer();
    }

    function currentSlide(n) {
        showSlide(n);
        resetTimer();
    }

    function autoMove() {
        showSlide(slideIndex + 1);
    }

    function resetTimer() {
        clearInterval(slideTimer);
        slideTimer = setInterval(autoMove, 3000); // Auto change slide every 3 seconds
    }

    document.addEventListener('DOMContentLoaded', function () {
        resetTimer();
    });
</script>

<!-- Notice & Announcements Ticker -->
<div class="notice-ticker-bar">
    <div class="container" style="display: flex; align-items: center; width: 100%;">
        <span class="notice-label">LATEST NOTICE</span>
        <div class="notice-marquee">
            <p>📢 <strong>Admissions Open for Founding Batch (Session 2026-2029):</strong> BBA, BCA & Polytechnic
                courses are filling up fast! Apply online now to secure your seat. <a href="apply.php">Click here to
                    register</a> | 💳 Bihar Student Credit Card accepted. | 🚌 Free Transport Facility available up to a
                25 KM radius.</p>
        </div>
    </div>
</div>

<section class="features" style="background: var(--white); padding: 5rem 0;">
    <div class="container grid grid-2" style="align-items: center;">
        <div>
            <h4 style="color: var(--secondary); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 0.5rem;">
                Welcome to RMIMT</h4>
            <h2 style="font-size: 2.5rem; margin-bottom: 1.5rem;">Empowering Education, Building Careers.</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); margin-bottom: 1.5rem;">
                Established in **2026**, R M Institute of Management and Technology represents the absolute latest
                standards in modern higher education infrastructure. Built from the ground up to support digital-age
                learning, our brand-new campus ensures our students are always ahead of the curve.
            </p>
            <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-muted); margin-bottom: 2rem;">
                Whether you're aiming for a corporate career through our BBA and BCA programs, or seeking technical
                mastery through our Polytechnic diplomas, we provide 100% placement assistance, state-of-the-art smart
                classrooms, and a vibrant campus life to nourish your potential from day one.
            </p>
            <a href="about_overview.php" class="btn btn-primary">Discover More About Us &rarr;</a>
        </div>
        <div style="position: relative;">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                alt="Students at RMIMT"
                style="width: 100%; border-radius: var(--border-radius-lg); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
            <div
                style="position: absolute; bottom: -2rem; left: -2rem; background: var(--white); padding: 1.5rem; border-radius: var(--border-radius); box-shadow: 0 10px 30px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 1rem;">
                <div style="font-size: 2.5rem; color: var(--secondary);">🏆</div>
                <div>
                    <h4 style="margin: 0; color: var(--text-dark);">100%</h4>
                    <p style="margin: 0; color: var(--text-muted); font-size: 0.9rem;">Placement Assistance</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features" style="background: var(--bg-light);">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Our Premium Courses</h2>
            <p class="text-muted mt-1">All Courses Approved by <strong>AICTE, New Delhi</strong>.</p>
        </div>

        <div class="grid grid-3 mt-2">
            <div class="glass-card course-card">
                <div>
                    <h3>BBA</h3>
                    <span class="badge badge-success">3 Years</span>
                    <p class="text-muted mb-1" style="font-weight: 600;">Affiliated to AKU Patna</p>
                    <p>Develop essential management skills and business acumen to lead in the corporate world.</p>
                </div>
            </div>
            <div class="glass-card course-card" style="border-color: var(--secondary);">
                <div>
                    <h3>BCA</h3>
                    <span class="badge badge-warning">3 Years</span>
                    <p class="text-muted mb-1" style="font-weight: 600;">Affiliated to AKU Patna</p>
                    <p>Master computer applications, programming, and cutting-edge software development.</p>
                </div>
            </div>
            <div class="glass-card course-card">
                <div>
                    <h3>Polytechnic</h3>
                    <span class="badge badge-success">Diploma</span>
                    <p class="text-muted mb-1" style="font-weight: 600;">Affiliated to SBTE Patna</p>
                    <p>Specializations in Civil, Computer, Mechanical, Electrical & AI.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features" style="background: var(--bg-light); padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Why Choose RMIMT?</h2>
            <p class="text-muted mt-1">Empowering Education, Building Careers, Shaping Futures.</p>
        </div>

        <!-- Premium Key Statistics / Achievements Counter Grid -->
        <div class="grid grid-4 text-center mt-2" style="margin-bottom: 4rem;">
            <div class="stats-accent-card">
                <div class="stats-number">98%</div>
                <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Placement Rate</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Consistent record of placing students in premium
                    corporate roles.</p>
            </div>
            <div class="stats-accent-card">
                <div class="stats-number">150+</div>
                <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Hiring Partners</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Reputed tech MNCs, mechanical giants, and corporate
                    organizations.</p>
            </div>
            <div class="stats-accent-card">
                <div class="stats-number">5000+</div>
                <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Alumni Network</h4>
                <p class="text-muted" style="font-size: 0.9rem;">Global network of active alumni working across
                    prestigious jobs.</p>
            </div>
            <div class="stats-accent-card">
                <div class="stats-number">100%</div>
                <h4 style="color: var(--text-dark); margin-bottom: 0.5rem;">Govt Approved</h4>
                <p class="text-muted" style="font-size: 0.9rem;">AICTE New Delhi Approved, SBTE & AKU Patna Affiliated.
                </p>
            </div>
        </div>

        <div class="grid grid-4 text-center">
            <div class="glass-card" style="padding: 1.5rem;">
                <div class="feature-icon">🏆</div>
                <h4 class="mb-1">Accreditations</h4>
                <p class="text-muted" style="font-size:0.9rem">Certified by ISO, MSME, and NCTE. Maintaining highest
                    standards.</p>
            </div>
            <div class="glass-card" style="padding: 1.5rem;">
                <div class="feature-icon">🏫</div>
                <h4 class="mb-1">Infrastructure</h4>
                <p class="text-muted" style="font-size:0.9rem">High-speed Free Wi-Fi, Digital Libraries & Advanced
                    Laboratories.</p>
            </div>
            <div class="glass-card" style="padding: 1.5rem;">
                <div class="feature-icon">🇮🇳</div>
                <h4 class="mb-1">Govt. Schemes</h4>
                <p class="text-muted" style="font-size:0.9rem">Proudly supporting Skill India. Bihar Student Credit Card
                    accepted.</p>
            </div>
            <div class="glass-card" style="padding: 1.5rem;">
                <div class="feature-icon">💼</div>
                <h4 class="mb-1">Placement Cells</h4>
                <p class="text-muted" style="font-size:0.9rem">Tailored mock interviews, communication skills, and
                    personality development.</p>
            </div>
        </div>
    </div>
</section>

<!-- Fee Structure Section -->
<section class="features" style="background: linear-gradient(to right, #f8fafc, #e2e8f0); padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Affordable Fee Structure (Session 2026-2029)</h2>
            <p class="text-muted mt-1">Quality education is now within reach for everyone. We support multiple payment
                schemes.</p>
        </div>
        <div style="overflow-x: auto;">
            <table class="fee-table">
                <thead>
                    <tr>
                        <th>Courses</th>
                        <th>Tuition Fee</th>
                        <th>Hostel Charges</th>
                        <th>Total Package</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>BBA (3 Yrs)</strong><br><small>AKU Patna</small></td>
                        <td>₹2,40,000/-</td>
                        <td>₹48,000 Per Year<br>Total = ₹1,44,000/-</td>
                        <td style="color: var(--primary); font-weight: 700;">₹3,84,000/-</td>
                    </tr>
                    <tr>
                        <td><strong>BCA (3 Yrs)</strong><br><small>AKU Patna</small></td>
                        <td>₹2,40,000/-</td>
                        <td>₹48,000 Per Year<br>Total = ₹1,44,000/-</td>
                        <td style="color: var(--primary); font-weight: 700;">₹3,84,000/-</td>
                    </tr>
                    <tr>
                        <td><strong>Diploma (Polytechnic)</strong><br><small>SBTE Patna</small></td>
                        <td>₹2,28,000/-</td>
                        <td>₹48,000 Per Year<br>Total = ₹1,44,000/-</td>
                        <td style="color: var(--primary); font-weight: 700;">₹3,72,000/-</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-center mt-1 text-muted" style="font-size: 0.9rem;"><strong>Transport Facility:</strong> Free
            transport within a 25 KM radius for all students.</p>
    </div>
</section>

<!-- Testimonials Section -->
<section class="features" style="background: var(--white); padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Pioneering Student Experiences</h2>
            <p class="text-muted mt-1">Hear what the first students of our Founding Batch (Session 2026-2029) have to
                say about their initial experience at RMIMT.</p>
        </div>

        <div class="testimonial-grid">
            <div class="testimonial-card">
                <span class="testimonial-quote">“</span>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"As a student of the founding BCA batch, I am absolutely blown away by the
                    newly built high-speed computer labs and digital classrooms. The direct attention we get from
                    experienced professors is unmatched. Choosing RMIMT was the best decision for my career!"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AS</div>
                    <div class="author-info">
                        <h5>Anoop Sharma</h5>
                        <p>BCA Founding Batch (Session 2026-2029)</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <span class="testimonial-quote">“</span>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"The mechanical workshops and engineering labs at RMIMT are fully equipped
                    with brand new, highly advanced apparatus. Being in the pioneering batch, the hands-on practical
                    hours and the supportive environment are really helping me grow."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">KP</div>
                    <div class="author-info">
                        <h5>Kiran Patel</h5>
                        <p>Polytechnic Diploma, Electrical (Session 2026-2029)</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <span class="testimonial-quote">“</span>
                <div class="testimonial-stars">★★★★★</div>
                <p class="testimonial-text">"I joined the BBA program and the brand-new campus life here is already
                    vibrant and inspiring. The high-speed internet, extensive digital library, and regular soft-skill
                    workshops make every day an exciting learning experience."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">RP</div>
                    <div class="author-info">
                        <h5>Rahul Prasad</h5>
                        <p>BBA Founding Batch (Session 2026-2029)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Campus News & Events Section -->
<section class="features" style="background: var(--bg-light); padding: 5rem 0; border-top: 1px solid #e2e8f0;">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Campus Buzz: Latest Events & News</h2>
            <p class="text-muted mt-1">Keep up with the modern happenings, workshops, celebrations, and achievements at
                RMIMT.</p>
        </div>

        <div class="grid grid-3 mt-2">
            <div class="glass-card"
                style="padding: 0; overflow: hidden; border-radius: var(--border-radius-lg); background: var(--white); display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                <div
                    style="background: linear-gradient(rgba(10,50,123,0.1), rgba(10,50,123,0.3)), url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80') center/cover; height: 200px; width: 100%;">
                </div>
                <div
                    style="padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span class="badge badge-success" style="font-size: 0.75rem; margin-bottom: 0.75rem;">Placement
                            News</span>
                        <h4 class="mb-1" style="color: var(--primary); font-size: 1.25rem;">Tata Motors Placement Drive
                            Recruits 12 Electrical Students</h4>
                        <p class="text-muted" style="font-size: 0.9rem; line-height: 1.6;">Our Training and Placement
                            Cell hosted a premium campus selection drive. 12 of our final-year Diploma in Electrical
                            Engineering students have been selected with top-tier packages.</p>
                    </div>
                    <div
                        style="border-top: 1px solid #f1f5f9; padding-top: 1rem; margin-top: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                        📅 May 2026 | Placement Office
                    </div>
                </div>
            </div>

            <div class="glass-card"
                style="padding: 0; overflow: hidden; border-radius: var(--border-radius-lg); background: var(--white); display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                <div
                    style="background: linear-gradient(rgba(10,50,123,0.1), rgba(10,50,123,0.3)), url('https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80') center/cover; height: 200px; width: 100%;">
                </div>
                <div
                    style="padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span class="badge badge-warning" style="font-size: 0.75rem; margin-bottom: 0.75rem;">Tech
                            Workshop</span>
                        <h4 class="mb-1" style="color: var(--primary); font-size: 1.25rem;">AI & Next-Gen Automation
                            Bootcamp by Microsoft Experts</h4>
                        <p class="text-muted" style="font-size: 0.9rem; line-height: 1.6;">Students of BCA and
                            Polytechnic CS attended an exclusive two-day technical bootcamp on predictive intelligence
                            and modern automation engines conducted by Microsoft specialists.</p>
                    </div>
                    <div
                        style="border-top: 1px solid #f1f5f9; padding-top: 1rem; margin-top: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                        📅 April 2026 | Computing Lab
                    </div>
                </div>
            </div>

            <div class="glass-card"
                style="padding: 0; overflow: hidden; border-radius: var(--border-radius-lg); background: var(--white); display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                <div
                    style="background: linear-gradient(rgba(10,50,123,0.1), rgba(10,50,123,0.3)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80') center/cover; height: 200px; width: 100%;">
                </div>
                <div
                    style="padding: 2rem; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <span class="badge badge-success" style="font-size: 0.75rem; margin-bottom: 0.75rem;">Campus
                            Life</span>
                        <h4 class="mb-1" style="color: var(--primary); font-size: 1.25rem;">Annual Sports Fest "RMIMT
                            Spardha 2026" Celebrated</h4>
                        <p class="text-muted" style="font-size: 0.9rem; line-height: 1.6;">Our week-long sports gala
                            came to a grand close. Over 500 students participated in cricket, football, basketball, and
                            table tennis championships showing great synergy and sportsmanship.</p>
                    </div>
                    <div
                        style="border-top: 1px solid #f1f5f9; padding-top: 1rem; margin-top: 1rem; font-size: 0.85rem; color: var(--text-muted);">
                        📅 March 2026 | Sports Ground
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="features" style="background: var(--white); padding: 5rem 0;">
    <div class="container">
        <div class="text-center mb-2">
            <h2>Frequently Asked Questions</h2>
            <p class="text-muted mt-1">Got questions? We have answers. Find general inquiries, admission guides, and fee
                options below.</p>
        </div>

        <div class="faq-accordion">
            <div class="faq-item">
                <input type="checkbox" id="faq1">
                <label class="faq-trigger" for="faq1">What are the eligibility criteria for Admissions?</label>
                <div class="faq-content">
                    <p>For BBA & BCA, candidates must have completed 10+2 from a recognized educational board. For the
                        Polytechnic Diploma, candidates should have passed Class 10 (matriculation) with Science &
                        Mathematics. Lateral entry options are also available for 10+2 Science or ITI graduates.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq2">
                <label class="faq-trigger" for="faq2">Is the Bihar Student Credit Card (MNSSBY) scheme accepted?</label>
                <div class="faq-content">
                    <p>Yes, RMIMT proudly accepts the Bihar Student Credit Card (BSCC) scheme. Our team provides
                        complete documentation, including bona-fide certificates and fee structures, to help students
                        successfully apply for government-backed educational financing without any hassle.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq3">
                <label class="faq-trigger" for="faq3">Does RMIMT provide hostel accommodation?</label>
                <div class="faq-content">
                    <p>Absolutely! We provide fully-equipped, separate hostel facilities for boys and girls inside/near
                        our campus. The hostel fees include healthy nutritious meals, high-speed Wi-Fi, 24/7 security,
                        power backup, and indoor games facilities.</p>
                </div>
            </div>

            <div class="faq-item">
                <input type="checkbox" id="faq4">
                <label class="faq-trigger" for="faq4">What kind of placement support is offered to students?</label>
                <div class="faq-content">
                    <p>RMIMT has a dedicated Training and Placement Cell that runs rigorous training modules in
                        communication, mock interviews, and technical skills. We maintain active partnerships with
                        premium brands like TCS, Toyota, ICICI Bank, Tata Motors, and Axis Bank, organizing frequent
                        campus placement drives.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section"
    style="position: relative; overflow: hidden; padding: 6rem 0; background: linear-gradient(135deg, var(--primary), #0d285c); color: var(--white);">
    <!-- Ambient light effects inside section background -->
    <div
        style="position: absolute; width: 300px; height: 300px; background: var(--secondary); opacity: 0.1; border-radius: 50%; top: -50px; left: -50px; filter: blur(70px); pointer-events: none;">
    </div>
    <div
        style="position: absolute; width: 300px; height: 300px; background: var(--primary-light); opacity: 0.2; border-radius: 50%; bottom: -50px; right: -50px; filter: blur(80px); pointer-events: none;">
    </div>

    <div class="container grid grid-2" style="align-items: center; position: relative; z-index: 2; gap: 3rem;">
        <div style="text-align: left;">
            <span class="badge badge-warning"
                style="font-size: 0.85rem; padding: 0.5rem 1rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.5rem; display: inline-block;">Admissions
                Open</span>
            <h2
                style="color: var(--white); font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; line-height: 1.2; margin-bottom: 1.5rem; text-align: left;">
                Shape Your Future in Tech &amp; Management</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; opacity: 0.9; margin-bottom: 2rem;">
                Secure your seat in Bihar's newest premier institute. Be part of the prestigious **Founding Batch** and
                enjoy world-class infrastructure, high-tech computing labs, and direct MNC placements.
            </p>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="apply.php" class="btn btn-secondary"
                    style="font-size: 1.1rem; padding: 1rem 2rem; box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);">
                    Apply Online Now &rarr;
                </a>
                <a href="contact.php" class="btn"
                    style="background: rgba(255,255,255,0.1); color: var(--white); border: 1.5px solid rgba(255,255,255,0.3); font-size: 1.1rem; padding: 1rem 2rem; backdrop-filter: blur(5px);">
                    Enquire Online
                </a>
            </div>
        </div>
        <div>
            <!-- Glassmorphic Key Highlights card on right side of CTA -->
            <div class="glass-card"
                style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.15); color: var(--white); padding: 3rem 2.5rem; box-shadow: 0 20px 40px rgba(0,0,0,0.2); text-align: left;">
                <h3
                    style="color: var(--white); font-size: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 0.75rem; text-align: left;">
                    Batch Privileges</h3>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.25rem; font-size: 1.05rem;">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="var(--secondary)" stroke-width="3.5"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Bihar Student Credit Card (BSCC) Accepted</span>
                    </li>
                    <li
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.25rem; font-size: 1.05rem;">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="var(--secondary)" stroke-width="3.5"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Free Transport Facility (Up to 25 KM Radius)</span>
                    </li>
                    <li
                        style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.25rem; font-size: 1.05rem;">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="var(--secondary)" stroke-width="3.5"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>100% Placement Assistance with Elite MNCs</span>
                    </li>
                    <li style="display: flex; align-items: center; gap: 12px; font-size: 1.05rem;">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="var(--secondary)" stroke-width="3.5"
                            fill="none" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Free Academic Study Kit on Admission</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>