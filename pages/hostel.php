<?php
include "config/db.php";
session_start();

// Add Hostel
if (isset($_POST['addhostel'])) {
    $hostelname = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO hostel (name, address, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $hostelname, $address, $description);
    $stmt->execute();
    header("Location: index.php?page=hostel");
    exit;
}

// Update Hostel
if (isset($_POST['updatehostel'])) {
    $id = $_POST['id'];
    $hostelname = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE hostel SET name=?, address=?, description=? WHERE id=?");
    $stmt->bind_param("sssi", $hostelname, $address, $description, $id);
    $stmt->execute();
    header("Location: index.php?page=hostel");
    exit;
}

// Delete Hostel
if (isset($_POST['deletehostel'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM hostel WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php?page=hostel");
    exit;
}

// Fetch all hostels
$hostel = $conn->query("SELECT * FROM hostel ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hostels | Hostel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-o8+eA4F5aWZc1k/3vTx7mHhGfI+NE0eXxh6EzayG9+ZfLzV2yr0qhUcD/0q1k0u6T9q7lKxQEmv6pP4h1pK+4g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-light">
    <div class="container py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Hostel Management</h3>
            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#addHostelModal">
                <i class="fa-solid fa-plus"></i> Add Hostel
            </button>
        </div>
        <!-- Hostel Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Hostel Name</th>
                            <th>Address</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($hostel->num_rows > 0): ?>
                        <?php while ($row = $hostel->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['address']); ?></td>
                            <td><?= htmlspecialchars($row['description']); ?></td>
                            <td>
                                <!-- Edit Button -->
                                <button class="btn btn-warning btn-sm editBtn" data-id="<?= $row['id'] ?>"
                                    data-name="<?= htmlspecialchars($row['name']) ?>"
                                    data-address="<?= htmlspecialchars($row['address']) ?>"
                                    data-description="<?= htmlspecialchars($row['description']) ?>">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>

                                <!-- Delete Button -->
                                <form method="POST" style="display:inline;"
                                    onsubmit="return confirm('Are you sure to delete this hostel?');">
                                    <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="deletehostel" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No hostels found.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Add Hostel Modal -->
    <div class="modal fade" id="addHostelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title ">Add New Hostel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Hostel Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        <button type="submit" name="addhostel" class="btn btn-warning w-100 fw-bold text-white">Add
                            Hostel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Hostel Modal -->
    <div class="modal fade" id="editHostelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title text-white">Edit Hostel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="id" id="editHostelId">
                        <div class="mb-3">
                            <label class="form-label">Hostel Name</label>
                            <input type="text" name="name" id="editHostelName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" id="editHostelAddress" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="editHostelDescription" class="form-control"
                                rows="3"></textarea>
                        </div>
                        <button type="submit" name="updatehostel" class="btn btn-warning w-100">Update Hostel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS to populate Edit Modal -->
    <script>
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('editHostelId').value = this.dataset.id;
            document.getElementById('editHostelName').value = this.dataset.name;
            document.getElementById('editHostelAddress').value = this.dataset.address;
            document.getElementById('editHostelDescription').value = this.dataset.description;

            new bootstrap.Modal(document.getElementById('editHostelModal')).show();
        });
    });
    </script>

</body>

</html>