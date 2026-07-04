<?php
require_once '../includes/config.php';

$app = null;

if (isset($_GET['id'])) {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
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
    die("Application not found or unauthorized access.");
}

require_once '../includes/fpdf/fpdf.php';

class ApplicationPDF extends FPDF {
    function Header() {
        // Logo Image
        // Path is relative to script (admin/application_pdf.php), so ../assets/images/rmimt_logo.png
        $this->Image('../assets/images/rmimt_logo.png', 15, 10, 22); // 22mm width, placed at x=15, y=10
        
        // Header Text on the right of the logo
        $this->SetXY(40, 10);
        $this->SetFont('Helvetica', 'B', 14);
        $this->SetTextColor(10, 50, 123);
        $this->Cell(0, 6, 'R M INSTITUTE OF MANAGEMENT & TECHNOLOGY', 0, 1, 'L');
        
        $this->SetX(40);
        $this->SetFont('Helvetica', '', 8);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 4, 'Bishambhrapur, Manjhagarh, Gopalganj, Bihar - 841427', 0, 1, 'L');
        
        $this->SetX(40);
        $this->Cell(0, 4, 'Helpline: +91-9608918184 | Email: rmpc.gopalganj@gmail.com | Web: rmimt.org', 0, 1, 'L');
        
        // Horizontal Line
        $this->SetDrawColor(10, 50, 123);
        $this->SetLineWidth(0.5);
        $this->Line(15, 27, 195, 27);
        $this->SetY(29);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Helvetica', 'I', 8);
        $this->SetTextColor(148, 163, 184); // #94a3b8
        $this->Cell(0, 4, 'Page ' . $this->PageNo() . ' | RMIMT Official Student Admission Portal', 0, 0, 'C');
    }

    function SectionTitle($title) {
        $this->Ln(4);
        $this->SetFillColor(241, 245, 249);
        $this->SetTextColor(10, 50, 123);
        $this->SetFont('Helvetica', 'B', 10);
        $this->Cell(0, 7, '  ' . strtoupper($title), 0, 1, 'L', true);
        $this->Ln(2);
    }

    function DataRow($label1, $val1, $label2='', $val2='') {
        $this->SetFont('Helvetica', 'B', 9);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(35, 6, $label1, 0, 0);
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(30, 41, 59);
        $this->Cell(55, 6, $val1 ? $val1 : 'N/A', 0, 0);

        if ($label2) {
            $this->SetFont('Helvetica', 'B', 9);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(35, 6, $label2, 0, 0);
            $this->SetFont('Helvetica', '', 9);
            $this->SetTextColor(30, 41, 59);
            $this->Cell(55, 6, $val2 ? $val2 : 'N/A', 0, 0);
        }
        $this->Ln(6);
    }
}

$pdf = new ApplicationPDF();
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// Document title
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(15, 23, 42);
$pdf->Cell(0, 8, 'ADMISSION APPLICATION FORM', 0, 1, 'C');
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(10, 50, 123);
$pdf->Cell(0, 4, 'Academic Session: ' . ($app['session_name'] ?? 'N/A'), 0, 1, 'C');
$pdf->Ln(4);

// Placement of Student Photo Box and Application Header Details
$currentY = $pdf->GetY();
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Text(15, $currentY + 5, 'Application Number:');
$pdf->SetFont('Helvetica', 'B', 10);
$pdf->SetTextColor(230, 126, 34); // orange accent
$pdf->Text(50, $currentY + 5, $app['application_number']);

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Text(15, $currentY + 11, 'Submission Date:');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetTextColor(30, 41, 59);
$pdf->Text(50, $currentY + 11, date('d-M-Y h:i A', strtotime($app['created_at'])));

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Text(15, $currentY + 17, 'Admission Status:');
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor($app['status'] == 'confirmed' ? 34 : 217); // green or orange
$pdf->Text(50, $currentY + 17, strtoupper($app['status']));

// Photo box on the right
// 30mm width, 37.5mm height
// Path from script root (admin/) is ../photo_path
if (!empty($app['photo_path']) && file_exists('../' . $app['photo_path'])) {
    $pdf->Image('../' . $app['photo_path'], 165, $currentY, 30, 37.5);
} else {
    // Elegant placeholder if no photo
    $pdf->SetDrawColor(180, 180, 180);
    $pdf->SetFillColor(245, 245, 247);
    $pdf->Rect(165, $currentY, 30, 37.5, 'DF');
    $pdf->SetDrawColor(140, 140, 140);
    $pdf->SetFillColor(210, 210, 215);
    $pdf->Rect(165 + 30*0.3, $currentY + 37.5*0.2, 30*0.4, 37.5*0.35, 'DF'); // Head
    $pdf->Rect(165 + 30*0.15, $currentY + 37.5*0.65, 30*0.7, 37.5*0.2, 'DF'); // Body
}

