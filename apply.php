<?php
require_once 'includes/config.php';

$message = ''; $msgType = '';

// Get current academic session
$currentSession = $pdo->query("SELECT * FROM academic_sessions WHERE is_current = 1 LIMIT 1")->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect all fields
    $session_id            = $currentSession['id'] ?? null;
    $student_name          = sanitize($_POST['student_name']);
    $dob                   = sanitize($_POST['dob']);
    $gender                = sanitize($_POST['gender']);
    $blood_group           = sanitize($_POST['blood_group']);
    $religion              = sanitize($_POST['religion']);
    $category              = sanitize($_POST['category']);
    $nationality           = sanitize($_POST['nationality'] ?: 'Indian');
    $phone                 = sanitize($_POST['phone']);
    $alt_phone             = sanitize($_POST['alt_phone']);
    $email                 = sanitize($_POST['email']);
    $address               = sanitize($_POST['address']);
    $city                  = sanitize($_POST['city']);
    $state                 = sanitize($_POST['state']);
    $pincode               = sanitize($_POST['pincode']);
    $father_name           = sanitize($_POST['father_name']);
    $father_occupation     = sanitize($_POST['father_occupation']);
    $father_phone          = sanitize($_POST['father_phone']);
    $mother_name           = sanitize($_POST['mother_name']);
    $mother_occupation     = sanitize($_POST['mother_occupation']);
    $mother_phone          = sanitize($_POST['mother_phone']);
    $guardian_name         = sanitize($_POST['guardian_name']);
    $guardian_relation     = sanitize($_POST['guardian_relation']);
    $annual_income         = floatval($_POST['annual_income'] ?: 0);
    $course                = sanitize($_POST['course']);
    $previous_qualification= sanitize($_POST['previous_qualification']);
    $board_university      = sanitize($_POST['board_university']);
    $passing_year          = sanitize($_POST['passing_year']);
    $marks_percentage      = floatval($_POST['marks_percentage'] ?: 0);
    $subjects              = sanitize($_POST['subjects']);

    $application_number = 'RMIMT' . date('Y') . strtoupper(substr(md5(uniqid()), 0, 6));

    // Handle photo upload
    $photo_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['photo']['size'] <= 2097152) { // max 2MB
            $photoName = 'photo_' . $application_number . '.' . $ext;
            $uploadPath = 'assets/uploads/photos/' . $photoName;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
                $photo_path = $uploadPath;
            }
        }
    }

    $sql = "INSERT INTO admissions (
        application_number, session_id,
        student_name, dob, gender, blood_group, religion, category, nationality,
        phone, alt_phone, email, address, city, state, pincode,
        father_name, father_occupation, father_phone,
        mother_name, mother_occupation, mother_phone,
        guardian_name, guardian_relation, annual_income,
        course, previous_qualification, board_university, passing_year, marks_percentage, subjects, photo_path
    ) VALUES (
        :app_num, :session_id,
        :name, :dob, :gender, :blood_group, :religion, :category, :nationality,
        :phone, :alt_phone, :email, :address, :city, :state, :pincode,
        :father_name, :father_occ, :father_phone,
        :mother_name, :mother_occ, :mother_phone,
        :guardian_name, :guardian_rel, :annual_income,
        :course, :prev_qual, :board, :passing_year, :marks, :subjects, :photo_path
    )";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':app_num'       => $application_number,
            ':session_id'    => $session_id,
            ':name'          => $student_name,
            ':dob'           => $dob,
            ':gender'        => $gender,
            ':blood_group'   => $blood_group,
            ':religion'      => $religion,
            ':category'      => $category,
            ':nationality'   => $nationality,
            ':phone'         => $phone,
            ':alt_phone'     => $alt_phone,
            ':email'         => $email,
            ':address'       => $address,
            ':city'          => $city,
            ':state'         => $state,
            ':pincode'       => $pincode,
            ':father_name'   => $father_name,
            ':father_occ'    => $father_occupation,
            ':father_phone'  => $father_phone,
            ':mother_name'   => $mother_name,
            ':mother_occ'    => $mother_occupation,
            ':mother_phone'  => $mother_phone,
            ':guardian_name' => $guardian_name,
            ':guardian_rel'  => $guardian_relation,
            ':annual_income' => $annual_income,
            ':course'        => $course,
            ':prev_qual'     => $previous_qualification,
            ':board'         => $board_university,
            ':passing_year'  => $passing_year ?: null,
            ':marks'         => $marks_percentage,
            ':subjects'      => $subjects,
            ':photo_path'    => $photo_path,
        ]);
        $message  = "✅ Application submitted! Your Application No: <strong>$application_number</strong>. Save this for future reference.<br><br><a href='print_application.php?app=$application_number' target='_blank' class='btn btn-secondary' style='margin-top: 0.5rem; text-decoration: none;'>🖨 Print Application Form</a>";
        $msgType  = 'success';
    } catch (PDOException $e) {
        $message  = "Error submitting application. Please try again.";
        $msgType  = 'danger';
    }
}

