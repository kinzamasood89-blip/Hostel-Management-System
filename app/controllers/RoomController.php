<?php
declare(strict_types=1);

final class RoomController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin', 'warden']);
        $status = trim((string)($_GET['status'] ?? ''));
        $page = max(1, (int)($_GET['page'] ?? 1));

        $dao = new RoomDAO();
        $total = $dao->countFiltered($status);
        $meta = paginate_meta($total, $page);
        $rooms = $dao->listFiltered($status, $meta['per_page'], $meta['offset']);
        $counts = $dao->countsByStatus();

        $this->render('rooms/index', [
            'pageTitle' => 'Room Management',
            'rooms' => $rooms,
            'status' => $status,
            'meta' => $meta,
            'counts' => $counts,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin']);
        $dao = new RoomDAO();
        $errors = [];
        $old = ['room_no' => '', 'capacity' => '2', 'status' => 'Available'];

        if ($this->isPost()) {
            Csrf::requireValid();
            $old['room_no'] = trim((string)($_POST['room_no'] ?? ''));
            $old['capacity'] = trim((string)($_POST['capacity'] ?? ''));
            $old['status'] = trim((string)($_POST['status'] ?? 'Available'));

            $v = new Validator();
            $v->required('room_no', $old['room_no'], 'Room Number');
            $v->positiveInt('capacity', $old['capacity'], 'Capacity', 1, 12);
            $v->inList('status', $old['status'], ['Available', 'Maintenance'], 'Status');
            if ($old['room_no'] !== '' && $dao->findByRoomNo($old['room_no'])) {
                $v->addError('room_no', 'Room number already exists.');
            }

            if (!$v->fails()) {
                $dao->insert($old['room_no'], (int)$old['capacity'], $old['status']);
                Flash::set('success', 'Room created successfully.');
                redirect('room/index');
            }
            $errors = $v->errors();
        }

        $this->render('rooms/form', [
            'pageTitle' => 'Add Room',
            'mode' => 'create',
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function edit(): void
    {
        Auth::requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $dao = new RoomDAO();
        $room = $dao->findById($id);
        if (!$room) {
            Flash::set('error', 'Room not found.');
            redirect('room/index');
        }

        $errors = [];
        $old = $room;
        if ($this->isPost()) {
            Csrf::requireValid();
            $old['room_no'] = trim((string)($_POST['room_no'] ?? ''));
            $old['capacity'] = trim((string)($_POST['capacity'] ?? ''));
            $old['status'] = trim((string)($_POST['status'] ?? $room['status']));

            $v = new Validator();
            $v->required('room_no', $old['room_no'], 'Room Number');
            $v->positiveInt('capacity', $old['capacity'], 'Capacity', 1, 12);
            $v->inList('status', $old['status'], ['Available', 'Occupied', 'Maintenance'], 'Status');
            if ($old['room_no'] !== '' && $dao->findByRoomNo($old['room_no'], $id)) {
                $v->addError('room_no', 'Another room already uses that number.');
            }
            if ((int)$old['capacity'] < (int)$room['occupied_beds']) {
                $v->addError('capacity', 'Capacity cannot be less than occupied beds (' . $room['occupied_beds'] . ').');
            }

            if (!$v->fails()) {
                $dao->update($id, $old['room_no'], (int)$old['capacity'], $old['status']);
                Flash::set('success', 'Room updated successfully.');
                redirect('room/index');
            }
            $errors = $v->errors();
        }

        $this->render('rooms/form', [
            'pageTitle' => 'Edit Room ' . $room['room_no'],
            'mode' => 'edit',
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function delete(): void
    {
        Auth::requireRole(['admin']);
        if (!$this->isPost()) {
            redirect('room/index');
        }
        Csrf::requireValid();
        $id = (int)($_POST['id'] ?? 0);
        try {
            (new RoomDAO())->delete($id);
            Flash::set('success', 'Room deleted successfully.');
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
        }
        redirect('room/index');
    }
}
