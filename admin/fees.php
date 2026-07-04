<?php
require_once '../includes/config.php';
requireLogin();

$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['collect_fee'])) {
    $admission_id          = intval($_POST['admission_id']);
    $payment_mode          = sanitize($_POST['payment_mode']);
    $transaction_reference = sanitize($_POST['transaction_reference']);
    $payment_date          = sanitize($_POST['payment_date']);
    $created_by            = $_SESSION['admin_id'];

    // Resolve session_id & student_id
    $stmt = $pdo->prepare("SELECT session_id FROM admissions WHERE id = ?");
    $stmt->execute([$admission_id]);
    $session_id = $stmt->fetchColumn();
    if (!$session_id) {
        $session_id = $pdo->query("SELECT id FROM academic_sessions WHERE is_current = 1 LIMIT 1")->fetchColumn();
    }
    $stmt = $pdo->prepare("SELECT id FROM students WHERE admission_id = ?");
    $stmt->execute([$admission_id]);
    $student_id = $stmt->fetchColumn() ?: null;

    // Collect paid items
    $paidItems = []; // Array of arrays: ['type' => ..., 'amount' => ..., 'remarks' => ...]
    
    // Check structured fee types
    if (isset($_POST['fee_types']) && is_array($_POST['fee_types'])) {
        foreach ($_POST['fee_types'] as $type) {
            if (isset($_POST['amounts'][$type])) {
                $amt = floatval($_POST['amounts'][$type]);
                if ($amt > 0) {
                    $paidItems[] = [
                        'type' => $type,
                        'amount' => $amt,
                        'remarks' => ''
                    ];
                }
            }
        }
    }

    // Check unstructured "other" fee
    if (isset($_POST['has_other'])) {
        $otherName = sanitize($_POST['other_name'] ?? 'Other');
        $otherAmt = floatval($_POST['other_amount'] ?? 0);
        if ($otherAmt > 0) {
            $paidItems[] = [
                'type' => 'other',
                'amount' => $otherAmt,
                'remarks' => $otherName
            ];
        }
    }

    if (empty($paidItems)) {
        $message = "Error: Please select at least one fee type and enter an amount.";
        $msgType = 'danger';
    } else {
        try {
            $pdo->beginTransaction();
            $receipt_numbers = [];
            
            // For each paid item, insert a transaction row
            $baseReceipt = 'REC' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 5));
            $isMulti = count($paidItems) > 1;
            $index = 1;

            foreach ($paidItems as $item) {
                $receipt = $isMulti ? $baseReceipt . '-' . $index : $baseReceipt;
                $index++;
                $receipt_numbers[] = $receipt;

                $stmt = $pdo->prepare("
                    INSERT INTO fee_transactions 
                    (admission_id, student_id, session_id, receipt_number, amount_paid, fee_type, payment_mode, transaction_reference, payment_date, remarks, created_by) 
                    VALUES (?,?,?,?,?,?,?,?,?,?,?)
                ");
                $stmt->execute([
                    $admission_id, 
                    $student_id, 
                    $session_id, 
                    $receipt, 
                    $item['amount'], 
                    $item['type'], 
                    $payment_mode, 
                    $transaction_reference, 
                    $payment_date, 
                    $item['remarks'], 
                    $created_by
                ]);
            }
            
            $pdo->commit();
            
            $receiptList = implode(', ', $receipt_numbers);
            $message = "✅ Payment recorded! Receipt No(s): <strong>$receiptList</strong>";
            $msgType = 'success';
        } catch(PDOException $e) {
            $pdo->rollBack();
            $message = "Error: " . $e->getMessage();
            $msgType = 'danger';
        }
    }
}

$staffCondTxn = "";
$staffCondAdm = "";
$staffWhereTxn = "";
if ($_SESSION['admin_role'] == 'staff') {
    $adminId = intval($_SESSION['admin_id']);
    $staffCondTxn = " AND t.created_by = $adminId";
    $staffCondAdm = " AND a.created_by = $adminId";
    $staffWhereTxn = " WHERE created_by = $adminId";
}

// Admitted students
$admittedStudents = $pdo->query("SELECT id, student_name, application_number, course FROM admissions WHERE status='confirmed'" . str_replace("a.", "", $staffCondAdm) . " ORDER BY student_name")->fetchAll();

