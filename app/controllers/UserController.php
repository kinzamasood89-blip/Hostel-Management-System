<?php
declare(strict_types=1);

final class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $dao = new UserDAO();
        $total = $dao->countAll();
        $meta = paginate_meta($total, $page);
        $users = $dao->listAll($meta['per_page'], $meta['offset']);
        $roles = $dao->allRoles();

        $this->render('users/index', [
            'pageTitle' => 'User Accounts',
            'users' => $users,
            'roles' => $roles,
            'meta' => $meta,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('user/index');
        }
        Csrf::requireValid();

        $role = trim((string)($_POST['role'] ?? ''));
        $username = trim((string)($_POST['username'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $rollNo = trim((string)($_POST['roll_no'] ?? ''));
        $designation = trim((string)($_POST['designation'] ?? ''));

        $v = new Validator();
        $v->inList('role', $role, ['admin', 'warden', 'accounts', 'security', 'student'], 'Role');
        $v->required('username', $username, 'Username');
        $v->required('email', $email, 'Email');
        $v->email('email', $email, 'Email');
        $v->required('full_name', $fullName, 'Full Name');
        $v->phone('phone', $phone, 'Phone');
        if (strlen($password) < 6) {
            $v->addError('password', 'Password must be at least 6 characters.');
        }
        if ((new UserDAO())->existsUsernameOrEmail($username, $email)) {
            $v->addError('username', 'Username or email already exists.');
        }
        if ($role === 'student') {
            $v->required('roll_no', $rollNo, 'Roll Number');
            if ($rollNo !== '' && (new StudentDAO())->findByRollNo($rollNo)) {
                $v->addError('roll_no', 'Roll Number already exists.');
            }
        }

        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('user/index');
        }

        try {
            UserFactory::create($role, [
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'full_name' => $fullName,
                'phone' => $phone,
                'roll_no' => $rollNo,
                'designation' => $designation,
            ]);
            Flash::set('success', "User '{$username}' ({$role}) created.");
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('user/index');
    }

    public function toggleActive(): void
    {
        Auth::requireRole(['admin']);
        if ($this->isPost()) {
            Csrf::requireValid();
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)Auth::id()) {
                Flash::set('error', 'You cannot deactivate your own logged-in account.');
                redirect('user/index');
            }
            $dao = new UserDAO();
            $u = $dao->findById($id);
            if ($u) {
                $next = ((int)$u['is_active'] === 1) ? 0 : 1;
                $dao->toggleActive($id, $next);
                Flash::set('success', 'User account status updated.');
            }
        }
        redirect('user/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('user/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new UserDAO())->deleteStaff($id, (int)Auth::id());
            Flash::set('success', 'Staff account deleted.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('user/index');
    }
}
