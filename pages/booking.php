<?php
include "config/db.php";
session_start();

/* ─────────────────────────────────────────────
   HELPER REDIRECT
───────────────────────────────────────────────*/


/* ─────────────────────────────────────────────
   LOAD DROPDOWNS
───────────────────────────────────────────────*/
$floors = [];
$rooms = [];
$students = [];

$q = $conn->query("SELECT id, floor_number FROM floor ORDER BY floor_number ASC");
while ($r = $q->fetch_assoc()) $floors[] = $r;

$q = $conn->query("SELECT id, room_number FROM room ORDER BY room_number ASC");
while ($r = $q->fetch_assoc()) $rooms[] = $r;

$q = $conn->query("SELECT id, name FROM student ORDER BY name ASC");
while ($r = $q->fetch_assoc()) $students[] = $r;

/* ─────────────────────────────────────────────
   ADD BOOKING
───────────────────────────────────────────────*/
if (isset($_POST["AddBooking"])) {

    $floor = intval($_POST["floorId"]);
    $room = intval($_POST["roomId"]);
    $student = intval($_POST["studentId"]);
    $status = $_POST["status"];

    if ($floor && $room && $student) {

        $stmt = $conn->prepare("
            INSERT INTO booking (floor_id, room_id, student_id, status)
            VALUES (?,?,?,?)
        ");
        $stmt->bind_param("iiis", $floor, $room, $student, $status);
        $stmt->execute();
        $stmt->close();
        header("location: index.php?page=booking");
        
    }
}

/* ─────────────────────────────────────────────
   UPDATE BOOKING
───────────────────────────────────────────────*/
if (isset($_POST["UpdateBooking"])) {

    $id = intval($_POST["bookingId"]);
    $floor = intval($_POST["floorId"]);
    $room = intval($_POST["roomId"]);
    $student = intval($_POST["studentId"]);
    $status = $_POST["status"];

    $stmt = $conn->prepare("
        UPDATE booking 
        SET floor_id=?, room_id=?, student_id=?, status=?
        WHERE id=?
    ");
    $stmt->bind_param("iiisi", $floor, $room, $student, $status, $id);
    $stmt->execute();
    $stmt->close();
    header("location: index.php?page=booking");
  
}

/* ─────────────────────────────────────────────
   DELETE BOOKING
───────────────────────────────────────────────*/
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM booking WHERE id=$id");
    //goBack("Booking Deleted Successfully");
    header("location: index.php?page=booking");
}

/* ─────────────────────────────────────────────
   LOAD BOOKINGS WITH FULL DATA
───────────────────────────────────────────────*/
$bookings = [];

$q = $conn->query("
    SELECT 
        b.id,
        b.floor_id,
        b.room_id,
        b.student_id,
        b.status,
        b.created_at,
        f.floor_number,
        r.room_number,
        s.name AS student_name
    FROM booking b
    JOIN floor f ON b.floor_id = f.id
    JOIN room r ON b.room_id = r.id
    JOIN student s ON b.student_id = s.id
    ORDER BY b.id ASC
");

while ($row = $q->fetch_assoc()) $bookings[] = $row;

$msg = $_GET["msg"] ?? "";
?>
<!doctype html>
<html>

<head>
    <title>Booking Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-4">

        <h3 class="mb-3">Booking Management</h3>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Booking</button>

        <div class="card">
            <table class="table table-bordered table-hover text-center mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Floor</th>
                        <th>Room</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th width="180">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= $b["id"] ?></td>
                            <td><?= $b["floor_number"] ?></td>
                            <td><?= $b["room_number"] ?></td>
                            <td><?= $b["student_name"] ?></td>
                            <td>
                                <?php
                                $badge = 'secondary';
                                if (isset($b['status'])) {
                                    if ($b['status'] === 'booked') $badge = 'success';
                                    if ($b['status'] === 'cancelled') $badge = 'primary';
                                }
                                ?>
                                <span class="badge bg-primary"><?= $b["status"] ?></span>
                            </td>
                            <td><?= $b["created_at"] ?></td>
                            <td>
                                <button class="btn btn-sm btn-primary editBtn"
                                    data-id="<?= $b['id'] ?>"
                                    data-floor="<?= $b['floor_id'] ?>"
                                    data-room="<?= $b['room_id'] ?>"
                                    data-student="<?= $b['student_id'] ?>"
                                    data-status="<?= $b['status'] ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal">
                                    Edit
                                </button>

                                <a href="?delete=<?= $b['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- ADD MODAL -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <!-- <div class="modal-header text-start"><h5>Add Booking</h5></div> -->

                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-white">Add Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- <style>
                    .modal-header {
                        text-align: left !important;
                    }
                </style> -->





                <div class="modal-body">

                    <label>Floor</label>
                    <select name="floorId" class="form-select mb-2" required>
                        <option value="">Select</option>
                        <?php foreach ($floors as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= $f['floor_number'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Room</label>
                    <select name="roomId" class="form-select mb-2" required>
                        <option value="">Select</option>
                        <?php foreach ($rooms as $r): ?>
                            <option value="<?= $r['id'] ?>"><?= $r['room_number'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Student</label>
                    <select name="studentId" class="form-select mb-2" required>
                        <option value="">Select</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="booked">Booked</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                </div>

                <button class="btn btn-success m-3" name="AddBooking">Add</button>
            </form>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">

                <div class="modal-header bg-warning">
                    <h5 class="text-white">Edit Booking</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="bookingId" id="editId">

                    <label>Floor</label>
                    <select name="floorId" class="form-select mb-2" id="editFloor"></select>

                    <label>Room</label>
                    <select name="roomId" class="form-select mb-2" id="editRoom"></select>

                    <label>Student</label>
                    <select name="studentId" class="form-select mb-2" id="editStudent"></select>

                    <label>Status</label>
                    <select name="status" class="form-select" id="editStatus">
                        <option value="booked">Booked</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <button class="btn btn-primary m-3" name="UpdateBooking">Update</button>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll(".editBtn").forEach(btn => {
            btn.onclick = function() {

                document.getElementById("editId").value = this.dataset.id;

                // Fill selects from PHP arrays (client-side)
                let floors = <?= json_encode($floors) ?>;
                let rooms = <?= json_encode($rooms) ?>;
                let students = <?= json_encode($students) ?>;

                let floorSel = document.getElementById("editFloor");
                let roomSel = document.getElementById("editRoom");
                let stuSel = document.getElementById("editStudent");

                floorSel.innerHTML = "";
                floors.forEach(f => {
                    floorSel.innerHTML += `<option value="${f.id}" ${f.id==this.dataset.floor?"selected":""}>${f.floor_number}</option>`;
                });

                roomSel.innerHTML = "";
                rooms.forEach(r => {
                    roomSel.innerHTML += `<option value="${r.id}" ${r.id==this.dataset.room?"selected":""}>${r.room_number}</option>`;
                });

                stuSel.innerHTML = "";
                students.forEach(s => {
                    stuSel.innerHTML += `<option value="${s.id}" ${s.id==this.dataset.student?"selected":""}>${s.name}</option>`;
                });

                document.getElementById("editStatus").value = this.dataset.status;
            };
        });
    </script>

</body>

</html>