// Fetch current dues for each student by fee type
$duesQuery = $pdo->query("
    SELECT 
        a.id as admission_id,
        fs.fee_type,
        fs.amount as structured_amount,
        COALESCE(SUM(t.amount_paid), 0) as paid_amount
    FROM admissions a
    JOIN fee_structures fs ON a.course = fs.course AND a.session_id = fs.session_id
    LEFT JOIN fee_transactions t ON a.id = t.admission_id AND fs.fee_type = t.fee_type
    WHERE a.status = 'confirmed' $staffCondAdm
    GROUP BY a.id, fs.fee_type
")->fetchAll();

$studentDuesJson = [];
foreach ($duesQuery as $dq) {
    $admId = intval($dq['admission_id']);
    $type = $dq['fee_type'];
    $dues = floatval($dq['structured_amount']) - floatval($dq['paid_amount']);
    $studentDuesJson[$admId][$type] = max(0, $dues);
}

// Fetch fee structures for auto-fill by course
$feeStructuresAll = $pdo->query("SELECT * FROM fee_structures ORDER BY course, fee_type")->fetchAll();
$feeByCoursJson = [];
foreach ($feeStructuresAll as $fs) {
    $feeByCoursJson[$fs['course']][] = ['type' => $fs['fee_type'], 'amount' => $fs['amount']];
}

// All transactions
$transactions = $pdo->query("SELECT t.*, a.student_name, a.application_number, a.course FROM fee_transactions t JOIN admissions a ON t.admission_id = a.id" . ($staffWhereTxn ? str_replace("created_by", "t.created_by", $staffWhereTxn) : '') . " ORDER BY t.created_at DESC")->fetchAll();

// Stats
$totalCollected = $pdo->query("SELECT COALESCE(SUM(amount_paid),0) FROM fee_transactions" . $staffWhereTxn)->fetchColumn();
$todayCollected = $pdo->query("SELECT COALESCE(SUM(amount_paid),0) FROM fee_transactions WHERE DATE(payment_date)=CURDATE()" . str_replace("t.", "", $staffCondTxn))->fetchColumn();
$totalRecords   = count($transactions);
?>
<?php
$pageTitle = "Fee Collection | RMIMT Admin";
$pageHeader = "Fee Collection";
$badgeText = "Finance";
$extraHead = '<style>
    .fee-item-row {
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 0.75rem 0; 
        border-bottom: 1px solid #e2e8f0;
    }
    .fee-item-row:last-child {
        border-bottom: none;
    }
    .fee-item-info {
        display: flex; 
        align-items: center; 
        gap: 0.75rem;
    }
    .fee-item-info label {
        font-weight: 500; 
        margin-bottom: 0;
    }
    .fee-item-amount-wrapper {
        display: flex; 
        align-items: center; 
        gap: 0.5rem;
    }
    .dues-badge {
        font-size: 0.8rem; 
        padding: 0.1rem 0.4rem; 
        border-radius: 4px;
    }
    .total-summary-box {
        background: #f0fdf4; 
        border: 1px solid #bbf7d0; 
        border-radius: 6px; 
        padding: 1rem; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-top: 1rem;
    }
</style>';
include 'header.php';
?>

        <!-- Mini Stats -->
        <div class="g3 mb-2">
            <div class="stat-card">
                <div class="stat-icon green">💰</div>
                <div class="stat-info">
                    <h3>Total Collected</h3>
                    <div class="value" style="font-size:1.5rem; color:var(--success);">₹<?php echo number_format($totalCollected); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">📅</div>
                <div class="stat-info">
                    <h3>Today's Collection</h3>
                    <div class="value" style="font-size:1.5rem; color:var(--info);">₹<?php echo number_format($todayCollected); ?></div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">🧾</div>
                <div class="stat-info">
                    <h3>Total Receipts</h3>
                    <div class="value" style="font-size:1.5rem; color:var(--warning);"><?php echo $totalRecords; ?></div>
                </div>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="g2 mb-2">
            <!-- Collect Fee Form -->
            <div class="panel">
                <div class="panel-header"><h3>💳 Collect Fee Payment</h3></div>
                <div class="panel-body">
                    <form action="fees.php" method="POST" id="feeForm">
                        <input type="hidden" name="collect_fee" value="1">

                        <div class="form-group">
                            <label class="form-label">Student (Confirmed Only) *</label>
                            <select name="admission_id" class="form-control" id="studentSelect" required onchange="autoFill(this)">
                                <option value="">— Select Student —</option>
                                <?php foreach ($admittedStudents as $s): ?>
                                <option value="<?php echo $s['id']; ?>" data-course="<?php echo htmlspecialchars($s['course']); ?>">
                                    <?php echo htmlspecialchars($s['student_name'] . ' (' . $s['application_number'] . ') — ' . $s['course']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Fee Details (Select categories to pay) *</label>
                            <div id="feeSelectionContainer" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 1rem; max-height: 350px; overflow-y: auto;">
                                <div style="color: var(--text-muted); font-size: 0.9rem; text-align: center; padding: 1rem 0;">
                                    Please select a student to see fee details.
                                </div>
                            </div>
                        </div>

                        <div class="total-summary-box mb-2">
                            <span style="font-weight: 600; color: #166534; font-size: 1rem;">Total Payment Amount</span>
                            <strong style="color: #15803d; font-size: 1.35rem;">₹<span id="finalTotalSpan">0.00</span></strong>
                        </div>

                        <div class="g2">
                            <div class="form-group">
                                <label class="form-label">Payment Mode *</label>
                                <select name="payment_mode" class="form-control" required>
                                    <option value="cash">💵 Cash</option>
                                    <option value="online">📱 Online / UPI</option>
                                    <option value="cheque">🏦 Cheque</option>
                                    <option value="dd">📄 Demand Draft</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Payment Date *</label>
                                <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Transaction Ref / Cheque No. (optional)</label>
                            <input type="text" name="transaction_reference" class="form-control" placeholder="UTR / Cheque number">
                        </div>

                        <button type="submit" class="btn btn-success btn-full" style="padding:0.8rem; font-size: 0.9rem;">
                            💳 &nbsp; Record Payment & Generate Receipt
                        </button>
                    </form>
                </div>
            </div>

            <!-- Fee Structure Reference -->
            <div class="panel">
                <div class="panel-header">
                    <h3>📋 Fee Structure Reference</h3>
                    <a href="fee_structure.php" class="btn btn-outline btn-sm">Manage</a>
                </div>
                <div class="panel-body" id="feeStructureRef">
                    <div class="empty-state" style="padding:2rem;">
                        <div class="icon">👈</div>
                        Select a student to see their course fee structure
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="panel">
            <div class="panel-header">
                <h3>🧾 Payment History</h3>
                <span style="font-size:0.8rem; color:var(--text-muted);"><?php echo $totalRecords; ?> records</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Receipt No.</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Amount</th>
                            <th>Fee Type</th>
                            <th>Mode</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $txn): ?>
                        <tr>
                            <td><code style="background:#f1f5f9; padding:0.2rem 0.5rem; border-radius:4px; font-size:0.78rem;"><?php echo $txn['receipt_number']; ?></code></td>
                            <td>
                                <div style="font-weight:600;"><?php echo htmlspecialchars($txn['student_name']); ?></div>
                                <div style="font-size:0.75rem; color:var(--text-muted);"><?php echo $txn['application_number']; ?></div>
                            </td>
                            <td style="font-size:0.82rem;"><?php echo htmlspecialchars($txn['course']); ?></td>
                            <td><strong style="color:var(--success); font-size:1rem;">₹<?php echo number_format($txn['amount_paid']); ?></strong></td>
                            <td><span class="badge badge-muted"><?php echo ucfirst($txn['fee_type']); ?></span></td>
                            <td><span class="badge badge-info"><?php echo ucfirst($txn['payment_mode']); ?></span></td>
                            <td style="color:var(--text-muted);"><?php echo date('d M Y', strtotime($txn['payment_date'])); ?></td>
                            <td><a href="receipt.php?id=<?php echo $txn['id']; ?>" target="_blank" class="btn btn-sm btn-outline">🖨 Print</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($transactions)): ?>
                        <tr><td colspan="8"><div class="empty-state"><div class="icon">💳</div>No transactions yet.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

