<?php
declare(strict_types=1);

final class FeeController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['accounts']);
        $status = trim((string)($_GET['status'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $dao = new FeeDAO();
        $total = $dao->countFiltered($status);
        $meta = paginate_meta($total, $page);
        $fees = $dao->listFiltered($status, null, $meta['per_page'], $meta['offset']);
        $recentPayments = (new PaymentDAO())->listRecent(null, 10);

        $this->render('fees/index', [
            'pageTitle' => 'Fee Management',
            'fees' => $fees,
            'status' => $status,
            'meta' => $meta,
            'recentPayments' => $recentPayments,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['accounts']);
        $students = (new StudentDAO())->allActive();
        $strategy = new StandardFeeStrategy();

        // Precompute suggested fee per student based on allocated room capacity
        $suggestions = [];
        foreach ($students as $st) {
            $cap = (int)($st['room_capacity'] ?? 0);
            $suggestions[(int)$st['id']] = $cap > 0 ? $strategy->calculate($cap) : DEFAULT_FEE_RATE;
        }

        $errors = [];
        $old = [
            'student_id' => (string)($_GET['student_id'] ?? ''),
            'fee_title' => 'Semester Hostel Fee',
            'total_amount' => '',
            'due_date' => date('Y-m-d', strtotime('+15 days')),
        ];
        if ($old['student_id'] !== '' && isset($suggestions[(int)$old['student_id']])) {
            $old['total_amount'] = (string)$suggestions[(int)$old['student_id']];
        }

        if ($this->isPost()) {
            Csrf::requireValid();
            $old['student_id'] = trim((string)($_POST['student_id'] ?? ''));
            $old['fee_title'] = trim((string)($_POST['fee_title'] ?? ''));
            $old['total_amount'] = trim((string)($_POST['total_amount'] ?? ''));
            $old['due_date'] = trim((string)($_POST['due_date'] ?? ''));

            $v = new Validator();
            $v->positiveInt('student_id', $old['student_id'], 'Student', 1, 999999);
            $v->required('fee_title', $old['fee_title'], 'Fee Title');
            $v->positiveDecimal('total_amount', $old['total_amount'], 'Total Amount', 1);
            $v->date('due_date', $old['due_date'], 'Due Date');

            if (!$v->fails()) {
                (new FeeDAO())->insert((int)$old['student_id'], $old['fee_title'], (float)$old['total_amount'], $old['due_date']);
                Flash::set('success', 'Fee record created.');
                redirect('fee/index');
            }
            $errors = $v->errors();
        }

        $this->render('fees/create', [
            'pageTitle' => 'Create Student Fee',
            'students' => $students,
            'suggestions' => $suggestions,
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function recordPayment(): void
    {
        Auth::requireRole(['accounts']);
        $feeId = (int)($_GET['fee_id'] ?? ($_POST['fee_id'] ?? 0));
        $fee = (new FeeDAO())->findById($feeId);
        if (!$fee) {
            Flash::set('error', 'Fee record not found.');
            redirect('fee/index');
        }

        $remaining = round((float)$fee['total_amount'] - (float)$fee['amount_paid'], 2);
        $errors = [];
        $old = ['amount' => (string)$remaining, 'method' => 'Cash', 'paid_on' => date('Y-m-d')];

        if ($this->isPost()) {
            Csrf::requireValid();
            $old['amount'] = trim((string)($_POST['amount'] ?? ''));
            $old['method'] = trim((string)($_POST['method'] ?? 'Cash'));
            $old['paid_on'] = trim((string)($_POST['paid_on'] ?? date('Y-m-d')));

            $v = new Validator();
            $v->positiveDecimal('amount', $old['amount'], 'Amount', 0.01);
            $v->inList('method', $old['method'], ['Cash', 'Bank Transfer', 'Online (Sandbox)'], 'Method');
            $v->date('paid_on', $old['paid_on'], 'Payment Date');

            if (!$v->fails()) {
                try {
                    $res = (new PaymentDAO())->recordPayment(
                        $feeId,
                        (float)$old['amount'],
                        $old['method'],
                        (int)Auth::id(),
                        $old['paid_on'] . ' ' . date('H:i:s')
                    );
                    Flash::set('success', 'Payment recorded. Receipt: ' . $res['receipt_no']);
                    redirect('fee/receipt', ['payment_id' => $res['payment_id']]);
                } catch (Throwable $e) {
                    $v->addError('amount', $e->getMessage());
                }
            }
            $errors = $v->errors();
        }

        $payments = (new PaymentDAO())->listByFee($feeId);
        $this->render('fees/pay', [
            'pageTitle' => 'Record Fee Payment',
            'fee' => $fee,
            'remaining' => $remaining,
            'payments' => $payments,
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function dues(): void
    {
        Auth::requireRole(['accounts']);
        $dues = (new FeeDAO())->listPendingDues();
        $this->render('fees/dues', [
            'pageTitle' => 'Pending Dues',
            'dues' => $dues,
        ]);
    }

    public function receipt(): void
    {
        Auth::requireRole(['accounts', 'student']);
        $paymentId = (int)($_GET['payment_id'] ?? 0);
        $receipt = (new PaymentDAO())->findReceiptById($paymentId);
        if (!$receipt) {
            Flash::set('error', 'Receipt not found.');
            redirect(Auth::role() === 'student' ? 'fee/myFees' : 'fee/index');
        }
        if (Auth::role() === 'student') {
            $studentId = $this->currentStudentId();
            if ((int)$receipt['student_id'] !== $studentId) {
                Auth::requireRole(['accounts']); // triggers 403
            }
        }
        $this->render('fees/receipt', [
            'pageTitle' => 'Fee Receipt ' . $receipt['receipt_no'],
            'receipt' => $receipt,
        ]);
    }

    public function myFees(): void
    {
        Auth::requireRole(['student']);
        $studentId = $this->currentStudentId();
        if (!$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }
        $fees = (new FeeDAO())->listFiltered('', $studentId, 50, 0);
        $payments = (new PaymentDAO())->listRecent($studentId, 25);

        $this->render('fees/my_fees', [
            'pageTitle' => 'My Hostel Fees',
            'fees' => $fees,
            'payments' => $payments,
        ]);
    }

    public function paySandbox(): void
    {
        Auth::requireRole(['student']);
        if (!$this->isPost()) {
            redirect('fee/myFees');
        }
        Csrf::requireValid();

        $studentId = $this->currentStudentId();
        $feeId = (int)($_POST['fee_id'] ?? 0);
        $fee = (new FeeDAO())->findById($feeId);
        if (!$fee || (int)$fee['student_id'] !== $studentId) {
            Flash::set('error', 'Fee record not found.');
            redirect('fee/myFees');
        }

        $remaining = round((float)$fee['total_amount'] - (float)$fee['amount_paid'], 2);
        $amount = (float)($_POST['amount'] ?? $remaining);
        try {
            $res = (new PaymentDAO())->recordPayment($feeId, $amount, 'Online (Sandbox)', (int)Auth::id());
            Flash::set('success', 'Sandbox online payment successful! Receipt: ' . $res['receipt_no']);
            redirect('fee/receipt', ['payment_id' => $res['payment_id']]);
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
            redirect('fee/myFees');
        }
    }

    public function delete(): void
    {
        Auth::requireRole(['accounts', 'admin']);
        if (!$this->isPost()) {
            redirect('fee/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new FeeDAO())->delete($id);
            Flash::set('success', 'Fee record deleted.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('fee/index');
    }

    public function deletePayment(): void
    {
        Auth::requireRole(['accounts', 'admin']);
        if (!$this->isPost()) {
            redirect('fee/index');
        }
        Csrf::requireValid();
        $paymentId = (int)($_POST['payment_id'] ?? 0);
        $returnTo = (string)($_POST['return_to'] ?? 'index');
        try {
            $feeId = (new PaymentDAO())->deletePayment($paymentId);
            Flash::set('success', 'Payment deleted and fee balance recalculated.');
            if ($returnTo === 'pay') {
                redirect('fee/recordPayment', ['fee_id' => $feeId]);
            }
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('fee/index');
    }
}
