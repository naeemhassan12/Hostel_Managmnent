<?php
include "config/db.php";
session_start();

// Handle Add Booking
if (isset($_POST['AddBooking'])) {
    $floor = $_POST['floor_id'];
    $room = $_POST['room_id'];
    $student = $_POST['student_id'];

    $stmt = "INSERT INTO booking (floor_id, room_id, student_id) VALUES ('$floor','$room','$student')";
    $result = mysqli_query($conn, $stmt);

    if ($result) {
        $success = "Booking added successfully.";
    } else {
        $error = "Booking Failed: " . mysqli_error($conn);
    }
}

// Handle Update Booking
if (isset($_POST['UpdateBooking'])) {
    $id = $_POST['bookingId'];
    $floor = $_POST['floorId'];
    $room = $_POST['roomId'];
    $student = $_POST['studentId'];

    $stmt = "UPDATE booking SET floor_id='$floor', room_id='$room', student_id='$student' WHERE id='$id'";
    $result = mysqli_query($conn, $stmt);

    if ($result) {
        $success = "Booking updated successfully.";
    } else {
        $error = "Update Failed: " . mysqli_error($conn);
    }
}

// Handle Delete Booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM booking WHERE id='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch floors, rooms, students
$floors = $conn->query("SELECT id, floor_number FROM floor ORDER BY id ASC");
$rooms = $conn->query("SELECT id, room_number FROM room ORDER BY id ASC");
$students = $conn->query("SELECT id, name FROM student ORDER BY name ASC");

// Fetch bookings with JOIN
$bookings = $conn->query("
    SELECT b.id,
           f.floor_number AS floor_number,
           r.room_number AS room_number,
           s.name AS student_name
    FROM booking b
    JOIN floor f ON b.floor_id = f.id
    JOIN room r ON b.room_id = r.id
    JOIN student s ON b.student_id = s.id
    ORDER BY b.id ASC
");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking | Hostel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Booking Management</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookingModal">+ Add Booking</button>
    </div>

    <!-- Alerts -->
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Booking Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Floor</th>
                        <th>Room</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($bookings->num_rows > 0): ?>
                        <?php while($row = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= $row['floor_number'] ?></td>
                                <td><?= $row['room_number'] ?></td>
                                <td><?= $row['student_number'] ?></td>
                                <td><span class="badge bg-success">Booked</span></td>
                                <td>
                                    <button class="btn btn-sm btn-primary editBtn"
                                        data-id="<?= $row['id'] ?>"
                                        data-floor="<?= $row['floor_number'] ?>"
                                        data-room="<?= $row['room_number'] ?>"
                                        data-student="<?= $row['student_number'] ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editBookingModal"
                                    >Edit</button>

                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this booking?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-muted">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Booking Modal -->
<div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Floor</label>
                        <select name="floor_id" class="form-select" required>
                            <option value="">Select Floor</option>
                            <?php while($f = $floors->fetch_assoc()): ?>
                                <option value="<?= $f['id'] ?>"><?= $f['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <select name="room_id" class="form-select" required>
                            <option value="">Select Room</option>
                            <?php
                            $rooms = $conn->query("SELECT id, name FROM rooms ORDER BY name ASC");
                            while($r = $rooms->fetch_assoc()):
                            ?>
                                <option value="<?= $r['id'] ?>"><?= $r['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            <?php
                            $students = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
                            while($s = $students->fetch_assoc()):
                            ?>
                                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="AddBooking" class="btn btn-success w-100">Add Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Booking Modal -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="bookingId" id="editBookingId">
                    <div class="mb-3">
                        <label class="form-label">Floor</label>
                        <select name="floorId" class="form-select" id="editFloorId" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <select name="roomId" class="form-select" id="editRoomId" required></select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="studentId" class="form-select" id="editStudentId" required></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="UpdateBooking" class="btn btn-primary w-100">Update Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Edit modal JS -->
<script>
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const floor = this.dataset.floor;
        const room = this.dataset.room;
        const student = this.dataset.student;

        document.getElementById('editBookingId').value = id;

        // Populate Floors
        const floorSelect = document.getElementById('editFloorId');
        floorSelect.innerHTML = '';
        <?php
        $floors = $conn->query("SELECT id, name FROM floors ORDER BY name ASC");
        while($f = $floors->fetch_assoc()):
        ?>
        floorSelect.innerHTML += `<option value="<?= $f['id'] ?>" <?= $f['name'] === '`+floor+`' ? 'selected' : '' ?>><?= $f['name'] ?></option>`;
        <?php endwhile; ?>

        // Populate Rooms
        const roomSelect = document.getElementById('editRoomId');
        roomSelect.innerHTML = '';
        <?php
        $rooms = $conn->query("SELECT id, name FROM rooms ORDER BY name ASC");
        while($r = $rooms->fetch_assoc()):
        ?>
        roomSelect.innerHTML += `<option value="<?= $r['id'] ?>" <?= $r['name'] === '`+room+`' ? 'selected' : '' ?>><?= $r['name'] ?></option>`;
        <?php endwhile; ?>

        // Populate Students
        const studentSelect = document.getElementById('editStudentId');
        studentSelect.innerHTML = '';
        <?php
        $students = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
        while($s = $students->fetch_assoc()):
        ?>
        studentSelect.innerHTML += `<option value="<?= $s['id'] ?>" <?= $s['name'] === '`+student+`' ? 'selected' : '' ?>><?= $s['name'] ?></option>`;
        <?php endwhile; ?>
    });
});
</script>

