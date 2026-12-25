<?php
declare(strict_types=1);

final class NotificationController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $dao = new NotificationDAO();
        $notifications = $dao->listForUser((int)Auth::id());

        $this->render('notifications/index', [
            'pageTitle' => 'Notifications',
            'notifications' => $notifications,
        ]);
    }

    public function markRead(): void
    {
        Auth::requireLogin();
        if ($this->isPost()) {
            Csrf::requireValid();
            (new NotificationDAO())->markRead((int)($_POST['id'] ?? 0), (int)Auth::id());
        }
        redirect('notification/index');
    }

    public function markAllRead(): void
    {
        Auth::requireLogin();
        if ($this->isPost()) {
            Csrf::requireValid();
            (new NotificationDAO())->markAllRead((int)Auth::id());
            Flash::set('success', 'All notifications marked as read.');
        }
        redirect('notification/index');
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if ($this->isPost()) {
            Csrf::requireValid();
            (new NotificationDAO())->delete((int)($_POST['id'] ?? 0), (int)Auth::id());
            Flash::set('success', 'Notification deleted.');
        }
        redirect('notification/index');
    }

    public function clearAll(): void
    {
        Auth::requireLogin();
        if ($this->isPost()) {
            Csrf::requireValid();
            (new NotificationDAO())->clearAll((int)Auth::id());
            Flash::set('success', 'All notifications cleared.');
        }
        redirect('notification/index');
    }
}
