<?php
declare(strict_types=1);

final class FacilityController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin', 'warden']);
        $dao = new FacilityDAO();
        $facilities = $dao->allFacilities();
        $maintenance = $dao->listMaintenance();

        $this->render('facilities/index', [
            'pageTitle' => 'Facilities & Maintenance',
            'facilities' => $facilities,
            'maintenance' => $maintenance,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();

        $name = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'Working'));

        $v = new Validator();
        $v->required('name', $name, 'Facility Name');
        $v->inList('status', $status, ['Working', 'Under Maintenance', 'Out of Order'], 'Status');
        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('facility/index');
        }

        (new FacilityDAO())->insertFacility($name, $description, $status);
        Flash::set('success', 'Facility added.');
        redirect('facility/index');
    }

    public function edit(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'Working'));

        $v = new Validator();
        $v->positiveInt('id', $id, 'Facility', 1, 999999);
        $v->required('name', $name, 'Facility Name');
        $v->inList('status', $status, ['Working', 'Under Maintenance', 'Out of Order'], 'Status');
        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('facility/index');
        }

        (new FacilityDAO())->updateFacility($id, $name, $description, $status);
        Flash::set('success', 'Facility updated.');
        redirect('facility/index');
    }

    public function addMaintenance(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();

        $facilityId = (int)($_POST['facility_id'] ?? 0);
        $issue = trim((string)($_POST['issue'] ?? ''));
        $status = trim((string)($_POST['status'] ?? 'Open'));
        $reportedOn = trim((string)($_POST['reported_on'] ?? date('Y-m-d')));

        $v = new Validator();
        $v->positiveInt('facility_id', $facilityId, 'Facility', 1, 999999);
        $v->required('issue', $issue, 'Issue');
        $v->inList('status', $status, ['Open', 'In Progress', 'Done'], 'Status');
        $v->date('reported_on', $reportedOn, 'Reported Date');
        if ($v->fails()) {
            Flash::set('error', implode(' ', $v->errors()));
            redirect('facility/index');
        }

        (new FacilityDAO())->addMaintenance($facilityId, $issue, $status, $reportedOn, $status === 'Done' ? date('Y-m-d') : null, (int)Auth::id());
        Flash::set('success', 'Maintenance record added.');
        redirect('facility/index');
    }

    public function updateMaintenance(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();

        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['status'] ?? 'Open'));
        if (!in_array($status, ['Open', 'In Progress', 'Done'], true)) {
            Flash::set('error', 'Invalid status.');
            redirect('facility/index');
        }

        (new FacilityDAO())->updateMaintenanceStatus($id, $status, (int)Auth::id());
        Flash::set('success', 'Maintenance status updated.');
        redirect('facility/index');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();
        (new FacilityDAO())->deleteFacility((int)($_POST['id'] ?? 0));
        Flash::set('success', 'Facility and its maintenance records deleted.');
        redirect('facility/index');
    }

    public function deleteMaintenance(): void
    {
        Auth::requireRole(['admin', 'warden']);
        if (!$this->isPost()) {
            redirect('facility/index');
        }
        Csrf::requireValid();
        (new FacilityDAO())->deleteMaintenance((int)($_POST['id'] ?? 0));
        Flash::set('success', 'Maintenance record deleted.');
        redirect('facility/index');
    }
}