</body>
</html>



<!-- second code for register -->
 <?php
// booking.php
include "config/db.php";
session_start();

// helper: redirect back to this file with optional query string
function redirect_self($qs = '') {
    $url = $_SERVER['PHP_SELF'];
    if ($qs) $url .= '?' . $qs;
    header("Location: $url");
    exit;
}

// load dropdown data into arrays
// $floors = [];
// $rooms = [];
// $students = [];

// $res = $conn->query("SELECT id, floor_number FROM `floor` ORDER BY floor_number ASC");
// if ($res) while ($r = $res->fetch_assoc()) $floors[] = $r;

// $res = $conn->query("SELECT id, room_number FROM `room` ORDER BY room_number ASC");
// if ($res) while ($r = $res->fetch_assoc()) $rooms[] = $r;

// $res = $conn->query("SELECT id, name FROM `student` ORDER BY name ASC");
// if ($res) while ($r = $res->fetch_assoc()) $students[] = $r;

// handle Add Booking (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['AddBooking'])) {
    $floor = intval($_POST['floorId'] ?? 0);
    $room = intval($_POST['roomId'] ?? 0);
    $student = intval($_POST['studentId'] ?? 0);
    $status = trim($_POST['status'] ?? 'booked'); // default "booked"

    if ($floor && $room && $student) {
        $stmt = $conn->prepare("INSERT INTO booking (floor_id, room_id, student_id, status) VALUES (?,?,?,?)");
        $stmt->bind_param("iiis", $floor, $room, $student, $status);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) redirect_self('msg=' . urlencode('Booking added'));
        else $error = "Insert failed: " . $conn->error;
    } else {
        $error = "Please select floor, room and student.";
    }
}

// handle Update Booking (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['UpdateBooking'])) {
    $id = intval($_POST['bookingId'] ?? 0);
    $floor = intval($_POST['floorId'] ?? 0);
    $room = intval($_POST['roomId'] ?? 0);
    $student = intval($_POST['studentId'] ?? 0);
    $status = trim($_POST['status'] ?? 'booked');

    if ($id && $floor && $room && $student) {
        $stmt = $conn->prepare("UPDATE booking SET floor_id=?, room_id=?, student_id=?, status=? WHERE id=?");
        $stmt->bind_param("iiisi", $floor, $room, $student, $status, $id);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) redirect_self('msg=' . urlencode('Booking updated'));
        else $error = "Update failed: " . $conn->error;
    } else {
        $error = "Invalid data for update.";
    }
}

// handle Delete (GET)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM booking WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    redirect_self('msg=' . urlencode('Booking deleted'));
}

$floors = [];
$rooms = [];
$students = [];

