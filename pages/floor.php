<?php
include "config/db.php";
session_start();

$error = "";
$success = "";
//  ADD FLOOR 
if (isset($_POST['addfloor'])) {
    $hostel_id = $_POST['hostel_id'];
    $floor_number = $_POST['floor_number'];
    $total_rooms = $_POST['total_rooms'];

    if (empty($hostel_id) || empty($floor_number)) {
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO floor (hostel_id, floor_number, total_rooms) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $hostel_id, $floor_number, $total_rooms);

        if ($stmt->execute()) {
            $success = "Floor added successfully!";
        } else {
            $error = "Database insert failed: " . $conn->error;
        }
    }
}
//  UPDATE FLOOR 
if (isset($_POST['UpdateFloor'])) {
    $id = $_POST['floor_id'];
    $hostel_id = $_POST['hostel_id'];
    $floor_number = $_POST['floor_number'];
    $total_rooms = $_POST['total_rooms'];

    if (empty($hostel_id) || empty($floor_number)) {
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("UPDATE floor SET hostel_id=?, floor_number=?, total_rooms=? WHERE id=?");
        $stmt->bind_param("iiii", $hostel_id, $floor_number, $total_rooms, $id);

        if ($stmt->execute()) {
            $success = "Floor updated successfully!";
        } else {
            $error = "Update failed: " . $conn->error;
        }
    }
}
// delete floor 
if(isset($_POST['deletefloor']))
{
  $id = $_POST['delete_id'];
  $stmt = $conn->prepare("DELETE FROM floor WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php?page=floor");
    exit;
}
//  FETCH HOSTELS 
$hostels = $conn->query("SELECT id, name FROM hostel ORDER BY name ASC");

// FETCH FLOORS
$sql = "SELECT 
            floor.id,
            floor.floor_number,
            floor.total_rooms,
            floor.created_at,
            hostel.id AS hostel_id,
            hostel.name AS hostel_name
        FROM floor
        INNER JOIN hostel 
            ON floor.hostel_id = hostel.id
        ORDER BY floor.id ASC";

$floordata = $conn->query($sql);

?>

<!--  FRONTEND  -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 ">Floors</h5>
        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#addFloorModal">
            <i class="bi bi-plus-circle me-1"></i> Add Floor
        </button>
    </div>

    <div class="card-body">

        <!-- Show Messages -->
        <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if (!empty($success)) : ?>
        <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Hostel</th>
                    <th>Floor Number</th>
                    <th>Total Rooms</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($floordata->num_rows > 0) : ?>
                <?php while ($row = $floordata->fetch_assoc()) : ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['hostel_name'] ?></td>
                    <td><?= $row['floor_number'] ?></td>
                    <td><?= $row['total_rooms'] ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm editFloorModal" data-id="<?= $row['id'] ?>"
                            data-hostel-id="<?= $row['hostel_id'] ?>" data-floor="<?= $row['floor_number'] ?>"
                            data-rooms="<?= $row['total_rooms'] ?>">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>

                        <form method="POST" style="display:inline;"
                            onsubmit="return confirm('Are you sure to delete this hostel?');">
                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="deletefloor" class="btn btn-danger btn-sm">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php else : ?>
                <tr>
                    <td colspan="6" class="text-muted">No floors found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!--  ADD FLOOR MODAL  -->
<div class="modal fade" id="addFloorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Add New Floor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Hostel</label>
                        <select class="form-select" name="hostel_id" required>
                            <option value="">Choose Hostel</option>
                            <?php
                            $hostels->data_seek(0); // Reset pointer
                            while ($h = $hostels->fetch_assoc()) : ?>
                            <option value="<?= $h['id'] ?>"><?= $h['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Floor Number</label>
                        <input type="number" class="form-control" name="floor_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Rooms</label>
                        <input type="number" class="form-control" name="total_rooms">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-warning" name="addfloor">Save Floor</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!--  EDIT FLOOR MODAL  -->
<div class="modal fade" id="editFloorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Floor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="floor_id" id="edit_floor_id">

                    <div class="mb-3">
                        <label class="form-label">Select Hostel</label>
                        <select class="form-select" name="hostel_id" id="edit_hostel_id" required>
                            <option value="">Choose Hostel</option>
                            <?php
                            $hostels->data_seek(0); // Reset pointer
                            while ($h = $hostels->fetch_assoc()) : ?>
                            <option value="<?= $h['id'] ?>"><?= $h['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Floor Number</label>
                        <input type="number" class="form-control" name="floor_number" id="edit_floor_number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Rooms</label>
                        <input type="number" class="form-control" name="total_rooms" id="edit_total_rooms">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="UpdateFloor">Update Floor</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- EDIT MODAL JS -->
<script>
const editButtons = document.querySelectorAll('.editFloorModal');
const editFloorModal = document.getElementById('editFloorModal');

editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        const floorId = btn.getAttribute('data-id');
        const hostelId = btn.getAttribute('data-hostel-id');
        const floorNumber = btn.getAttribute('data-floor');
        const totalRooms = btn.getAttribute('data-rooms');

        document.getElementById('edit_floor_id').value = floorId;
        document.getElementById('edit_hostel_id').value = hostelId;
        document.getElementById('edit_floor_number').value = floorNumber;
        document.getElementById('edit_total_rooms').value = totalRooms;

        const modal = new bootstrap.Modal(editFloorModal);
        modal.show();
    });
});
</script>