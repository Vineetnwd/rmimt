<?php
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(rgba(10, 50, 123, 0.9), rgba(15, 23, 42, 0.9)), url("https://images.unsplash.com/photo-1423662055905-ec3d1252676d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80") center/cover;
        color: white;
        padding: 5rem 0;
        text-align: center;
    }
    .content-section { padding: 4rem 0; background: var(--white); }
    .contact-card {
        background: var(--bg-light);
        border: 1px solid #e2e8f0;
        border-radius: var(--border-radius-lg);
        padding: 2rem;
        text-align: center;
        transition: var(--transition);
    }
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(10, 50, 123, 0.05);
        border-color: var(--primary-light);
    }
    .contact-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }
</style>';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; margin-bottom: 1rem; text-transform: uppercase;">Reach
            Us</h4>
        <h1>Contact Us</h1>
        <p>Get in touch with our admissions or administrative office</p>
    </div>
</div>

<div class="content-section">
    <div class="container">
        <div class="grid grid-3 text-center mb-2">
            <div class="contact-card">
                <div class="contact-icon">📞</div>
                <h3 class="mb-1">Call Helpline</h3>
                <p style="color: var(--text-dark); font-weight: 600; font-size: 1.1rem;"><?php echo SITE_PHONE; ?></p>
                <p class="text-muted" style="font-size: 0.9rem;">Available 9:00 AM - 6:00 PM (Mon-Sat)</p>
            </div>

            <div class="contact-card">
                <div class="contact-icon">✉️</div>
                <h3 class="mb-1">Email Support</h3>
                <p style="color: var(--text-dark); font-weight: 600; font-size: 1.1rem;"><?php echo SITE_EMAIL; ?></p>
                <p class="text-muted" style="font-size: 0.9rem;">Expect a response within 24 hours.</p>
            </div>

            <div class="contact-card">
                <div class="contact-icon">📍</div>
                <h3 class="mb-1">Campus Address</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;"><?php echo SITE_ADDRESS; ?>
                </p>
            </div>
        </div>

        <div class="grid grid-2 mt-2" style="margin-top: 4rem; gap: 3rem;">
            <!-- Simple clean Contact Form -->
            <div class="glass-card" style="padding: 3rem;">
                <h2 class="mb-1" style="color: var(--primary);">Quick Message Form</h2>
                <p class="text-muted mb-2">Have a question? Send us a quick note and our support team will connect with
                    you.</p>

                <form action="enquiry.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="Enter your full name">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Number</label>
                        <input type="tel" class="form-control" name="phone" required placeholder="Enter mobile number">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Message Details</label>
                        <textarea class="form-control" name="message" rows="4" required
                            placeholder="Describe your questions or requirements..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Message</button>
                </form>
            </div>

            <!-- Stylized Interactive Visiting Card -->
            <div>
                <h2 class="mb-1" style="color: var(--primary);">Campus Location Map</h2>
                <p class="text-muted mb-2">Visit our main campus in Bishambhrapur, Manjhagarh, Gopalganj, Bihar.</p>

                <!-- Interactive Live Google Map -->
                <div
                    style="border: 1px solid #cbd5e1; height: 550px; border-radius: var(--border-radius-lg); overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3575.4875989661446!2d84.48000377533972!3d26.343086684337973!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39931d002f1f30e1%3A0x6739cfa04c4a7e7e!2sR%20M%20Institute%20of%20Management%20and%20Technology%20Gopalganj!5e0!3m2!1sen!2sin!4v1779703055791!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>