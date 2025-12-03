<?php
// config and session
include "config/db.php";
session_start();

$success = "";
$error = "";

// helper: safe HTML output
function h($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
// --------------------
// Handle POST actions
// --------------------
// Add Assignment 
if (isset($_POST['addAssignment'])) {
    $studentId = $_POST['student_id'] ?? null;
    $roomId    = $_POST['room_id'] ?? null;
    $floorId   = $_POST['floor_id'] ?? null;
    $startDate = $_POST['start_date'] ?? null;
    $endDate   = $_POST['end_date'] ?? null;
    $status    = $_POST['status'] ?? 'active';

    if (!$studentId || !$roomId || !$floorId || !$startDate) {
        $error = "Student, Room, Floor and Start Date are required.";
    } else {
        // Corrected INSERT: added missing comma between columns and fixed param placeholders
        $stmt = $conn->prepare("INSERT INTO room_assignment (student_id, room_id, floor_id, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            // types: i = int, s = string
            $stmt->bind_param("iiisss", $studentId, $roomId, $floorId, $startDate, $endDate, $status);
            if ($stmt->execute()) {
                $success = "Assignment added successfully.";
            } else {
                $error = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Update Assignment 
if (isset($_POST['updateAssignment'])) {
    $id        = $_POST['assignment_id'] ?? null;
    $studentId = $_POST['student_id'] ?? null;
    $roomId    = $_POST['room_id'] ?? null;
    $floorId   = $_POST['floor_id'] ?? null;
    $startDate = $_POST['start_date'] ?? null;
    $endDate   = $_POST['end_date'] ?? null;
    $status    = $_POST['status'] ?? 'active';

    if (!$id || !$studentId || !$roomId || !$floorId || !$startDate) {
        $error = "All fields are required for update.";
    } else {
        // Corrected UPDATE: added missing commas between assignments
        $stmt = $conn->prepare("UPDATE room_assignment SET student_id = ?, room_id = ?, floor_id = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?");
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            // types: student_id(int), room_id(int), floor_id(int), start_date(string), end_date(string), status(string), id(int)
            $stmt->bind_param("iiisssi", $studentId, $roomId, $floorId, $startDate, $endDate, $status, $id);
            if ($stmt->execute()) {
                $success = "Assignment updated successfully.";
            } else {
                $error = "Update failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Delete Assignment 
if (isset($_POST['deleteAssignment'])) {
    $id = $_POST['delete_id'] ?? null;
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM room_assignment WHERE id = ?");
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $success = "Assignment deleted successfully.";
            } else {
                $error = "Delete failed: " . $stmt->error;
            }
            $stmt->close();
        }
    } else {
        $error = "Invalid assignment id for delete.";
    }
}


// Fetch reference data once into PHP arrays (avoid data_seek problems)
// --------------------
$studentsArr = [];
$res = $conn->query("SELECT id, name FROM student ORDER BY name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $studentsArr[] = $row;
    }
    $res->free();
} else {
    // You may want to log this instead of showing to users in production
    $error = $error ?: "Failed to load students: " . $conn->error;
}

$roomsArr = [];
$res = $conn->query("SELECT id, room_number FROM room ORDER BY room_number ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $roomsArr[] = $row;
    }
    $res->free();
} else {
    $error = $error ?: "Failed to load rooms: " . $conn->error;
}

$floorsArr = [];
$res = $conn->query("SELECT id, floor_number FROM floor ORDER BY floor_number ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $floorsArr[] = $row;
    }
    $res->free();
} else {
    $error = $error ?: "Failed to load floors: " . $conn->error;
}

// --------------------
// Fetch assignments with proper JOIN (select assignment fields too)
// --------------------
$assignmentsSql = "
    SELECT
        ra.id,
        ra.student_id,
        ra.room_id,
        ra.floor_id,
        ra.start_date,
        ra.end_date,
        ra.status,
        ra.created_at,
        s.name AS student_name,
        r.room_number,
        f.floor_number
    FROM room_assignment ra
    LEFT JOIN student s ON ra.student_id = s.id
    LEFT JOIN room r    ON ra.room_id    = r.id
    LEFT JOIN floor f   ON ra.floor_id   = f.id
    ORDER BY s.name ASC
";

$assignments = $conn->query($assignmentsSql);
if (!$assignments) {
    $error = $error ?: "Failed to load assignments: " . $conn->error;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Room Assignments</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">

        <h2 class="mb-3">Room Assignments</h2>

        <?php if ($success): ?>
        <div class="alert alert-success"><?= h($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div><strong>Assignments</strong></div>
                <div>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Add
                        Assignment</button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th>#</th>
                                <th>Student</th>
                                <th>Room</th>
                                <th>Floor</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($assignments && $assignments->num_rows): ?>
                            <?php while ($r = $assignments->fetch_assoc()): ?>
                            <tr class="text-center">
                                <td><?= h($r['id']) ?></td>
                                <td class="text-start"><?= h($r['student_name']) ?></td>
                                <td><?= h($r['room_number']) ?></td>
                                <td><?= h($r['floor_number']) ?></td>
                                <td><?= h($r['start_date']) ?></td>
                                <td><?= h($r['end_date']) ?></td>
                                <td>
                                    <?php
                      $badge = 'secondary';
                      if (isset($r['status'])) {
                        if ($r['status'] === 'active') $badge = 'success';
                        if ($r['status'] === 'completed') $badge = 'primary';
                        if ($r['status'] === 'shifted') $badge = 'warning';
                      }
                    ?>
                                    <span class="badge bg-<?= h($badge) ?>"><?= h(ucfirst($r['status'] ?? '')) ?></span>
                                </td>
                                <td><?= h($r['created_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning me-1 editBtn" type="button"
                                        data-id="<?= h($r['id']) ?>" data-student="<?= h($r['student_id']) ?>"
                                        data-room="<?= h($r['room_id']) ?>" data-floor="<?= h($r['floor_id']) ?>"
                                        data-start="<?= h($r['start_date']) ?>" data-end="<?= h($r['end_date']) ?>"
                                        data-status="<?= h($r['status']) ?>">
                                        Edit
                                    </button>

                                    <form method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this assignment?');">
                                        <input type="hidden" name="delete_id" value="<?= h($r['id']) ?>">
                                        <button type="submit" name="deleteAssignment"
                                            class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted p-4">No assignments found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ADD Modal -->
        <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" novalidate>
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-white">Add Room Assignment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Student</label>
                                    <select name="student_id" class="form-select" required>
                                        <option value="">Select student</option>
                                        <?php foreach ($studentsArr as $s): ?>
                                        <option value="<?= h($s['id']) ?>"><?= h($s['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Room</label>
                                    <select name="room_id" class="form-select" required>
                                        <option value="">Select room</option>
                                        <?php foreach ($roomsArr as $rm): ?>
                                        <option value="<?= h($rm['id']) ?>"><?= h($rm['room_number']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Floor</label>
                                    <select name="floor_id" class="form-select" required>
                                        <option value="">Select Floor</option>
                                        <?php foreach ($floorsArr as $flr): ?>
                                        <option value="<?= h($flr['id']) ?>"><?= h($flr['floor_number']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">End Date (optional)</label>
                                    <input type="date" name="end_date" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="active" selected>Active</option>
                                        <option value="completed">Completed</option>
                                        <option value="shifted">Shifted</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="addAssignment" class="btn btn-warning">Save Assignment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- EDIT Modal -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" novalidate>
                        <input type="hidden" name="assignment_id" id="edit_assignment_id">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-white">Edit Assignment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Student</label>
                                    <select name="student_id" id="edit_student_id" class="form-select" required>
                                        <option value="">Select student</option>
                                        <?php foreach ($studentsArr as $s): ?>
                                        <option value="<?= h($s['id']) ?>"><?= h($s['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Room</label>
                                    <select name="room_id" id="edit_room_id" class="form-select" required>
                                        <option value="">Select room</option>
                                        <?php foreach ($roomsArr as $rm): ?>
                                        <option value="<?= h($rm['id']) ?>"><?= h($rm['room_number']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Floor</label>
                                    <select name="floor_id" id="edit_floor_id" class="form-select" required>
                                        <option value="">Select Floor</option>
                                        <?php foreach ($floorsArr as $flr): ?>
                                        <option value="<?= h($flr['id']) ?>"><?= h($flr['floor_number']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="edit_start_date" class="form-control"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="edit_end_date" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" id="edit_status" class="form-select">
                                        <option value="active">Active</option>
                                        <option value="completed">Completed</option>
                                        <option value="shifted">Shifted</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="updateAssignment" class="btn btn-warning">Update
                                Assignment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Edit modal population JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.editBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id || '';
                const student = this.dataset.student || '';
                const room = this.dataset.room || '';
                const floor = this.dataset.floor || '';
                const start = this.dataset.start || '';
                const end = this.dataset.end || '';
                const status = this.dataset.status || 'active';
                document.getElementById('edit_assignment_id').value = id;
                document.getElementById('edit_student_id').value = student;
                document.getElementById('edit_room_id').value = room;
                document.getElementById('edit_floor_id').value = floor;
                document.getElementById('edit_start_date').value = start;
                document.getElementById('edit_end_date').value = end;
                document.getElementById('edit_status').value = status;

                new bootstrap.Modal(document.getElementById('editModal')).show();
            });
        });
    });
    </script>
</body>

</html>