$sessionName = $currentSession['session_name'] ?? date('Y') . '-' . (date('Y') + 1);
?>
<?php
$extra_css = '
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white; padding: 4rem 0; text-align: center;
    }
    .form-container { max-width: 960px; margin: -3rem auto 3rem; position: relative; z-index: 10; }
    .section-heading {
        font-size: 1rem; font-weight: 700; color: var(--primary);
        border-left: 4px solid var(--secondary); padding-left: 0.75rem;
        margin: 2rem 0 1rem;
    }
    .alert { padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1.5rem; font-weight: 500; }
    .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert-danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .form-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    .form-row.col3 { grid-template-columns: repeat(3, 1fr); }
    .form-row.col4 { grid-template-columns: repeat(4, 1fr); }
    @media(max-width:640px) { .form-row, .form-row.col3, .form-row.col4 { grid-template-columns: 1fr; } }
    .checkbox-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; }
    .checkbox-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; }
</style>';
include 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h4 style="color: var(--secondary); letter-spacing: 2px; text-transform: uppercase; margin-bottom: 0.5rem;">Session <?php echo $sessionName; ?></h4>
        <h1>Online Admission Application</h1>
        <p>Fill in the form below carefully. All fields marked * are mandatory.</p>
    </div>
</div>

<div class="container form-container">
    <div class="glass-card">
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="apply.php" method="POST" enctype="multipart/form-data" novalidate>

            <!-- ── PERSONAL ── -->
            <div class="section-heading">👤 Personal Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Full Name (as per certificate) *</label>
                    <input type="text" name="student_name" class="form-control" required placeholder="e.g. Rahul Kumar Singh">
                </div>
                <div class="form-group">
                    <label class="form-label">Date of Birth *</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>
            </div>
            <div class="form-row col4">
                <div class="form-group">
                    <label class="form-label">Gender *</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Blood Group</label>
                    <select name="blood_group" class="form-control">
                        <option value="">Unknown</option>
                        <option>A+</option><option>A-</option>
                        <option>B+</option><option>B-</option>
                        <option>AB+</option><option>AB-</option>
                        <option>O+</option><option>O-</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="general">General</option>
                        <option value="obc">OBC</option>
                        <option value="sc">SC</option>
                        <option value="st">ST</option>
                        <option value="ews">EWS</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nationality</label>
                    <input type="text" name="nationality" class="form-control" value="Indian">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" class="form-control" placeholder="e.g. Hindu">
                </div>
            </div>

            <!-- ── CONTACT ── -->
            <div class="section-heading">📞 Contact Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Mobile Number *</label>
                    <input type="tel" name="phone" class="form-control" required placeholder="+91-XXXXXXXXXX">
                </div>
                <div class="form-group">
                    <label class="form-label">Alternate Mobile</label>
                    <input type="tel" name="alt_phone" class="form-control" placeholder="+91-XXXXXXXXXX">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="student@example.com">
            </div>
            <div class="form-group">
                <label class="form-label">Full Residential Address *</label>
                <textarea name="address" class="form-control" rows="2" required placeholder="House No., Street, Village/Mohalla..."></textarea>
            </div>
            <div class="form-row col3">
                <div class="form-group">
                    <label class="form-label">City / Town *</label>
                    <input type="text" name="city" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">State *</label>
                    <input type="text" name="state" class="form-control" value="Bihar" required>
                </div>
                <div class="form-group">
                    <label class="form-label">PIN Code *</label>
                    <input type="text" name="pincode" class="form-control" maxlength="6" required>
                </div>
            </div>

            <!-- ── PARENT / GUARDIAN ── -->
            <div class="section-heading">👨‍👩‍👦 Parent / Guardian Information</div>
            <div class="form-row col3">
                <div class="form-group">
                    <label class="form-label">Father's Name *</label>
                    <input type="text" name="father_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Father's Occupation</label>
                    <input type="text" name="father_occupation" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Father's Phone *</label>
                    <input type="tel" name="father_phone" class="form-control" required>
                </div>
            </div>
            <div class="form-row col3">
                <div class="form-group">
                    <label class="form-label">Mother's Name *</label>
                    <input type="text" name="mother_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Mother's Occupation</label>
                    <input type="text" name="mother_occupation" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Mother's Phone</label>
                    <input type="tel" name="mother_phone" class="form-control">
                </div>
            </div>
            <div class="form-row col3">
                <div class="form-group">
                    <label class="form-label">Guardian Name (if different)</label>
                    <input type="text" name="guardian_name" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Guardian Relation</label>
                    <input type="text" name="guardian_relation" class="form-control" placeholder="e.g. Uncle">
                </div>
                <div class="form-group">
                    <label class="form-label">Annual Family Income (₹)</label>
                    <input type="number" name="annual_income" class="form-control" placeholder="e.g. 250000">
                </div>
            </div>

            <!-- ── ACADEMIC ── -->
            <div class="section-heading">🎓 Academic Details</div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Course Applying For *</label>
                    <select name="course" class="form-control" required>
                        <option value="">— Select Course —</option>
                        <optgroup label="Management">
                            <option value="BBA (AKU Patna)">BBA – Bachelor of Business Administration (3 Yrs)</option>
                        </optgroup>
                        <optgroup label="Computer Applications">
                            <option value="BCA (AKU Patna)">BCA – Bachelor of Computer Applications (3 Yrs)</option>
                        </optgroup>
                        <optgroup label="Polytechnic Diploma">
                            <option value="Polytechnic Diploma - Civil Engineering">Diploma – Civil Engineering</option>
                            <option value="Polytechnic Diploma - Computer Science">Diploma – Computer Science &amp; Engineering</option>
                            <option value="Polytechnic Diploma - Mechanical Engineering">Diploma – Mechanical Engineering</option>
                            <option value="Polytechnic Diploma - Electrical Engineering">Diploma – Electrical Engineering</option>
                            <option value="Polytechnic Diploma - AI &amp; ML">Diploma – AI &amp; Machine Learning</option>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Previous Qualification *</label>
                    <select name="previous_qualification" class="form-control" required>
                        <option value="">Select</option>
                        <option value="10th (Matric)">10th / Matric</option>
                        <option value="12th (Intermediate)">12th / Intermediate</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Graduation">Graduation (B.A/B.Sc/B.Com)</option>
                    </select>
                </div>
            </div>
            <div class="form-row col3">
                <div class="form-group">
                    <label class="form-label">Board / University</label>
                    <input type="text" name="board_university" class="form-control" placeholder="e.g. BSEB Patna">
                </div>
                <div class="form-group">
                    <label class="form-label">Year of Passing</label>
                    <input type="number" name="passing_year" class="form-control" min="2000" max="<?php echo date('Y'); ?>" placeholder="e.g. 2024">
                </div>
                <div class="form-group">
                    <label class="form-label">Marks / Percentage *</label>
                    <input type="number" step="0.01" min="0" max="100" name="marks_percentage" class="form-control" required placeholder="e.g. 68.5">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Subjects Studied</label>
                <input type="text" name="subjects" class="form-control" placeholder="e.g. Physics, Chemistry, Maths">
            </div>

            <!-- ── PHOTO ── -->
            <div class="section-heading">📷 Passport Size Photograph</div>
            <div style="display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <div class="form-group">
                        <label class="form-label">Upload Your Photo *</label>
                        <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png" class="form-control" style="padding: 0.5rem;" onchange="previewPhoto(this)">
                        <small style="color: #64748b; font-size: 0.8rem; display: block; margin-top: 0.3rem;">JPG or PNG only. Max 2MB. White background preferred.</small>
                    </div>
                    <ul style="font-size: 0.82rem; color: #64748b; padding-left: 1.2rem; margin-top: 0.5rem;">
                        <li>Should be a recent passport-size photo</li>
                        <li>Clear face, front-facing, light background</li>
                        <li>Minimum size: 200×200 pixels</li>
                    </ul>
                </div>
                <div style="text-align: center;">
                    <div id="photoPreview" style="width: 130px; height: 160px; border: 2px dashed #cbd5e1; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #f8fafc;">
                        <span style="font-size: 2.5rem; color: #94a3b8;">👤</span>
                    </div>
                    <small style="color: #94a3b8; font-size: 0.75rem; display: block; margin-top: 0.5rem;">Photo Preview</small>
                </div>
            </div>

            <!-- ── SUBMIT ── -->
            <div style="text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;">
                    By submitting this form you confirm all details provided are accurate and complete.
                </p>
                <button type="submit" class="btn btn-primary" style="font-size: 1rem; padding: 0.9rem 3rem;">
                    🚀 Submit Application
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.size > 2097152) {
            alert('Photo size must be under 2MB.');
            input.value = '';
            preview.innerHTML = '<span style="font-size:2.5rem;color:#94a3b8;">👤</span>';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">';
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
