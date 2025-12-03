<?php
include "config/db.php";
session_start();
// Success/Error messages
$success = "";
$error = "";
// Add Student 
if (isset($_POST['addStudent'])) {
    $UserName = $_POST['name'];
    $FatherName = $_POST['father_name'];
    $Cnic = $_POST['cnic'];
    $PhoneNumber = $_POST['phone'];
    $Address = $_POST['address'];
    $GContact = $_POST['guardian_contact'];
    $RoomStatus = $_POST['room_status'];

    $stmt = "INSERT INTO student (name,father_name,cnic,phone,address,guardian_contact,room_status)
        VALUES ('$UserName', '$FatherName', '$Cnic', '$PhoneNumber', '$Address', '$GContact', '$RoomStatus')";
    $result = mysqli_query($conn, $stmt);

    if ($result) {
        $success = "Student added successfully!";
    } else {
        $error = "Student insert failed: " . $conn->error;
    }
}
// Update Student
if (isset($_POST['updateStudent'])) {
    $id = $_POST['student_id'];
    $UserName = $_POST['name'];
    $FatherName = $_POST['father_name'];
    $Cnic = $_POST['cnic'];
    $PhoneNumber = $_POST['phone'];
    $Address = $_POST['address'];
    $GContact = $_POST['guardian_contact'];
    $RoomStatus = $_POST['room_status'];
    $stmt = "UPDATE student SET 
                name='$UserName',
                father_name='$FatherName',
                cnic='$Cnic',
                phone='$PhoneNumber',
                address='$Address',
                guardian_contact='$GContact',
                room_status='$RoomStatus'
             WHERE id='$id'";

    $result = mysqli_query($conn, $stmt);
    if ($result) {
        $success = "Student updated successfully!";
    } else {
        $error = "Student update failed: " . $conn->error;
    }
}
// Delete Student 
if (isset($_POST['deleteStudent'])) {
    $id = $_POST['delete_id'];
    $stmt = "DELETE FROM student WHERE id='$id'";
    $result = mysqli_query($conn, $stmt);
    if ($result) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Student delete failed: " . $conn->error;
    }
}
//  Fetch Students 
$students = $conn->query("SELECT * FROM student ORDER BY name ASC");
?>
<!--  STUDENT TABLE CARD  -->
<div class="container mt-4">
    <?php if($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Students</h5>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-plus-circle me-1"></i> Add Student
            </button>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>CNIC</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Guardian Contact</th>
                        <th>Room Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($students->num_rows > 0): ?>
                    <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['father_name'] ?></td>
                        <td><?= $row['cnic'] ?></td>
                        <td><?= $row['phone'] ?></td>
                        <td><?= $row['address'] ?></td>
                        <td><?= $row['guardian_contact'] ?></td>
                        <td><?= $row['room_status'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <!-- EDIT BUTTON -->
                            <button class="btn btn-warning btn-sm editStudentBtn" data-id="<?= $row['id'] ?>"
                                data-name="<?= $row['name'] ?>" data-father="<?= $row['father_name'] ?>"
                                data-cnic="<?= $row['cnic'] ?>" data-phone="<?= $row['phone'] ?>"
                                data-address="<?= $row['address'] ?>" data-guardian="<?= $row['guardian_contact'] ?>"
                                data-status="<?= $row['room_status'] ?>">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>

                            <!-- DELETE BUTTON -->
                            <form method="POST" style="display:inline;"
                                onsubmit="return confirm('Are you sure to delete this student?');">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="deleteStudent" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-muted">No Students found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- ========================= ADD STUDENT MODAL ========================= -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-white">Add New Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Name</label><input type="text" name="name" class="form-control"
                                required></div>
                        <div class="col-md-6"><label>Father Name</label><input type="text" name="father_name"
                                class="form-control"></div>
                        <div class="col-md-6"><label>CNIC</label><input type="text" name="cnic" class="form-control">
                        </div>
                        <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control">
                        </div>
                        <div class="col-md-12"><label>Address</label><textarea name="address" class="form-control"
                                rows="2"></textarea></div>
                        <div class="col-md-6"><label>Guardian Contact</label><input type="text" name="guardian_contact"
                                class="form-control"></div>
                        <div class="col-md-6"><label>Room Status</label>
                            <select class="form-select" name="room_status">
                                <option value="active">Active</option>
                                <option value="left">Left</option>
                                <option value="expelled">Expelled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="addStudent" class="btn btn-warning">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ========================= EDIT STUDENT MODAL ========================= -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">Edit Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="student_id" id="edit_student_id">
                    <div class="row g-3">
                        <div class="col-md-6"><label>Name</label><input type="text" name="name" id="edit_name"
                                class="form-control" required></div>
                        <div class="col-md-6"><label>Father Name</label><input type="text" name="father_name"
                                id="edit_father" class="form-control"></div>
                        <div class="col-md-6"><label>CNIC</label><input type="text" name="cnic" id="edit_cnic"
                                class="form-control"></div>
                        <div class="col-md-6"><label>Phone</label><input type="text" name="phone" id="edit_phone"
                                class="form-control"></div>
                        <div class="col-md-12"><label>Address</label><textarea name="address" id="edit_address"
                                class="form-control" rows="2"></textarea></div>
                        <div class="col-md-6"><label>Guardian Contact</label><input type="text" name="guardian_contact"
                                id="edit_guardian" class="form-control"></div>
                        <div class="col-md-6"><label>Room Status</label>
                            <select class="form-select" name="room_status" id="edit_status">
                                <option value="active">Active</option>
                                <option value="left">Left</option>
                                <option value="expelled">Expelled</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="updateStudent" class="btn btn-warning">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ========================= JS FOR EDIT MODAL ========================= -->
<script>
const editButtons = document.querySelectorAll('.editStudentBtn');
const editModal = document.getElementById('editStudentModal');
editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit_student_id').value = btn.getAttribute('data-id');
        document.getElementById('edit_name').value = btn.getAttribute('data-name');
        document.getElementById('edit_father').value = btn.getAttribute('data-father');
        document.getElementById('edit_cnic').value = btn.getAttribute('data-cnic');
        document.getElementById('edit_phone').value = btn.getAttribute('data-phone');
        document.getElementById('edit_address').value = btn.getAttribute('data-address');
        document.getElementById('edit_guardian').value = btn.getAttribute('data-guardian');
        document.getElementById('edit_status').value = btn.getAttribute('data-status');
        const modal = new bootstrap.Modal(editModal);
        modal.show();
    });
});
</script>