<!-- content columns end -->

<script>
const feeStructures = <?php echo json_encode($feeByCoursJson); ?>;
const studentDues = <?php echo json_encode($studentDuesJson); ?>;

function autoFill(sel) {
    const admId = sel.value;
    const course = sel.options[sel.selectedIndex]?.dataset.course;
    const container = document.getElementById('feeSelectionContainer');
    const refContainer = document.getElementById('feeStructureRef');
    
    // Clear final total
    document.getElementById('finalTotalSpan').textContent = '0.00';
    
    if (!admId) {
        container.innerHTML = `
            <div style="color: var(--text-muted); font-size: 0.9rem; text-align: center; padding: 1rem 0;">
                Please select a student to see fee details.
            </div>
        `;
        refContainer.innerHTML = `
            <div class="empty-state" style="padding:2rem;">
                <div class="icon">👈</div>
                Select a student to see their course fee structure
            </div>
        `;
        return;
    }
    
    if (!course || !feeStructures[course]) {
        container.innerHTML = `
            <div style="padding: 0.5rem; background: #fffbeb; border: 1px solid #fef3c7; border-radius: 4px; margin-bottom: 0.75rem; color: #b45309; font-size: 0.85rem;">
                ⚠️ No fee structures are defined for course "${course}". You can still collect custom/miscellaneous payments under "Others".
            </div>
            <div class="fee-item-row" style="display: flex; flex-direction: column; gap: 0.5rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 0.75rem;">
                <div class="fee-item-info" style="display: flex; align-items: center; gap: 0.75rem;">
                    <input type="checkbox" name="has_other" id="hasOtherCheckbox" value="1" onchange="toggleOtherFee(this)" style="width: 18px; height: 18px; cursor: pointer;">
                    <label for="hasOtherCheckbox" style="font-weight: 600; cursor: pointer; margin-bottom: 0;">
                        ➕ Others (Custom Fee)
                    </label>
                </div>
                <div id="otherInputsWrapper" style="display: none; width: 100%;">
                    <div style="display: flex; gap: 0.5rem; width: 100%;">
                        <input type="text" name="other_name" id="otherNameInput" class="form-control" style="flex: 2; margin-bottom:0;" placeholder="Fee Name (e.g. Late Fine, Exam Fine)" disabled oninput="calculateTotal();">
                        <input type="number" step="0.01" min="0.01" name="other_amount" id="otherAmountInput" class="form-control" style="flex: 1; margin-bottom:0;" placeholder="Amount (₹)" disabled oninput="calculateTotal();">
                    </div>
                </div>
            </div>
        `;
        
        refContainer.innerHTML = `
            <div class="empty-state" style="padding:2rem;">
                <div class="icon">📋</div>
                No fee structure defined for this course. <a href="fee_structure.php">Add one →</a>
            </div>
        `;
        return;
    }
    
    const items = feeStructures[course];
    let html = '';
    
    items.forEach(i => {
        const typeId = i.type.replace(/\s+/g, '_');
        const dues = (studentDues[admId] && studentDues[admId][i.type] !== undefined) ? parseFloat(studentDues[admId][i.type]) : parseFloat(i.amount);
        const isPaid = dues <= 0;
        
        html += `
        <div class="fee-item-row">
            <div class="fee-item-info">
                <input type="checkbox" name="fee_types[]" value="${i.type}" id="chk_${typeId}" ${isPaid ? 'disabled' : ''} onchange="toggleFeeItem('${i.type}', this)" style="width: 18px; height: 18px; cursor: ${isPaid ? 'not-allowed' : 'pointer'};">
                <label for="chk_${typeId}" style="cursor: ${isPaid ? 'not-allowed' : 'pointer'}; color: ${isPaid ? 'var(--text-muted)' : 'inherit'};">
                    ${i.type.charAt(0).toUpperCase() + i.type.slice(1)} Fee
                </label>
                <span class="dues-badge" style="${isPaid ? 'background: #d1fae5; color: #065f46;' : 'background: #fee2e2; color: #991b1b;'}">
                    ${isPaid ? 'Paid' : 'Dues: ₹' + dues.toFixed(2)}
                </span>
            </div>
            <div class="fee-item-amount-wrapper">
                <input type="number" step="0.01" min="0.01" max="${dues}" name="amounts[${i.type}]" id="amt_${typeId}" class="form-control fee-amount-input" style="width: 150px; display: inline-block; margin-bottom: 0;" placeholder="0.00" disabled oninput="validateMaxDues(this); calculateTotal();">
            </div>
        </div>
        `;
    });
    
    // Append the "Others" option
    html += `
    <div class="fee-item-row" style="display: flex; flex-direction: column; gap: 0.5rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 0.75rem; margin-top: 0.75rem;">
        <div class="fee-item-info" style="display: flex; align-items: center; gap: 0.75rem;">
            <input type="checkbox" name="has_other" id="hasOtherCheckbox" value="1" onchange="toggleOtherFee(this)" style="width: 18px; height: 18px; cursor: pointer;">
            <label for="hasOtherCheckbox" style="font-weight: 600; cursor: pointer; margin-bottom: 0;">
                ➕ Others (Custom Fee)
            </label>
        </div>
        <div id="otherInputsWrapper" style="display: none; width: 100%;">
            <div style="display: flex; gap: 0.5rem; width: 100%;">
                <input type="text" name="other_name" id="otherNameInput" class="form-control" style="flex: 2; margin-bottom:0;" placeholder="Fee Name (e.g. Late Fine, Exam Fine)" disabled oninput="calculateTotal();">
                <input type="number" step="0.01" min="0.01" name="other_amount" id="otherAmountInput" class="form-control" style="flex: 1; margin-bottom:0;" placeholder="Amount (₹)" disabled oninput="calculateTotal();">
            </div>
        </div>
    </div>
    `;
    
    container.innerHTML = html;
    
    // Populating reference panel
    let refHtml = '<table class="data-table"><thead><tr><th>Type</th><th>Dues</th><th></th></tr></thead><tbody>';
    items.forEach(i => {
        const dues = (studentDues[admId] && studentDues[admId][i.type] !== undefined) ? parseFloat(studentDues[admId][i.type]) : parseFloat(i.amount);
        const isPaid = dues <= 0;
        refHtml += `<tr>
            <td>${i.type.charAt(0).toUpperCase() + i.type.slice(1)} Fee</td>
            <td><strong style="color:${isPaid ? 'var(--success)' : 'var(--danger)'};">₹${dues.toFixed(2)}</strong></td>
            <td>
                <button type="button" class="btn btn-sm btn-outline" ${isPaid ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : `onclick="useFeeFromRef('${i.type}', ${dues})"`}>
                    Use
                </button>
            </td>
        </tr>`;
    });
    refHtml += '</tbody></table>';
    refContainer.innerHTML = refHtml;
}

