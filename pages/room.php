<?php
include "config/db.php";
session_start();

$success = "";
$error = "";
//  ADD ROOM 
if (isset($_POST['addRoom'])) {
  $floor = $_POST['floor_id'];
  $RoomNumber = $_POST['room_number'];
  $capacity = $_POST['capacity'];
  $type = $_POST['type'];
  $status = $_POST['status'];

  $stmt = $conn->prepare("INSERT INTO room (floor_id,room_number,capacity,type,status) VALUES (?,?,?,?,?)");
  $stmt->bind_param("isiss", $floor, $RoomNumber, $capacity, $type, $status);

  if ($stmt->execute()) {
    $success = "Room added successfully!";
  } else {
    $error = "Database insert failed: " . $conn->error;
  }
}
//  UPDATE ROOM 
if (isset($_POST['updateRoom'])) {
  $roomId = $_POST['room_id'];
  $floor = $_POST['floor_id'];
  $RoomNumber = $_POST['room_number'];
  $capacity = $_POST['capacity'];
  $type = $_POST['type'];
  $status = $_POST['status'];

  $stmt = $conn->prepare("UPDATE room SET floor_id=?, room_number=?, capacity=?, type=?, status=? WHERE id=?");
  $stmt->bind_param("isissi", $floor, $RoomNumber, $capacity, $type, $status, $roomId);

  if ($stmt->execute()) {
    $success = "Room updated successfully!";
  } else {
    $error = "Update failed: " . $conn->error;
  }
}


if (isset($_POST['deleteRoom'])) {
  $roomId = $_POST['delete_id'];
  $conn->query("DELETE FROM room WHERE id='$roomId'");
}

//  FETCH FLOORS
$floorResult = $conn->query("SELECT id, floor_number FROM floor ORDER BY id ASC");

// FETCH ROOMS 
$roomResult = $conn->query("SELECT 
    room.id,
    room.room_number,
    room.capacity,
    room.type,
    room.status,
    room.created_at,
    floor.floor_number,
    room.floor_id
FROM room
JOIN floor ON room.floor_id = floor.id");

?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Room List</h4>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            + Add New Room
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Floor</th>
                            <th>Room Number</th>
                            <th>Capacity</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($roomResult->num_rows > 0): ?>
                        <?php while ($row = $roomResult->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['floor_number'] ?></td>
                            <td><?= $row['room_number'] ?></td>
                            <td><?= $row['capacity'] ?></td>
                            <td><?= $row['type'] ?></td>
                            <td><?= $row['status'] ?></td>
                            <td><?= $row['created_at'] ?></td>
                            <td>
                                <!-- EDIT BUTTON -->
                                <button class="btn btn-warning btn-sm editRoomBtn" data-id="<?= $row['id'] ?>"
                                    data-floor-id="<?= $row['floor_id'] ?>" data-room="<?= $row['room_number'] ?>"
                                    data-capacity="<?= $row['capacity'] ?>" data-type="<?= $row['type'] ?>"
                                    data-status="<?= $row['status'] ?>">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>

                                <!-- DELETE BUTTON -->
                                <form method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure to delete this room?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="deleteRoom" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-muted">No rooms found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!--ADD ROOM MODAL -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Add New Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Floor</label>
                        <select class="form-select" name="floor_id" required>
                            <option value="">SELECT FLOOR</option>
                            <?php
              $floorResult->data_seek(0);
              while ($flo = $floorResult->fetch_assoc()): ?>
                            <option value="<?= $flo['id'] ?>">Floor <?= $flo['floor_number'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" class="form-control" name="room_number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type">
                            <option value="single">Single</option>
                            <option value="shared">Shared</option>
                            <option value="luxury">Luxury</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="addRoom">Save Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT ROOM MODAL  -->
<div class="modal fade" id="editRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title text-white">Edit Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="room_id">
                    <div class="mb-3">
                        <label class="form-label">Select Floor</label>
                        <select class="form-select" name="floor_id" required>
                            <option value="">SELECT FLOOR</option>
                            <?php
              $floorResult->data_seek(0);
              while ($flo = $floorResult->fetch_assoc()): ?>
                            <option value="<?= $flo['id'] ?>">Floor <?= $flo['floor_number'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" class="form-control" name="room_number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" required>
                            <option value="single">Single</option>
                            <option value="shared">Shared</option>
                            <option value="luxury">Luxury</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="updateRoom">Update Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--  EDIT BUTTON JS  -->
<script>
document.querySelectorAll('.editRoomBtn').forEach(button => {
    button.addEventListener('click', function() {
        let modal = new bootstrap.Modal(document.getElementById('editRoomModal'));
        document.querySelector("#editRoomModal [name='room_id']").value = this.dataset.id;
        document.querySelector("#editRoomModal [name='floor_id']").value = this.dataset.floorId;
        document.querySelector("#editRoomModal [name='room_number']").value = this.dataset.room;
        document.querySelector("#editRoomModal [name='capacity']").value = this.dataset.capacity;
        document.querySelector("#editRoomModal [name='type']").value = this.dataset.type;
        document.querySelector("#editRoomModal [name='status']").value = this.dataset.status;
        modal.show();
    });
});
</script>