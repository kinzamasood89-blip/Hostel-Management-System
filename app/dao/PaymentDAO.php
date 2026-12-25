<?php
declare(strict_types=1);

final class PaymentDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function recordPayment(int $feeId, float $amount, string $method, ?int $receivedBy, ?string $paidOn = null): array
    {
        $paidOnDt = $paidOn ? date('Y-m-d H:i:s', strtotime($paidOn)) : date('Y-m-d H:i:s');
        $payDate = date('Y-m-d', strtotime($paidOnDt));

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT f.*, s.user_id, s.name AS student_name, u.email
                 FROM fees f
                 JOIN students s ON s.id = f.student_id
                 LEFT JOIN users u ON u.id = s.user_id
                 WHERE f.id = ? FOR UPDATE'
            );
            $stmt->execute([$feeId]);
            $fee = $stmt->fetch();
            if (!$fee) {
                throw new RuntimeException('Fee record not found.');
            }

            $remaining = round((float)$fee['total_amount'] - (float)$fee['amount_paid'], 2);
            if ($amount <= 0) {
                throw new InvalidArgumentException('Payment amount must be greater than zero.');
            }
            if ($amount > $remaining) {
                throw new InvalidArgumentException(sprintf('Payment (%.2f) exceeds remaining balance (%.2f).', $amount, $remaining));
            }

            $receiptNo = 'RCP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $ins = $this->db->prepare(
                'INSERT INTO payments (fee_id, amount, method, paid_on, received_by, receipt_no)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ins->execute([$feeId, $amount, $method, $paidOnDt, $receivedBy, $receiptNo]);
            $paymentId = (int)$this->db->lastInsertId();

            $newPaid = round((float)$fee['amount_paid'] + $amount, 2);
            $newStatus = ($newPaid >= (float)$fee['total_amount']) ? 'Paid' : 'Partial';
            $upd = $this->db->prepare('UPDATE fees SET amount_paid = ?, status = ?, payment_date = ? WHERE id = ?');
            $upd->execute([$newPaid, $newStatus, $payDate, $feeId]);

            $this->db->commit();

            EventDispatcher::getInstance()->dispatch('PaymentRecorded', [
                'user_id' => $fee['user_id'] ? (int)$fee['user_id'] : 0,
                'email' => $fee['email'] ?? '',
                'amount' => $amount,
                'receipt_no' => $receiptNo,
                'fee_title' => $fee['fee_title'],
                'status' => $newStatus,
            ]);

            return [
                'payment_id' => $paymentId,
                'receipt_no' => $receiptNo,
                'new_status' => $newStatus,
                'amount_paid' => $newPaid,
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function findReceiptById(int $paymentId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, f.fee_title, f.total_amount, f.amount_paid, f.status AS fee_status, f.due_date,
                    s.id AS student_id, s.roll_no, s.name AS student_name, s.program, s.user_id,
                    u.full_name AS received_by_name
             FROM payments p
             JOIN fees f ON f.id = p.fee_id
             JOIN students s ON s.id = f.student_id
             LEFT JOIN users u ON u.id = p.received_by
             WHERE p.id = ?'
        );
        $stmt->execute([$paymentId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listByFee(int $feeId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.full_name AS received_by_name
             FROM payments p
             LEFT JOIN users u ON u.id = p.received_by
             WHERE p.fee_id = ?
             ORDER BY p.paid_on DESC'
        );
        $stmt->execute([$feeId]);
        return $stmt->fetchAll();
    }

    public function listRecent(?int $studentId = null, int $limit = 20): array
    {
        if ($studentId !== null) {
            $stmt = $this->db->prepare(
                'SELECT p.*, f.fee_title, s.roll_no, s.name AS student_name
                 FROM payments p
                 JOIN fees f ON f.id = p.fee_id
                 JOIN students s ON s.id = f.student_id
                 WHERE f.student_id = ?
                 ORDER BY p.id DESC LIMIT ?'
            );
            $stmt->bindValue(1, $studentId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        } else {
            $stmt = $this->db->prepare(
                'SELECT p.*, f.fee_title, s.roll_no, s.name AS student_name
                 FROM payments p
                 JOIN fees f ON f.id = p.fee_id
                 JOIN students s ON s.id = f.student_id
                 ORDER BY p.id DESC LIMIT ?'
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function deletePayment(int $paymentId): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT id, fee_id FROM payments WHERE id = ? FOR UPDATE');
            $stmt->execute([$paymentId]);
            $payment = $stmt->fetch();
            if (!$payment) {
                throw new RuntimeException('Payment record not found.');
            }
            $feeId = (int)$payment['fee_id'];

            $stmtFee = $this->db->prepare('SELECT id, total_amount FROM fees WHERE id = ? FOR UPDATE');
            $stmtFee->execute([$feeId]);
            $fee = $stmtFee->fetch();
            if (!$fee) {
                throw new RuntimeException('Parent fee record not found.');
            }

            $this->db->prepare('DELETE FROM payments WHERE id = ?')->execute([$paymentId]);

            $aggStmt = $this->db->prepare(
                'SELECT COALESCE(SUM(amount), 0) AS total_paid, MAX(DATE(paid_on)) AS last_date
                 FROM payments WHERE fee_id = ?'
            );
            $aggStmt->execute([$feeId]);
            $agg = $aggStmt->fetch();
            $newPaid = round((float)$agg['total_paid'], 2);
            $totalAmt = round((float)$fee['total_amount'], 2);

            if ($newPaid <= 0.0) {
                $newStatus = 'Unpaid';
                $payDate = null;
            } elseif ($newPaid >= $totalAmt) {
                $newStatus = 'Paid';
                $payDate = $agg['last_date'];
            } else {
                $newStatus = 'Partial';
                $payDate = $agg['last_date'];
            }

            $this->db->prepare('UPDATE fees SET amount_paid = ?, status = ?, payment_date = ? WHERE id = ?')
                ->execute([$newPaid, $newStatus, $payDate, $feeId]);

            $this->db->commit();
            return $feeId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