function toggleFeeItem(type, chk) {
    const typeId = type.replace(/\s+/g, '_');
    const amtInput = document.getElementById('amt_' + typeId);
    if (amtInput) {
        amtInput.disabled = !chk.checked;
        if (chk.checked) {
            amtInput.required = true;
            amtInput.value = amtInput.max;
        } else {
            amtInput.required = false;
            amtInput.value = '';
        }
    }
    calculateTotal();
}

function toggleOtherFee(chk) {
    const wrapper = document.getElementById('otherInputsWrapper');
    const nameInput = document.getElementById('otherNameInput');
    const amtInput = document.getElementById('otherAmountInput');
    
    if (chk.checked) {
        wrapper.style.display = 'block';
        nameInput.disabled = false;
        amtInput.disabled = false;
        nameInput.required = true;
        amtInput.required = true;
        nameInput.focus();
    } else {
        wrapper.style.display = 'none';
        nameInput.disabled = true;
        amtInput.disabled = true;
        nameInput.required = false;
        amtInput.required = false;
        nameInput.value = '';
        amtInput.value = '';
    }
    calculateTotal();
}

function useFeeFromRef(type, dues) {
    const typeId = type.replace(/\s+/g, '_');
    const chk = document.getElementById('chk_' + typeId);
    if (chk) {
        chk.checked = true;
        toggleFeeItem(type, chk);
        const amtInput = document.getElementById('amt_' + typeId);
        if (amtInput) {
            amtInput.value = dues;
            calculateTotal();
        }
    }
}

