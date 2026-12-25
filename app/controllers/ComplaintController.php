<?php
declare(strict_types=1);

final class ComplaintController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin', 'warden', 'student']);
        $role = Auth::role();
        $status = trim((string)($_GET['status'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $studentId = ($role === 'student') ? $this->currentStudentId() : null;
        if ($role === 'student' && !$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }

        $dao = new ComplaintDAO();
        $total = $dao->countFiltered($status, $studentId);
        $meta = paginate_meta($total, $page);
        $complaints = $dao->listFiltered($status, $studentId, $meta['per_page'], $meta['offset']);

        $this->render('complaints/index', [
            'pageTitle' => $role === 'student' ? 'My Complaints' : 'Complaint Management',
            'complaints' => $complaints,
            'status' => $status,
            'meta' => $meta,
            'role' => $role,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['student']);
        $studentId = $this->currentStudentId();
        if (!$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }

        $errors = [];
        $old = ['category' => 'Room', 'subject' => '', 'description' => ''];
        if ($this->isPost()) {
            Csrf::requireValid();
            $old['category'] = trim((string)($_POST['category'] ?? ''));
            $old['subject'] = trim((string)($_POST['subject'] ?? ''));
            $old['description'] = trim((string)($_POST['description'] ?? ''));

            $v = new Validator();
            $v->inList('category', $old['category'], ['Hostel Services', 'Room', 'Facilities', 'Other'], 'Category');
            $v->required('subject', $old['subject'], 'Subject');
            $v->required('description', $old['description'], 'Description');

            if (!$v->fails()) {
                (new ComplaintDAO())->create($studentId, $old['category'], $old['subject'], $old['description']);
                Flash::set('success', 'Complaint submitted successfully.');
                redirect('complaint/index');
            }
            $errors = $v->errors();
        }

        $this->render('complaints/create', [
            'pageTitle' => 'Submit Complaint',
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function view(): void
    {
        Auth::requireRole(['admin', 'warden', 'student']);
        $id = (int)($_GET['id'] ?? 0);
        $dao = new ComplaintDAO();
        $complaint = $dao->findById($id);
        if (!$complaint) {
            Flash::set('error', 'Complaint not found.');
            redirect('complaint/index');
        }
        if (Auth::role() === 'student' && (int)$complaint['student_id'] !== $this->currentStudentId()) {
            Auth::requireRole(['admin', 'warden']);
        }

        $this->render('complaints/view', [
            'pageTitle' => 'Complaint #' . $complaint['id'],
            'complaint' => $complaint,
            'role' => Auth::role(),
        ]);
    }

    public function updateStatus(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('complaint/index');
        }
        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? ''));
        $remarks = trim((string)($_POST['remarks'] ?? ''));

        $v = new Validator();
        $v->inList('status', $status, ['Pending', 'In Progress', 'Resolved'], 'Status');
        if ($v->fails()) {
            Flash::set('error', 'Invalid status selected.');
            redirect('complaint/view', ['id' => $id]);
        }

        try {
            (new ComplaintDAO())->updateStatus($id, $status, $remarks, (int)Auth::id());
            Flash::set('success', 'Complaint status updated and student notified.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('complaint/view', ['id' => $id]);
    }

    public function delete(): void
    {
        Auth::requireRole(['admin', 'student']);
        if (!$this->isPost()) {
            redirect('complaint/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        $dao = new ComplaintDAO();
        $complaint = $dao->findById($id);
        if (!$complaint) {
            Flash::set('error', 'Complaint not found.');
            redirect('complaint/index');
        }
        if (Auth::role() === 'student') {
            if ((int)$complaint['student_id'] !== $this->currentStudentId()) {
                Auth::requireRole(['admin']);
            }
            if ($complaint['status'] !== 'Pending') {
                Flash::set('error', 'Only Pending complaints can be deleted.');
                redirect('complaint/index');
            }
        }
        $dao->delete($id);
        Flash::set('success', 'Complaint deleted.');
        redirect('complaint/index');
    }
}