$res = $conn->query("SELECT id, floor_number FROM `floor` ORDER BY floor_number ASC");
if ($res) while ($r = $res->fetch_assoc()) $floors[] = $r;

$res = $conn->query("SELECT id, room_number FROM `room` ORDER BY room_number ASC");
if ($res) while ($r = $res->fetch_assoc()) $rooms[] = $r;

$res = $conn->query("SELECT id, name FROM `student` ORDER BY name ASC");
if ($res) while ($r = $res->fetch_assoc()) $students[] = $r;
// fetch bookings joined
$bookings = [];
$bq = "
    SELECT b.id,
           f.floor_number AS floor_number,
           r.room_number AS room_number,
           s.name AS student_name
    FROM booking b
    JOIN floor f ON b.floor_id = f.id
    JOIN room r ON b.room_id = r.id
    JOIN student s ON b.student_id = s.id
    ORDER BY b.id ASC

";
$res = $conn->query($bq);
if ($res) {
    while ($row = $res->fetch_assoc()) $bookings[] = $row;
}

$msg = $_GET['msg'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Booking Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Booking Management</h3>
        <div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookingModal">+ Add Booking</button>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover text-center align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Floor</th>
                        <th>Room</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th width="170">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($bookings) === 0): ?>
                        <tr><td colspan="7" class="text-muted py-4">No bookings found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['id']) ?></td>
                                <td><?= htmlspecialchars($b['floor_number']) ?></td>
                                <td><?= htmlspecialchars($b['room_number']) ?></td>
                                <td><?= htmlspecialchars($b['student_name']) ?></td>
                                <td><?= htmlspecialchars($b['status']) ?></td>
                                <td>
                                    <?php
                                        // $st = strtolower($b['status']);
                                        // if ($st === 'booked') echo '<span class="badge bg-success">Booked</span>';
                                        // elseif ($st === 'cancelled') echo '<span class="badge bg-danger">Cancelled</span>';
                                        // else echo '<span class="badge bg-secondary">'.htmlspecialchars($b['status']).'</span>';
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($b['created_at']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary editBtn"
                                        data-id="<?= $b['id'] ?>"
                                        data-floor-id="<?= $b['floor_id'] ?>"
                                        data-room-id="<?= $b['room_id'] ?>"
                                        data-student-id="<?= $b['student_id'] ?>"
                                        data-status="<?= htmlspecialchars($b['status']) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editBookingModal">
                                        Edit
                                    </button>

                                    <a href="?delete=<?= $b['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this booking?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Add Booking Modal -->
<div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Floor</label>
                    <select name="floorId" class="form-select" required>
                        <option value="">Select Floor</option>
                        <?php foreach ($floors as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['floor_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Room</label>
                    <select name="roomId" class="form-select" required>
                        <option value="">Select Room</option>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['room_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Student</label>
                    <select name="studentId" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="booked">Booked</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="AddBooking" class="btn btn-success w-100">Add Booking</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Booking Modal -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content" id="editBookingForm">
            <div class="modal-header">
                <h5 class="modal-title">Edit Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="bookingId" id="editBookingId" value="">

                <div class="mb-3">
                    <label class="form-label">Floor</label>
                    <select name="floorId" class="form-select" id="editFloorId" required>
                        <option value="">Select Floor</option>
                        <?php foreach ($floors as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['floor_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Room</label>
                    <select name="roomId" class="form-select" id="editRoomId" required>
                        <option value="">Select Room</option>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Student</label>
                    <select name="studentId" class="form-select" id="editStudentId" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" id="editStatus">
                        <option value="booked">Booked</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="UpdateBooking" class="btn btn-primary w-100">Update Booking</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// fill edit modal when Edit clicked
document.querySelectorAll('.editBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const floorId = this.dataset.floorId;
        const roomId = this.dataset.roomId;
        const studentId = this.dataset.studentId;
        const status = this.dataset.status;

        document.getElementById('editBookingId').value = id;
        document.getElementById('editFloorId').value = floorId;
        document.getElementById('editRoomId').value = roomId;
        document.getElementById('editStudentId').value = studentId;
        document.getElementById('editStatus').value = status;
    });
});
</script>
</body>
</html>
