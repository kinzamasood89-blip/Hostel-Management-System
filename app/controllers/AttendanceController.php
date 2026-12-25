<?php
declare(strict_types=1);

final class AttendanceController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['warden', 'admin']);
        $attDate = trim((string)($_GET['att_date'] ?? date('Y-m-d')));
        $fromDate = trim((string)($_GET['from_date'] ?? date('Y-m-d', strtotime('-7 days'))));
        $toDate = trim((string)($_GET['to_date'] ?? date('Y-m-d')));
        $filterStudent = (int)($_GET['student_id'] ?? 0);
        $page = max(1, (int)($_GET['page'] ?? 1));

        $students = (new StudentDAO())->allActive();
        $attDao = new AttendanceDAO();
        $existingForDay = $attDao->getForDate($attDate);

        $studentFilter = $filterStudent > 0 ? $filterStudent : null;
        $total = $attDao->countRecords($studentFilter, $fromDate, $toDate);
        $meta = paginate_meta($total, $page);
        $records = $attDao->listRecords($studentFilter, $fromDate, $toDate, $meta['per_page'], $meta['offset']);

        $this->render('attendance/index', [
            'pageTitle' => 'Attendance Management',
            'attDate' => $attDate,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'filterStudent' => $filterStudent,
            'students' => $students,
            'existingForDay' => $existingForDay,
            'records' => $records,
            'meta' => $meta,
        ]);
    }

    public function mark(): void
    {
        Auth::requireRole(['warden', 'admin']);
        if (!$this->isPost()) {
            redirect('attendance/index');
        }
        Csrf::requireValid();

        $attDate = trim((string)($_POST['att_date'] ?? date('Y-m-d')));
        $statuses = $_POST['status'] ?? [];
        $remarks = $_POST['remarks'] ?? [];

        $v = new Validator();
        $v->date('att_date', $attDate, 'Attendance Date');
        if ($v->fails() || !is_array($statuses) || empty($statuses)) {
            Flash::set('error', 'Invalid attendance date or no students submitted.');
            redirect('attendance/index');
        }

        $entries = [];
        foreach ($statuses as $stuId => $st) {
            if (!in_array($st, ['Present', 'Absent', 'Leave'], true)) {
                continue;
            }
            $entries[(int)$stuId] = [
                'status' => $st,
                'remarks' => trim((string)($remarks[$stuId] ?? '')),
            ];
        }

        (new AttendanceDAO())->saveDayBulk($attDate, $entries, (int)Auth::id());
        Flash::set('success', "Attendance saved for {$attDate}.");
        redirect('attendance/index', ['att_date' => $attDate]);
    }

    public function myAttendance(): void
    {
        Auth::requireRole(['student']);
        $studentId = $this->currentStudentId();
        if (!$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }

        $attDao = new AttendanceDAO();
        $summary = $attDao->studentSummary($studentId);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $total = $attDao->countRecords($studentId);
        $meta = paginate_meta($total, $page);
        $records = $attDao->listRecords($studentId, null, null, $meta['per_page'], $meta['offset']);

        $this->render('attendance/my_attendance', [
            'pageTitle' => 'My Attendance',
            'summary' => $summary,
            'records' => $records,
            'meta' => $meta,
        ]);
    }

    public function delete(): void
    {
        Auth::requireRole(['warden', 'admin']);
        if (!$this->isPost()) {
            redirect('attendance/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        (new AttendanceDAO())->delete($id);
        Flash::set('success', 'Attendance record deleted.');
        redirect('attendance/index');
    }
}
