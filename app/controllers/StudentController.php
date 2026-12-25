<?php
declare(strict_types=1);

final class StudentController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin', 'warden', 'accounts']);
        $search = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $dao = new StudentDAO();
        $total = $dao->countFiltered($search, $status);
        $meta = paginate_meta($total, $page);
        $students = $dao->listFiltered($search, $status, $meta['per_page'], $meta['offset']);

        $this->render('students/index', [
            'pageTitle' => 'Student Records',
            'students' => $students,
            'search' => $search,
            'status' => $status,
            'meta' => $meta,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin']);
        $dao = new StudentDAO();
        $errors = [];
        $old = [
            'roll_no' => '', 'name' => '', 'program' => '', 'phone' => '',
            'guardian_name' => '', 'guardian_phone' => '', 'address' => '',
            'create_login' => '', 'username' => '', 'email' => '',
        ];

        if ($this->isPost()) {
            Csrf::requireValid();
            foreach ($old as $k => $_) {
                $old[$k] = trim((string)($_POST[$k] ?? ''));
            }
            $password = (string)($_POST['password'] ?? '');

            $v = new Validator();
            $v->required('roll_no', $old['roll_no'], 'Roll Number');
            $v->required('name', $old['name'], 'Student Name');
            $v->required('program', $old['program'], 'Program');
            $v->required('phone', $old['phone'], 'Phone');
            $v->phone('phone', $old['phone'], 'Phone');
            $v->required('guardian_name', $old['guardian_name'], 'Guardian Name');
            $v->required('guardian_phone', $old['guardian_phone'], 'Guardian Phone');
            $v->phone('guardian_phone', $old['guardian_phone'], 'Guardian Phone');
            $v->required('address', $old['address'], 'Address');

            if ($old['roll_no'] !== '' && $dao->findByRollNo($old['roll_no'])) {
                $v->addError('roll_no', 'This Roll Number already exists.');
            }

            $createLogin = $old['create_login'] === '1';
            if ($createLogin) {
                $v->required('username', $old['username'], 'Username');
                $v->required('email', $old['email'], 'Email');
                $v->email('email', $old['email'], 'Email');
                if (strlen($password) < 6) {
                    $v->addError('password', 'Password must be at least 6 characters.');
                }
                if ((new UserDAO())->existsUsernameOrEmail($old['username'], $old['email'])) {
                    $v->addError('username', 'Username or email is already taken.');
                }
            }

            if (!$v->fails()) {
                if ($createLogin) {
                    UserFactory::create('student', [
                        'username' => $old['username'],
                        'email' => $old['email'],
                        'password' => $password,
                        'full_name' => $old['name'],
                        'phone' => $old['phone'],
                        'roll_no' => $old['roll_no'],
                        'program' => $old['program'],
                        'guardian_name' => $old['guardian_name'],
                        'guardian_phone' => $old['guardian_phone'],
                        'address' => $old['address'],
                    ]);
                } else {
                    $dao->insert($old);
                }
                Flash::set('success', 'Student record added successfully.');
                redirect('student/index');
            }
            $errors = $v->errors();
        }

        $this->render('students/form', [
            'pageTitle' => 'Add Student',
            'mode' => 'create',
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function edit(): void
    {
        Auth::requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $dao = new StudentDAO();
        $student = $dao->findById($id);
        if (!$student) {
            Flash::set('error', 'Student not found.');
            redirect('student/index');
        }

        $errors = [];
        $old = $student;
        if ($this->isPost()) {
            Csrf::requireValid();
            $old['roll_no'] = trim((string)($_POST['roll_no'] ?? ''));
            $old['name'] = trim((string)($_POST['name'] ?? ''));
            $old['program'] = trim((string)($_POST['program'] ?? ''));
            $old['phone'] = trim((string)($_POST['phone'] ?? ''));
            $old['guardian_name'] = trim((string)($_POST['guardian_name'] ?? ''));
            $old['guardian_phone'] = trim((string)($_POST['guardian_phone'] ?? ''));
            $old['address'] = trim((string)($_POST['address'] ?? ''));
            $old['status'] = trim((string)($_POST['status'] ?? 'Active'));

            $v = new Validator();
            $v->required('roll_no', $old['roll_no'], 'Roll Number');
            $v->required('name', $old['name'], 'Student Name');
            $v->required('program', $old['program'], 'Program');
            $v->required('phone', $old['phone'], 'Phone');
            $v->phone('phone', $old['phone'], 'Phone');
            $v->required('guardian_name', $old['guardian_name'], 'Guardian Name');
            $v->required('guardian_phone', $old['guardian_phone'], 'Guardian Phone');
            $v->phone('guardian_phone', $old['guardian_phone'], 'Guardian Phone');
            $v->required('address', $old['address'], 'Address');
            $v->inList('status', $old['status'], ['Active', 'Inactive'], 'Status');

            if ($old['roll_no'] !== '' && $dao->findByRollNo($old['roll_no'], $id)) {
                $v->addError('roll_no', 'This Roll Number is used by another student.');
            }

            if (!$v->fails()) {
                $dao->update($id, $old);
                Flash::set('success', 'Student record updated.');
                redirect('student/index');
            }
            $errors = $v->errors();
        }

        $this->render('students/form', [
            'pageTitle' => 'Edit Student',
            'mode' => 'edit',
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function view(): void
    {
        Auth::requireRole(['admin', 'warden', 'accounts']);
        $id = (int)($_GET['id'] ?? 0);
        $student = (new StudentDAO())->findById($id);
        if (!$student) {
            Flash::set('error', 'Student not found.');
            redirect('student/index');
        }
        $fees = (new FeeDAO())->listFiltered('', $id, 20, 0);
        $attSummary = (new AttendanceDAO())->studentSummary($id);

        $this->render('students/view', [
            'pageTitle' => 'Student Profile: ' . $student['name'],
            'student' => $student,
            'fees' => $fees,
            'attSummary' => $attSummary,
        ]);
    }

    public function toggleStatus(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('student/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $dao = new StudentDAO();
        $student = $dao->findById($id);
        if ($student) {
            $newStatus = ($student['status'] === 'Active') ? 'Inactive' : 'Active';
            $dao->setStatus($id, $newStatus);
            Flash::set('success', "Student status changed to {$newStatus}.");
        }
        redirect('student/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('student/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new StudentDAO())->delete($id);
            Flash::set('success', 'Student record and related data deleted.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('student/index');
    }
}
