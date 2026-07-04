<?php
require_once 'includes/config.php';

$message = '';
$messageType = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = sanitize($_POST['student_name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $course = sanitize($_POST['course_interested']);
    $msg = sanitize($_POST['message']);

    $sql = "INSERT INTO enquiries (student_name, phone, email, course_interested, message) 
            VALUES (:name, :phone, :email, :course, :message)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $student_name,
            ':phone' => $phone,
            ':email' => $email,
            ':course' => $course,
            ':message' => $msg
        ]);

        $message = "Thank you for your enquiry. Our admission counselor will contact you shortly.";
        $messageType = "success";
    } catch (PDOException $e) {
        $message = "Error submitting enquiry. Please try again.";
        $messageType = "danger";
    }
}
?>
<?php 
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(135deg, var(--secondary), var(--accent));
        color: white;
        padding: 4rem 0;
        text-align: center;
    }
    .form-container {
        max-width: 600px;
        margin: -3rem auto 3rem auto;
        position: relative;
        z-index: 10;
    }
    .alert {
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-bottom: 1.5rem;
    }
    .alert-success { background: #d1fae5; color: var(--success); border: 1px solid #a7f3d0; }
    .alert-danger { background: #fee2e2; color: var(--danger); border: 1px solid #fecaca; }
</style>';
include 'includes/header.php'; 
?>



    <div class="page-header">
        <div class="container">
            <h1>Admission Enquiry</h1>
            <p>Have questions? We're here to help.</p>
        </div>
    </div>

    <div class="container form-container">
        <div class="glass-card">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="enquiry.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="student_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">Course Interested In *</label>
                    <select name="course_interested" class="form-control" required>
                        <option value="">Select Course</option>
                        <option value="BBA">BBA</option>
                        <option value="BCA">BCA</option>
                        <option value="Polytechnic">Polytechnic (Diploma)</option>
                        <option value="Other">Other / Not Sure</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Your Message / Question</label>
                    <textarea name="message" class="form-control" rows="4"></textarea>
                </div>

                <div class="text-center mt-2">
                    <button type="submit" class="btn btn-secondary" style="font-size: 1.1rem; width: 100%;">Submit
                        Enquiry</button>
                </div>
            </form>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>