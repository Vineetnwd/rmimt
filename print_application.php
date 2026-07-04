<?php
require_once 'includes/config.php';

$app = null;

if (isset($_GET['id'])) {
    if (!isAdminLoggedIn()) {
        header("Location: admin/login.php");
        exit;
    }
    $stmt = $pdo->prepare("SELECT a.*, s.session_name FROM admissions a LEFT JOIN academic_sessions s ON a.session_id = s.id WHERE a.id = ?");
    $stmt->execute([intval($_GET['id'])]);
    $app = $stmt->fetch();
} elseif (isset($_GET['app'])) {
    $stmt = $pdo->prepare("SELECT a.*, s.session_name FROM admissions a LEFT JOIN academic_sessions s ON a.session_id = s.id WHERE a.application_number = ?");
    $stmt->execute([sanitize($_GET['app'])]);
    $app = $stmt->fetch();
}

if (!$app) {
    die("<div style='text-align:center; margin-top:5rem; font-family:sans-serif;'><h2>Application not found or unauthorized access.</h2><a href='index.php'>Go to Home Page</a></div>");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Application - <?php echo htmlspecialchars($app['application_number']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0A327B;
            --text-dark: #1e293b;
            --border-color: #cbd5e1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
            background-color: #f1f5f9;
            line-height: 1.5;
            padding: 2rem 0;
        }

        .no-print-bar {
            max-width: 800px;
            margin: 0 auto 1.5rem auto;
            background: #fff;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }

        .btn-outline:hover {
            background-color: #f8fafc;
        }

        /* Print sheet layout */
        .print-sheet {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 3rem;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        /* Institute Header */
        .header-container {
            display: flex;
            align-items: center;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
        }

        .logo-box {
            margin-right: 1.5rem;
        }

        .logo-box img {
            height: 75px;
            width: auto;
        }

        .header-text h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }

        .header-text p {
            font-size: 0.82rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Title block */
        .title-block {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .title-block h2 {
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #0f172a;
            border: 1px solid var(--border-color);
            display: inline-block;
            padding: 0.4rem 1.5rem;
            background: #f8fafc;
        }

        .session-tag {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary);
            margin-top: 0.5rem;
        }

        /* Details layout block */
        .flex-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            gap: 2rem;
        }

        .meta-details {
            flex: 1;
        }

        .meta-row {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .meta-row strong {
            font-weight: 600;
            color: #334155;
        }

        .photo-box {
            width: 120px;
            height: 150px;
            border: 2px solid var(--border-color);
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            flex-shrink: 0;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-box span {
            font-size: 3rem;
            color: #94a3b8;
        }

        /* Form sections */
        .section-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f1f5f9;
            padding: 0.3rem 0.75rem;
            border-left: 4px solid var(--primary);
            margin: 1.5rem 0 1rem 0;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            border-top: 1px solid var(--border-color);
            border-left: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .data-item {
            border-right: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 0.6rem 0.8rem;
            display: flex;
            font-size: 0.9rem;
        }

        .data-item.full-width {
            grid-column: span 2;
        }

        .data-label {
            font-weight: 600;
            color: #475569;
            width: 160px;
            flex-shrink: 0;
        }

        .data-value {
            color: #0f172a;
            word-break: break-word;
        }

        /* Declaration Section */
        .declaration-box {
            margin-top: 2rem;
            border: 1px solid var(--border-color);
            padding: 1.25rem;
            border-radius: 6px;
            background: #fafafb;
            font-size: 0.82rem;
            color: #475569;
            text-align: justify;
        }

        .declaration-box h4 {
            font-size: 0.9rem;
            color: #0f172a;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        /* Signature block */
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 4.5rem;
            padding: 0 1rem;
        }

        .signature-line {
            width: 200px;
            border-top: 1px solid #475569;
            text-align: center;
            font-size: 0.82rem;
            font-weight: 600;
            color: #475569;
            padding-top: 0.5rem;
        }

        /* Mobile Responsive adjustments */
        @media (max-width: 768px) {
            body {
                padding: 1rem 0.5rem;
            }

            .no-print-bar {
                flex-direction: column;
                gap: 1.25rem;
                text-align: center;
                padding: 1.25rem 1rem;
                width: calc(100% - 1rem);
                margin: 0 auto 1.5rem auto;
            }

            .no-print-bar>div:last-child {
                display: flex !important;
                flex-direction: column;
                width: 100%;
                gap: 0.5rem;
            }

            .no-print-bar .btn {
                width: 100%;
                justify-content: center;
                padding: 0.75rem 1.2rem;
            }

            .print-sheet {
                padding: 1.5rem 1rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
                width: calc(100% - 1rem);
                margin: 0 auto;
            }

            .header-container {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 1rem;
                padding-bottom: 1.25rem;
                margin-bottom: 1.5rem;
            }

            .logo-box {
                margin-right: 0;
            }

            .logo-box img {
                height: 65px;
            }

            .header-text h1 {
                font-size: 1.15rem;
                word-wrap: break-word;
                overflow-wrap: break-word;
            }

            .header-text p {
                line-height: 1.4;
                font-size: 0.78rem;
            }

            .flex-container {
                flex-direction: column-reverse;
                align-items: center;
                gap: 1.5rem;
            }

            .meta-details {
                width: 100%;
                text-align: center;
            }

            .photo-box {
                width: 110px;
                height: 135px;
            }

            .data-grid {
                grid-template-columns: 1fr;
            }

            .data-item {
                flex-direction: column;
                gap: 0.25rem;
                padding: 0.5rem 0.75rem;
            }

            .data-item.full-width {
                grid-column: span 1;
            }

            .data-label {
                width: auto;
                font-size: 0.8rem;
                color: #64748b;
            }

            .data-value {
                font-size: 0.95rem;
                font-weight: 500;
            }

            .signature-container {
                flex-direction: column;
                align-items: center;
                gap: 2.5rem;
                margin-top: 3.5rem;
            }

            .signature-line {
                width: 100%;
                max-width: 220px;
            }
        }

        /* Print Specifics */
        @media print {
            body {
                background-color: #fff;
                padding: 0;
            }

            .no-print-bar {
                display: none;
            }

            .print-sheet {
                box-shadow: none;
                padding: 0;
                border-radius: 0;
                max-width: 100%;
            }

            .data-grid {
                border-color: #94a3b8;
            }

            .data-item {
                border-color: #94a3b8;
            }

            .declaration-box {
                border-color: #94a3b8;
            }
        }
    </style>
</head>

<body>

    <!-- Utility Bar (hidden during print) -->
    <div class="no-print-bar">
        <div>
            <h3 style="font-size:1.1rem; font-weight:700;">Admission Application Form</h3>
            <p style="font-size:0.78rem; color:#64748b;">Ready to print or save as PDF</p>
        </div>
        <div style="display:flex; gap:0.5rem;">
            <?php
            $pdfUrl = isAdminLoggedIn()
                ? "admin/application_pdf.php?id=" . $app['id']
                : "admin/application_pdf.php?app=" . $app['application_number'];
            ?>
            <a href="<?php echo $pdfUrl; ?>" class="btn btn-primary" style="background-color: #e67e22;">Download PDF</a>
            <button onclick="window.print()" class="btn btn-primary">🖨 Print Application</button>
            <?php if (isAdminLoggedIn()): ?>
                <a href="admin/admissions.php" class="btn btn-outline">← Back to Admissions</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-outline">← Go to Home</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Printable Content Sheet -->
    <div class="print-sheet">

        <!-- Header -->
        <div class="header-container">
            <div class="logo-box">
                <img src="assets/images/rmimt_logo.png" alt="RMIMT Logo">
            </div>
            <div class="header-text">
                <h1><?php echo SITE_NAME; ?></h1>
                <p><?php echo SITE_ADDRESS; ?></p>
                <p>Helpline: <?php echo SITE_PHONE; ?> &nbsp;|&nbsp; Email: <?php echo SITE_EMAIL; ?> &nbsp;|&nbsp; Web:
                    <?php echo SITE_WEBSITE; ?></p>
            </div>
        </div>

        <!-- Title Block -->
        <div class="title-block">
            <h2>Admission Application Form</h2>
            <div class="session-tag">Academic Session: <?php echo htmlspecialchars($app['session_name'] ?? 'N/A'); ?>
            </div>
        </div>

        <!-- Meta/Photo Block -->
        <div class="flex-container">
            <div class="meta-details">
                <div class="meta-row"><strong>Application No:</strong>
                    <?php echo htmlspecialchars($app['application_number']); ?></div>
                <div class="meta-row"><strong>Submission Date:</strong>
                    <?php echo date('d M Y, h:i A', strtotime($app['created_at'])); ?></div>
                <div class="meta-row"><strong>Status:</strong> <span
                        style="text-transform:uppercase; font-weight:700; color:<?php echo $app['status'] == 'confirmed' ? 'green' : ($app['status'] == 'pending' ? '#d97706' : 'red'); ?>"><?php echo htmlspecialchars($app['status']); ?></span>
                </div>
            </div>
            <div class="photo-box">
                <?php if (!empty($app['photo_path'])): ?>
                    <img src="<?php echo htmlspecialchars($app['photo_path']); ?>" alt="Student Photo">
                <?php else: ?>
                    <span>👤</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- SECTION 1: COURSE DETAILS -->
        <div class="section-title">Applied Course</div>
        <div class="data-grid">
            <div class="data-item full-width">
                <span class="data-label">Course Applied For</span>
                <span class="data-value"
                    style="font-weight:700; color:var(--primary);"><?php echo htmlspecialchars($app['course']); ?></span>
            </div>
        </div>

        <!-- SECTION 2: PERSONAL INFORMATION -->
        <div class="section-title">Personal Information</div>
        <div class="data-grid">
            <div class="data-item">
                <span class="data-label">Candidate Name</span>
                <span class="data-value"
                    style="text-transform:uppercase; font-weight:600;"><?php echo htmlspecialchars($app['student_name']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Date of Birth</span>
                <span class="data-value"><?php echo date('d-m-Y', strtotime($app['dob'])); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Gender</span>
                <span class="data-value"
                    style="text-transform:capitalize;"><?php echo htmlspecialchars($app['gender']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Blood Group</span>
                <span class="data-value"><?php echo htmlspecialchars($app['blood_group'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Category</span>
                <span class="data-value"
                    style="text-transform:uppercase;"><?php echo htmlspecialchars($app['category']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Nationality</span>
                <span class="data-value"><?php echo htmlspecialchars($app['nationality']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Religion</span>
                <span class="data-value"><?php echo htmlspecialchars($app['religion'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Email Address</span>
                <span class="data-value"><?php echo htmlspecialchars($app['email'] ?: 'N/A'); ?></span>
            </div>
        </div>

        <!-- SECTION 3: PARENT / GUARDIAN DETAILS -->
        <div class="section-title">Parent / Guardian Information</div>
        <div class="data-grid">
            <div class="data-item">
                <span class="data-label">Father's Name</span>
                <span class="data-value"><?php echo htmlspecialchars($app['father_name']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Father's Phone</span>
                <span class="data-value"><?php echo htmlspecialchars($app['father_phone']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Father's Occupation</span>
                <span class="data-value"><?php echo htmlspecialchars($app['father_occupation'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Mother's Name</span>
                <span class="data-value"><?php echo htmlspecialchars($app['mother_name']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Mother's Phone</span>
                <span class="data-value"><?php echo htmlspecialchars($app['mother_phone'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Mother's Occupation</span>
                <span class="data-value"><?php echo htmlspecialchars($app['mother_occupation'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Guardian Name</span>
                <span class="data-value"><?php echo htmlspecialchars($app['guardian_name'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Guardian Relation</span>
                <span class="data-value"><?php echo htmlspecialchars($app['guardian_relation'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item full-width">
                <span class="data-label">Annual Family Income</span>
                <span
                    class="data-value"><?php echo $app['annual_income'] ? '₹' . number_format($app['annual_income'], 2) : 'N/A'; ?></span>
            </div>
        </div>

        <!-- SECTION 4: CONTACT & RESIDENTIAL ADDRESS -->
        <div class="section-title">Contact & Residential Details</div>
        <div class="data-grid">
            <div class="data-item">
                <span class="data-label">Primary Mobile No.</span>
                <span class="data-value"><?php echo htmlspecialchars($app['phone']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Alternate Mobile No.</span>
                <span class="data-value"><?php echo htmlspecialchars($app['alt_phone'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item full-width">
                <span class="data-label">Correspondence Address</span>
                <span
                    class="data-value"><?php echo htmlspecialchars($app['address']) . ', ' . htmlspecialchars($app['city']) . ', ' . htmlspecialchars($app['state']) . ' - ' . htmlspecialchars($app['pincode']); ?></span>
            </div>
        </div>

        <!-- SECTION 5: ACADEMIC DETAILS -->
        <div class="section-title">Academic Qualifications</div>
        <div class="data-grid">
            <div class="data-item">
                <span class="data-label">Qualifying Exam</span>
                <span class="data-value"><?php echo htmlspecialchars($app['previous_qualification']); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Board / University</span>
                <span class="data-value"><?php echo htmlspecialchars($app['board_university'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Passing Year</span>
                <span class="data-value"><?php echo htmlspecialchars($app['passing_year'] ?: 'N/A'); ?></span>
            </div>
            <div class="data-item">
                <span class="data-label">Marks Percentage</span>
                <span
                    class="data-value"><?php echo $app['marks_percentage'] ? htmlspecialchars($app['marks_percentage']) . '%' : 'N/A'; ?></span>
            </div>
            <div class="data-item full-width">
                <span class="data-label">Subjects Studied</span>
                <span class="data-value"><?php echo htmlspecialchars($app['subjects'] ?: 'N/A'); ?></span>
            </div>
        </div>

        <!-- Declaration -->
        <div class="declaration-box">
            <h4>Declaration by the Applicant</h4>
            <p>I hereby declare that all the information provided in this application form is true, complete, and
                correct to the best of my knowledge and belief. I understand that in the event of any information being
                found false or incorrect at any stage, my admission application/enrollment is liable to be
                cancelled/terminated without any notice or compensation.</p>
        </div>

        <!-- Signatures -->
        <div class="signature-container">
            <div class="signature-line">Signature of the Applicant</div>
            <div class="signature-line">Signature of Parent / Guardian</div>
        </div>

    </div>

</body>

</html>