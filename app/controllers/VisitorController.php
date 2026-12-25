<?php
declare(strict_types=1);

final class VisitorController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['security', 'admin', 'student']);
        $role = Auth::role();
        $date = trim((string)($_GET['visit_date'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $studentId = ($role === 'student') ? $this->currentStudentId() : null;
        if ($role === 'student' && !$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }

        $dao = new VisitorDAO();
        $total = $dao->countFiltered($date, $status, $studentId);
        $meta = paginate_meta($total, $page);
        $visitors = $dao->listFiltered($date, $status, $studentId, $meta['per_page'], $meta['offset']);
        $students = ($role !== 'student') ? (new StudentDAO())->allActive() : [];

        $this->render('visitors/index', [
            'pageTitle' => $role === 'student' ? 'My Registered Visitors' : 'Visitor Management',
            'visitors' => $visitors,
            'students' => $students,
            'date' => $date,
            'status' => $status,
            'meta' => $meta,
            'role' => $role,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['security', 'admin', 'student']);
        if (!$this->isPost()) {
            redirect('visitor/index');
        }
        Csrf::requireValid();

        $role = Auth::role();
        $studentId = ($role === 'student') ? (int)$this->currentStudentId() : (int)($_POST['student_id'] ?? 0);
        $name = trim((string)($_POST['visitor_name'] ?? ''));
        $phone = trim((string)($_POST['visitor_phone'] ?? ''));
        $purpose = trim((string)($_POST['purpose'] ?? ''));
        $visitDate = trim((string)($_POST['visit_date'] ?? date('Y-m-d')));
        $checkInNow = ($role !== 'student' && !empty($_POST['check_in_now']));

        $v = new Validator();
        $v->positiveInt('student_id', $studentId, 'Student', 1, 999999);
        $v->required('visitor_name', $name, 'Visitor Name');
        $v->required('visitor_phone', $phone, 'Visitor Phone');
        $v->phone('visitor_phone', $phone, 'Visitor Phone');
        $v->required('purpose', $purpose, 'Purpose');
        $v->date('visit_date', $visitDate, 'Visit Date');

        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('visitor/index');
        }

        (new VisitorDAO())->create([
            'visitor_name' => $name,
            'visitor_phone' => $phone,
            'student_id' => $studentId,
            'purpose' => $purpose,
            'visit_date' => $visitDate,
            'time_in' => $checkInNow ? date('H:i:s') : null,
            'registered_by' => (int)Auth::id(),
            'status' => $checkInNow ? 'Checked In' : 'Expected',
        ]);

        Flash::set('success', 'Visitor record saved.');
        redirect('visitor/index');
    }

    public function checkIn(): void
    {
        Auth::requireRole(['security', 'admin']);
        if ($this->isPost()) {
            Csrf::requireValid();
            (new VisitorDAO())->checkIn((int)($_POST['id'] ?? 0));
            Flash::set('success', 'Visitor checked in.');
        }
        redirect('visitor/index');
    }

    public function checkOut(): void
    {
        Auth::requireRole(['security', 'admin']);
        if ($this->isPost()) {
            Csrf::requireValid();
            (new VisitorDAO())->checkOut((int)($_POST['id'] ?? 0));
            Flash::set('success', 'Visitor checked out.');
        }
        redirect('visitor/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['security', 'admin', 'student']);
        if (!$this->isPost()) {
            redirect('visitor/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $dao = new VisitorDAO();
        $visitor = $dao->findById($id);
        if (!$visitor) {
            Flash::set('error', 'Visitor record not found.');
            redirect('visitor/index');
        }
        if (Auth::role() === 'student') {
            if ((int)$visitor['student_id'] !== $this->currentStudentId()) {
                Auth::requireRole(['security', 'admin']);
            }
            if ($visitor['status'] !== 'Expected') {
                Flash::set('error', 'Only Expected visitor registrations can be deleted.');
                redirect('visitor/index');
            }
        }
        $dao->delete($id);
        Flash::set('success', 'Visitor record deleted.');
        redirect('visitor/index');
    }
}