function validateMaxDues(input) {
    const maxVal = parseFloat(input.max);
    let val = parseFloat(input.value);
    if (isNaN(val)) return;
    if (val < 0) {
        input.value = 0;
    } else if (val > maxVal) {
        alert('Amount cannot exceed outstanding dues (₹' + maxVal.toFixed(2) + ').');
        input.value = maxVal;
    }
}

function calculateTotal() {
    let total = 0;
    const amtInputs = document.querySelectorAll('.fee-amount-input');
    amtInputs.forEach(input => {
        if (!input.disabled && input.value) {
            total += parseFloat(input.value);
        }
    });
    
    const otherChk = document.getElementById('hasOtherCheckbox');
    if (otherChk && otherChk.checked) {
        const otherAmt = parseFloat(document.getElementById('otherAmountInput').value);
        if (!isNaN(otherAmt) && otherAmt > 0) {
            total += otherAmt;
        }
    }
    document.getElementById('finalTotalSpan').textContent = total.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
}

document.getElementById('feeForm').addEventListener('submit', function(e) {
    const checkedStructured = Array.from(document.querySelectorAll('input[name="fee_types[]"]')).some(chk => chk.checked);
    const checkedOther = document.getElementById('hasOtherCheckbox') && document.getElementById('hasOtherCheckbox').checked;
    
    if (!checkedStructured && !checkedOther) {
        e.preventDefault();
        alert('Please select at least one fee type (Structured or Others) to collect payment.');
        return false;
    }
});
</script>
<?php include 'footer.php'; ?>
