<?php
require_once '../includes/config.php';
requireLogin();

if (!isset($_GET['id'])) {
    die("Receipt ID not specified.");
}

$txn_id = intval($_GET['id']);

$sql = "SELECT t.*, a.student_name, a.application_number, a.course, a.phone 
        FROM fee_transactions t 
        JOIN admissions a ON t.admission_id = a.id 
        WHERE t.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$txn_id]);
$receipt = $stmt->fetch();

if (!$receipt) {
    die("Receipt not found.");
}

require_once '../includes/fpdf/fpdf.php';

// Extend FPDF to style the receipt nicely
class ReceiptPDF extends FPDF {
    public $receipt_number;
    public $payment_date_formatted;

    function Header() {
        // Logo Image
        // Path is relative to the running script (admin/receipt_pdf.php), so ../assets/images/logo.png
        $this->Image('../assets/images/logo.png', 15, 12, 50); // 50mm width, auto height
        
        // Receipt Title on the Right
        $this->SetFont('Helvetica', 'B', 14);
        $this->SetTextColor(230, 126, 34); // orange #E67E22
        $this->SetXY(120, 12);
        $this->Cell(75, 6, 'FEE RECEIPT', 0, 1, 'R');
        
        $this->SetFont('Helvetica', '', 8.5);
        $this->SetTextColor(30, 41, 59);
        $this->SetX(120);
        $this->Cell(75, 4.5, 'No: ' . $this->receipt_number, 0, 1, 'R');
        $this->SetX(120);
        $this->Cell(75, 4.5, 'Date: ' . $this->payment_date_formatted, 0, 1, 'R');
        
        // Address under the logo
        $this->SetXY(15, 23);
        $this->SetFont('Helvetica', '', 8);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 4, 'Bishambhrapur, Manjhagarh, Gopalganj, Bihar', 0, 1, 'L');
        
        // Horizontal Line
        $this->SetDrawColor(10, 50, 123);
        $this->SetLineWidth(0.5);
        $this->Line(15, 29, 195, 29);
        $this->SetY(32);
    }

    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Helvetica', 'I', 8);
        $this->SetTextColor(148, 163, 184); // #94a3b8
        $this->Cell(0, 4, 'This is a computer-generated official receipt. No signature is required.', 0, 1, 'C');
        $this->Cell(0, 4, 'For any support, please contact RMIMT support helpline.', 0, 0, 'C');
    }
}

$pdf = new ReceiptPDF();
$pdf->receipt_number = $receipt['receipt_number'];
$pdf->payment_date_formatted = date('d M Y', strtotime($receipt['payment_date']));

$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// Document Title Block
$pdf->Ln(2);
$pdf->SetFillColor(241, 245, 249); // light slate #f1f5f9
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->SetTextColor(230, 126, 34); // #E67E22 (Primary Accent)
$pdf->Cell(0, 8, '   OFFICIAL FEE RECEIPT', 0, 1, 'L', true);
$pdf->Ln(4);

// Grid details: Column 1
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Receipt Number:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(50, 6, $receipt['receipt_number'], 0, 0);

// Grid details: Column 2
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Payment Date:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(45, 6, date('d-M-Y', strtotime($receipt['payment_date'])), 0, 1);

// Row 2
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Student Name:', 0, 0);
$pdf->SetFont('Helvetica', 'B', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(50, 6, strtoupper($receipt['student_name']), 0, 0);

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Application No:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(45, 6, $receipt['application_number'], 0, 1);

// Row 3
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Course/Program:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(50, 6, $receipt['course'], 0, 0);

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Contact Number:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(45, 6, $receipt['phone'], 0, 1);

// Row 4
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Payment Method:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(50, 6, strtoupper($receipt['payment_mode']), 0, 0);

$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetTextColor(100, 116, 139);
$pdf->Cell(45, 6, 'Transaction Ref:', 0, 0);
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetTextColor(30, 41, 59);
$pdf->Cell(45, 6, ($receipt['transaction_reference'] ?: 'N/A'), 0, 1);

$pdf->Ln(8);

// Fee description Table Header
$pdf->SetFillColor(10, 50, 123); // #0A327B
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Helvetica', 'B', 10);
$pdf->Cell(120, 10, '  Description of Fees Paid', 1, 0, 'L', true);
$pdf->Cell(50, 10, 'Amount (INR)  ', 1, 1, 'R', true);

// Table Body
$pdf->SetTextColor(30, 41, 59);
$pdf->SetFont('Helvetica', '', 10);

$feeTypeDesc = ($receipt['fee_type'] == 'other' && !empty($receipt['remarks'])) 
    ? $receipt['remarks'] 
    : ucfirst($receipt['fee_type']) . ' Fee Payment';

$pdf->Cell(120, 12, '  ' . $feeTypeDesc, 1, 0, 'L');
$pdf->Cell(50, 12, 'INR ' . number_format($receipt['amount_paid'], 2) . '  ', 1, 1, 'R');

// Total Row
$pdf->SetFillColor(241, 245, 249);
$pdf->SetFont('Helvetica', 'B', 10);
$pdf->Cell(120, 12, '  Total Paid Amount', 1, 0, 'L', true);
$pdf->Cell(50, 12, 'INR ' . number_format($receipt['amount_paid'], 2) . '  ', 1, 1, 'R', true);

// Signature section
$pdf->Ln(20);
$pdf->SetTextColor(100, 116, 139);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->Cell(110, 6, '', 0, 0);
$pdf->Cell(60, 6, 'For R M Institute of Management & Tech.', 0, 1, 'C');

$pdf->Ln(15);
$pdf->Line(135, $pdf->GetY(), 185, $pdf->GetY());
$pdf->Cell(110, 6, '', 0, 0);
$pdf->Cell(60, 6, 'Authorized Signatory', 0, 1, 'C');
// Output to client using standard FPDF parameter order: Output($name, $dest)
$pdf->Output('receipt_' . $receipt['receipt_number'] . '.pdf', 'D');
?>
