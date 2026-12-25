<?php
declare(strict_types=1);

final class AllocationController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin', 'warden']);
        $roomDao = new RoomDAO();
        $studentDao = new StudentDAO();
        $allocDao = new AllocationDAO();

        $availableRooms = $roomDao->availableRooms();
        $eligibleStudents = $studentDao->unallocatedActive();
        $pendingApps = $allocDao->listPendingApplications();

        $strategyName = ($_GET['strategy'] ?? 'least') === 'first' ? 'first' : 'least';
        $strategy = $strategyName === 'first' ? new FirstAvailableStrategy() : new LeastOccupiedStrategy();
        $suggestedRoom = $strategy->suggest($availableRooms);

        $page = max(1, (int)($_GET['page'] ?? 1));
        $total = $allocDao->countAllocations('Active');
        $meta = paginate_meta($total, $page);
        $allocations = $allocDao->listAllocations('Active', $meta['per_page'], $meta['offset']);

        $this->render('allocations/index', [
            'pageTitle' => 'Room Allocation',
            'availableRooms' => $availableRooms,
            'eligibleStudents' => $eligibleStudents,
            'pendingApps' => $pendingApps,
            'suggestedRoom' => $suggestedRoom,
            'strategyName' => $strategyName,
            'allocations' => $allocations,
            'meta' => $meta,
        ]);
    }

    public function assign(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('allocation/index');
        }
        Csrf::requireValid();

        $roomId = (int)($_POST['room_id'] ?? 0);
        $studentId = (int)($_POST['student_id'] ?? 0);
        if ($roomId <= 0 || $studentId <= 0) {
            Flash::set('error', 'Please select both an available room and an active student.');
            redirect('allocation/index');
        }

        try {
            (new AllocationDAO())->assignRoom($studentId, $roomId, (int)Auth::id());
            Flash::set('success', 'Room allocated successfully.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('allocation/index');
    }

    public function vacate(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('allocation/index');
        }
        Csrf::requireValid();

        $allocationId = (int)($_POST['allocation_id'] ?? 0);
        try {
            (new AllocationDAO())->vacate($allocationId);
            Flash::set('success', 'Student vacated from room. Bed capacity updated.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('allocation/index');
    }

    public function processApplication(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('allocation/index');
        }
        Csrf::requireValid();

        $appId = (int)($_POST['application_id'] ?? 0);
        $decision = trim((string)($_POST['decision'] ?? ''));
        $roomId = (int)($_POST['room_id'] ?? 0);
        $remarks = trim((string)($_POST['remarks'] ?? ''));

        $allocDao = new AllocationDAO();
        $app = $allocDao->findApplicationById($appId);
        if (!$app || $app['status'] !== 'Pending') {
            Flash::set('error', 'Pending application not found.');
            redirect('allocation/index');
        }

        try {
            if ($decision === 'Approve') {
                $targetRoomId = $roomId > 0 ? $roomId : (int)($app['preferred_room_id'] ?? 0);
                if ($targetRoomId <= 0) {
                    throw new RuntimeException('Please choose an available room to approve this application.');
                }
                $allocDao->assignRoom((int)$app['student_id'], $targetRoomId, (int)Auth::id());
                $allocDao->processApplication($appId, 'Approved', (int)Auth::id(), $remarks ?: 'Approved and allocated.');
                Flash::set('success', 'Application approved and room assigned.');
            } elseif ($decision === 'Reject') {
                $allocDao->processApplication($appId, 'Rejected', (int)Auth::id(), $remarks ?: 'Application rejected.');
                Flash::set('success', 'Application rejected.');
            } else {
                Flash::set('error', 'Invalid decision.');
            }
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('allocation/index');
    }

    public function myRoom(): void
    {
        Auth::requireRole(['student']);
        $studentId = $this->currentStudentId();
        if (!$studentId) {
            Flash::set('error', 'Student profile not linked to your account.');
            redirect('dashboard/index');
        }

        $allocDao = new AllocationDAO();
        $allocation = $allocDao->getActiveForStudent($studentId);
        $applications = $allocDao->listApplicationsForStudent($studentId);
        $availableRooms = (new RoomDAO())->availableRooms();

        $this->render('allocations/my_room', [
            'pageTitle' => 'My Room',
            'allocation' => $allocation,
            'applications' => $applications,
            'availableRooms' => $availableRooms,
        ]);
    }

    public function apply(): void
    {
        Auth::requireRole(['student']);
        if (!$this->isPost()) {
            redirect('allocation/myRoom');
        }
        Csrf::requireValid();

        $studentId = $this->currentStudentId();
        if (!$studentId) {
            Flash::set('error', 'Student profile not linked.');
            redirect('dashboard/index');
        }

        $allocDao = new AllocationDAO();
        if ($allocDao->getActiveForStudent($studentId)) {
            Flash::set('error', 'You already have an active room allocation.');
            redirect('allocation/myRoom');
        }

        $preferredRoomId = (int)($_POST['preferred_room_id'] ?? 0);
        $remarks = trim((string)($_POST['remarks'] ?? ''));

        try {
            $allocDao->createApplication($studentId, $preferredRoomId > 0 ? $preferredRoomId : null, $remarks);
            Flash::set('success', 'Room application submitted.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('allocation/myRoom');
    }

    public function deleteApplication(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('allocation/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['application_id'] ?? 0);
        try {
            (new AllocationDAO())->deleteApplication($id);
            Flash::set('success', 'Room application deleted.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('allocation/index');
    }
}