$pdf->SetY($currentY + 40);

// SECTION 1: COURSE DETAILS
$pdf->SectionTitle('Applied Course Details');
$pdf->DataRow('Applied Program:', $app['course']);

// SECTION 2: PERSONAL INFORMATION
$pdf->SectionTitle('Personal Information');
$pdf->DataRow('Candidate Name:', strtoupper($app['student_name']), 'Date of Birth:', date('d-M-Y', strtotime($app['dob'])));
$pdf->DataRow('Gender:', ucfirst($app['gender']), 'Blood Group:', $app['blood_group']);
$pdf->DataRow('Category:', strtoupper($app['category']), 'Nationality:', $app['nationality']);
$pdf->DataRow('Religion:', $app['religion'], 'Email Address:', $app['email']);

// SECTION 3: PARENT / GUARDIAN INFORMATION
$pdf->SectionTitle('Parent / Guardian Information');
$pdf->DataRow("Father's Name:", $app['father_name'], "Father's Phone:", $app['father_phone']);
$pdf->DataRow("Father's Occ:", $app['father_occupation'], "Mother's Name:", $app['mother_name']);
$pdf->DataRow("Mother's Phone:", $app['mother_phone'], "Mother's Occ:", $app['mother_occupation']);
$pdf->DataRow('Guardian Name:', $app['guardian_name'], 'Relationship:', $app['guardian_relation']);
$pdf->DataRow('Annual Income:', $app['annual_income'] ? 'INR ' . number_format($app['annual_income'], 2) : 'N/A');

// SECTION 4: CONTACT DETAILS
$pdf->SectionTitle('Contact & Correspondence Details');
$pdf->DataRow('Primary Mobile:', $app['phone'], 'Alternate Mobile:', $app['alt_phone']);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(35, 6, 'Full Address:', 0, 0);
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetTextColor(30, 41, 59);
$fullAddress = $app['address'] . ', ' . $app['city'] . ', ' . $app['state'] . ' - ' . $app['pincode'];
$pdf->MultiCell(145, 6, $fullAddress);

// SECTION 5: ACADEMIC DETAILS
$pdf->SectionTitle('Academic Qualifications');
$pdf->DataRow('Qualifying Exam:', $app['previous_qualification'], 'Board/University:', $app['board_university']);
$pdf->DataRow('Passing Year:', $app['passing_year'], 'Percentage / CGPA:', $app['marks_percentage'] ? $app['marks_percentage'] . '%' : 'N/A');
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(35, 6, 'Subjects Studied:', 0, 0);
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetTextColor(30, 41, 59);
$pdf->MultiCell(145, 6, $app['subjects']);

// SECTION 6: DECLARATION
$pdf->Ln(2);
$pdf->SetFillColor(250, 250, 251);
$pdf->SetDrawColor(226, 232, 240);
$pdf->Rect(15, $pdf->GetY(), 180, 28, 'DF');

$pdf->SetFont('Helvetica', 'B', 8.5);
$pdf->SetTextColor(15, 23, 42);
$pdf->Cell(0, 5, '  Declaration by the Applicant', 0, 1);
$pdf->SetFont('Helvetica', '', 7.5);
$pdf->SetTextColor(71, 85, 105);
$decText = "  I hereby declare that all the information provided in this application form is true, complete, and correct to the\n  best of my knowledge and belief. I understand that in the event of any information being found false or incorrect\n  at any stage, my admission application/enrollment is liable to be cancelled/terminated without notice.";
$pdf->MultiCell(180, 4, $decText);

// SECTION 7: SIGNATURES
$pdf->Ln(12);
$pdf->SetTextColor(71, 85, 105);
$pdf->SetFont('Helvetica', 'B', 8.5);
$pdf->Cell(90, 6, 'Signature of the Applicant', 0, 0, 'C');
$pdf->Cell(90, 6, 'Signature of Parent / Guardian', 0, 1, 'C');

$pdf->Ln(10);
$pdf->Line(35, $pdf->GetY(), 85, $pdf->GetY());
$pdf->Line(125, $pdf->GetY(), 175, $pdf->GetY());
// Output to client using standard FPDF parameter order: Output($name, $dest)
$pdf->Output('application_' . $app['application_number'] . '.pdf', 'D');
?>
