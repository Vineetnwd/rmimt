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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo htmlspecialchars($receipt['receipt_number']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Sleek Ghost Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent; 
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(156, 163, 175, 0.3) !important;
            border-radius: 10px !important;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(156, 163, 175, 0.5) !important; 
        }
        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(156, 163, 175, 0.3) transparent;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #e2e8f0;
            padding: 2rem;
            color: #1e293b;
        }

        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 3rem;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0A327B;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }

        .institute-info h1 {
            margin: 0;
            color: #0A327B;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .institute-info p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        .receipt-title {
            text-align: right;
        }

        .receipt-title h2 {
            margin: 0;
            color: #E67E22;
            font-size: 1.5rem;
            text-transform: uppercase;
        }

        .receipt-title p {
            margin: 5px 0 0;
            font-weight: 600;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .detail-group {
            margin-bottom: 0.5rem;
        }

        .detail-label {
            font-weight: 600;
            color: #64748b;
            display: inline-block;
            width: 120px;
        }

        .amount-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        .amount-table th,
        .amount-table td {
            padding: 1rem;
            border: 1px solid #cbd5e1;
            text-align: left;
        }

        .amount-table th {
            background: #f8fafc;
            color: #0A327B;
        }

        .total-row {
            font-weight: 700;
            background: #f1f5f9;
        }

        .footer {
            margin-top: 4rem;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            border-top: 1px solid #cbd5e1;
            width: 200px;
            padding-top: 0.5rem;
        }

        @media (max-width: 600px) {
            body {
                padding: 1rem 0.5rem;
                background: #f1f5f9;
            }

            .receipt-container {
                padding: 1.5rem 1rem;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }

            .header {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 1.5rem;
                padding-bottom: 1.5rem;
                margin-bottom: 1.5rem;
            }

            .institute-info {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .institute-info img {
                max-width: 180px;
                height: auto;
            }

            .receipt-title {
                text-align: center;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }

            .detail-group {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px dashed #e2e8f0;
                padding-bottom: 0.4rem;
                margin-bottom: 0.4rem;
            }

            .detail-group:last-child {
                border-bottom: none;
            }

            .detail-label {
                width: auto;
                font-size: 0.85rem;
                margin-right: 1rem;
            }

            .amount-table th,
            .amount-table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }

            .footer {
                margin-top: 2.5rem;
                flex-direction: column;
                align-items: center;
                gap: 1.5rem;
                text-align: center;
            }

            .signature {
                margin: 0 auto;
                width: 100%;
                max-width: 200px;
            }

            .no-print {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
                padding: 0 0.5rem;
            }

            .no-print .btn-print {
                width: 100%;
                margin: 0;
                box-sizing: border-box;
                text-align: center;
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body {
                background: none;
                padding: 0;
                margin: 0;
                font-size: 13px;
            }

            .receipt-container {
                box-shadow: none;
                max-width: 100%;
                width: 100%;
                height: 148.5mm; /* Exactly half of A4 */
                padding: 12mm 15mm;
                box-sizing: border-box;
                border-bottom: 1px dashed #ccc; /* Cut line */
                overflow: hidden;
            }

            .header { margin-bottom: 0.75rem; padding-bottom: 0.5rem; }
            .details-grid { margin-bottom: 0.75rem; gap: 1rem; }
            .amount-table { margin-bottom: 0.5rem; }
            .footer { margin-top: 4rem; align-items: flex-end; }

            .no-print {
                display: none;
            }
        }

        .btn-print {
            background: #0A327B;
            color: #fff;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 1rem;
            display: inline-block;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="no-print" style="text-align: center;">
        <a href="receipt_pdf.php?id=<?php echo $receipt['id']; ?>" class="btn-print" style="background: #e67e22;">Download PDF</a>
        <button onclick="window.print()" class="btn-print">Print Receipt</button>
        <a href="fees.php" class="btn-print" style="background: #64748b;">Back to Fees</a>
    </div>

    <div class="receipt-container">
        <div class="header">
            <div class="institute-info">
                <img src="../assets/images/logo.png" alt="RMIMT Logo" style='width:220px'>
                <p>Bishambhrapur, Manjhagarh, Gopalganj, Bihar</p>
            </div>
            <div class="receipt-title">
                <h2>Fee Receipt</h2>
                <p>No: <?php echo htmlspecialchars($receipt['receipt_number']); ?></p>
                <p>Date: <?php echo date('d M Y', strtotime($receipt['payment_date'])); ?></p>
            </div>
        </div>

        <div class="details-grid">
            <div>
                <div class="detail-group"><span class="detail-label">Student Name:</span>
                    <?php echo htmlspecialchars($receipt['student_name']); ?></div>
                <div class="detail-group"><span class="detail-label">App. No:</span>
                    <?php echo htmlspecialchars($receipt['application_number']); ?></div>
                <div class="detail-group"><span class="detail-label">Course:</span>
                    <?php echo htmlspecialchars($receipt['course']); ?></div>
            </div>
            <div>
                <div class="detail-group"><span class="detail-label">Payment Mode:</span>
                    <?php echo ucfirst($receipt['payment_mode']); ?></div>
                <div class="detail-group"><span class="detail-label">Reference:</span>
                    <?php echo htmlspecialchars($receipt['transaction_reference'] ?: 'N/A'); ?></div>
                <div class="detail-group"><span class="detail-label">Fee Type:</span>
                    <?php echo $receipt['fee_type'] == 'other' && !empty($receipt['remarks']) ? htmlspecialchars($receipt['remarks']) : ucfirst($receipt['fee_type']) . ' Fee'; ?>
                </div>
            </div>
        </div>

        <table class="amount-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align: right;">Amount (INR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $receipt['fee_type'] == 'other' && !empty($receipt['remarks']) ? htmlspecialchars($receipt['remarks']) : ucfirst($receipt['fee_type']) . ' Fee'; ?>
                        Payment</td>
                    <td style="text-align: right;">₹<?php echo number_format($receipt['amount_paid'], 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td>Total Amount Paid</td>
                    <td style="text-align: right;">₹<?php echo number_format($receipt['amount_paid'], 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <div style="color: #64748b; font-size: 0.9rem;">
                <p>This is a computer-generated receipt.</p>
                <p>For any queries, contact: rmpc.gopalganj@gmail.com</p>
            </div>
            <div class="signature">
                Authorized Signatory
            </div>
        </div>
    </div>

</body>

</html>