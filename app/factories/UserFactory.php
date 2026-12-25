<?php
declare(strict_types=1);

final class UserFactory
{
    public static function create(string $roleName, array $data): int
    {
        $pdo = Database::getInstance()->getConnection();
        $userDao = new UserDAO();
        $role = $userDao->findRoleByName($roleName);
        if (!$role) {
            throw new InvalidArgumentException("Unknown role: {$roleName}");
        }

        $ownTx = !$pdo->inTransaction();
        if ($ownTx) {
            $pdo->beginTransaction();
        }
        try {
            $userId = $userDao->insert([
                'username' => trim((string)$data['username']),
                'email' => trim((string)$data['email']),
                'password_hash' => password_hash((string)$data['password'], PASSWORD_BCRYPT),
                'role_id' => (int)$role['id'],
                'full_name' => trim((string)$data['full_name']),
                'phone' => trim((string)($data['phone'] ?? '')),
                'is_active' => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ]);

            if ($roleName === 'student') {
                if (!empty($data['student_id'])) {
                    (new StudentDAO())->linkUser((int)$data['student_id'], $userId);
                } else {
                    (new StudentDAO())->insert([
                        'user_id' => $userId,
                        'roll_no' => trim((string)$data['roll_no']),
                        'name' => trim((string)$data['full_name']),
                        'program' => trim((string)($data['program'] ?? 'BSCS')),
                        'phone' => trim((string)($data['phone'] ?? '')),
                        'guardian_name' => trim((string)($data['guardian_name'] ?? 'Guardian')),
                        'guardian_phone' => trim((string)($data['guardian_phone'] ?? '03000000000')),
                        'address' => trim((string)($data['address'] ?? 'Chakwal')),
                        'status' => 'Active',
                    ]);
                }
            } else {
                $staffCode = !empty($data['staff_code'])
                    ? trim((string)$data['staff_code'])
                    : strtoupper(substr($roleName, 0, 3)) . '-' . str_pad((string)$userId, 3, '0', STR_PAD_LEFT);
                $designation = !empty($data['designation'])
                    ? trim((string)$data['designation'])
                    : ucfirst($roleName) . ' Staff';
                $stmt = $pdo->prepare('INSERT INTO staff (user_id, staff_code, designation) VALUES (?, ?, ?)');
                $stmt->execute([$userId, $staffCode, $designation]);
            }

            if ($ownTx) {
                $pdo->commit();
            }
            return $userId;
        } catch (Throwable $e) {
            if ($ownTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
