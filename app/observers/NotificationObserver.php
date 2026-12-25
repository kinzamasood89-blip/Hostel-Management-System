<?php
declare(strict_types=1);

final class NotificationObserver implements ObserverInterface
{
    private NotificationDAO $notificationDao;

    public function __construct(?NotificationDAO $notificationDao = null)
    {
        $this->notificationDao = $notificationDao ?? new NotificationDAO();
    }

    public function handle(string $event, array $payload): void
    {
        $userId = isset($payload['user_id']) ? (int)$payload['user_id'] : 0;
        $message = match ($event) {
            'RoomAllocated' => sprintf(
                'Room %s has been allocated to %s.',
                $payload['room_no'] ?? '-',
                $payload['student_name'] ?? 'student'
            ),
            'ComplaintStatusChanged' => sprintf(
                'Complaint #%d ("%s") status updated to %s.',
                (int)($payload['complaint_id'] ?? 0),
                $payload['subject'] ?? '',
                $payload['status'] ?? ''
            ),
            'PaymentRecorded' => sprintf(
                'Payment of PKR %s received for "%s" (Receipt: %s, Status: %s).',
                number_format((float)($payload['amount'] ?? 0), 2),
                $payload['fee_title'] ?? 'Hostel Fee',
                $payload['receipt_no'] ?? '-',
                $payload['status'] ?? ''
            ),
            default => (string)($payload['message'] ?? 'System notification'),
        };

        if ($userId > 0) {
            $this->notificationDao->create($userId, $message);
        }

        $this->logMail($event, $userId, $message, $payload['email'] ?? '');
    }

    private function logMail(string $event, int $userId, string $message, string $email): void
    {
        $dir = defined('STORAGE_PATH') ? STORAGE_PATH : dirname(__DIR__, 2) . '/storage';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $logLine = sprintf(
            "[%s] EVENT=%s USER_ID=%d TO=%s | %s\n",
            date('Y-m-d H:i:s'),
            $event,
            $userId,
            $email !== '' ? $email : 'n/a',
            $message
        );
        @file_put_contents($dir . '/mail.log', $logLine, FILE_APPEND);
    }
}
