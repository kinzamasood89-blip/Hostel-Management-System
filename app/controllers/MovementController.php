<?php
declare(strict_types=1);

final class MovementController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['security', 'admin']);
        $students = (new StudentDAO())->allActive();
        $dao = new MovementDAO();
        $movements = $dao->latestMovements(30);
        $states = $dao->currentStudentStates();

        $this->render('movements/index', [
            'pageTitle' => 'Student Gate Movements (IN/OUT)',
            'students' => $students,
            'movements' => $movements,
            'states' => $states,
        ]);
    }

    public function log(): void
    {
        Auth::requireRole(['security', 'admin']);
        if (!$this->isPost()) {
            redirect('movement/index');
        }
        Csrf::requireValid();

        $studentId = (int)($_POST['student_id'] ?? 0);
        $direction = trim((string)($_POST['direction'] ?? ''));
        $note = trim((string)($_POST['note'] ?? ''));

        $v = new Validator();
        $v->positiveInt('student_id', $studentId, 'Student', 1, 999999);
        $v->inList('direction', $direction, ['IN', 'OUT'], 'Direction');

        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('movement/index');
        }

        (new MovementDAO())->log($studentId, $direction, (int)Auth::id(), $note);
        Flash::set('success', "Student {$direction} movement recorded.");
        redirect('movement/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['security', 'admin']);
        if (!$this->isPost()) {
            redirect('movement/index');
        }
        Csrf::requireValid();
        (new MovementDAO())->delete((int)($_POST['id'] ?? 0));
        Flash::set('success', 'Movement entry deleted.');
        redirect('movement/index');
    }
}
