<?php
declare(strict_types=1);

abstract class Controller
{
    protected function render(string $view, array $data = [], bool $useLayout = true): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__) . '/app/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View not found: {$view}");
        }
        if ($useLayout) {
            require dirname(__DIR__) . '/app/views/layout/header.php';
            require $viewFile;
            require dirname(__DIR__) . '/app/views/layout/footer.php';
        } else {
            require $viewFile;
        }
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function currentStudentId(): ?int
    {
        $userId = Auth::id();
        if (!$userId) {
            return null;
        }
        $student = (new StudentDAO())->findByUserId($userId);
        return $student ? (int)$student['id'] : null;
    }
}
