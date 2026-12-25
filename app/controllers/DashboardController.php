<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $role = Auth::role();

        if ($role === 'student') {
            $studentId = $this->currentStudentId();
            $alloc = $studentId ? (new AllocationDAO())->getActiveForStudent($studentId) : null;
            $fees = $studentId ? (new FeeDAO())->listFiltered('', $studentId, 5, 0) : [];
            $attSummary = $studentId ? (new AttendanceDAO())->studentSummary($studentId) : ['total' => 0, 'present' => 0, 'percentage' => 0];
            $openComplaints = $studentId ? (new ComplaintDAO())->countFiltered('Pending', $studentId) : 0;

            $this->render('dashboard/index', [
                'pageTitle' => 'Student Dashboard',
                'role' => $role,
                'allocation' => $alloc,
                'recentFees' => $fees,
                'attSummary' => $attSummary,
                'openComplaints' => $openComplaints,
            ]);
            return;
        }

        $roomCounts = (new RoomDAO())->countsByStatus();
        $pendingDuesAmount = (new FeeDAO())->totalPendingDuesAmount();
        $pendingDuesCount = (new FeeDAO())->countPendingDues();
        $openComplaints = (new ComplaintDAO())->countOpen();
        $todayVisitors = (new VisitorDAO())->countToday();
        $totalStudents = (new StudentDAO())->countFiltered('', 'Active');
        $pendingApps = count((new AllocationDAO())->listPendingApplications());

        $this->render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'role' => $role,
            'roomCounts' => $roomCounts,
            'pendingDuesAmount' => $pendingDuesAmount,
            'pendingDuesCount' => $pendingDuesCount,
            'openComplaints' => $openComplaints,
            'todayVisitors' => $todayVisitors,
            'totalStudents' => $totalStudents,
            'pendingApps' => $pendingApps,
        ]);
    }
}
