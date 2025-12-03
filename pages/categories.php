<?php

include "config/db.php";
session_start();
$success = '';
$error = '';
// Helper: safe HTML output
function h($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
// --------------------
// Add category
// --------------------
if (isset($_POST['addCategory'])) {
    $type = trim($_POST['category_type'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if ($type === '' || $name === '') {
        $error = "Both Type and Name are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (category_type, name) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $type, $name);
            if ($stmt->execute()) {
                $success = "Category added successfully.";
            } else {
                $error = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    }
}
// --------------------
// Update category
// --------------------
if (isset($_POST['updateCategory'])) {
    $id   = intval($_POST['id'] ?? 0);
    $type = trim($_POST['category_type'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if ($id <= 0 || $type === '' || $name === '') {
        $error = "All fields are required for update.";
    } else {
        $stmt = $conn->prepare("UPDATE categories SET category_type = ?, name = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("ssi", $type, $name, $id);
            if ($stmt->execute()) {
                $success = "Category updated successfully.";
            } else {
                $error = "Update failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    }
}
// --------------------
// Delete category
// --------------------
if (isset($_POST['deleteCategory'])) {
    $id = intval($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $success = "Category deleted successfully.";
            } else {
                $error = "Delete failed: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Prepare failed: " . $conn->error;
        }
    } else {
        $error = "Invalid category ID for delete.";
    }
}
// --------------------
// Fetch categories (for display)
// --------------------
$categories = [];
$res = $conn->query("SELECT id, category_type, name FROM categories ORDER BY id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $categories[] = $row;
    }
    $res->free();
} else {
    // If query fails, set $error but continue so page loads
    if ($error === '') $error = "Failed to load categories: " . $conn->error;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Categories - CRUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome (optional) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-4">

        <h2 class="mb-3">Transaction Categories</h2>

        <!-- Alerts -->
        <?php if ($success): ?>
        <div class="alert alert-success"><?= h($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
        <?php endif; ?>

        <!-- Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Categories</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fa-solid fa-plus"></i> Add Category
                </button>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Category Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($categories): ?>
                            <?php foreach ($categories as $c): ?>
                            <tr>
                                <td><?= h($c['id']) ?></td>
                                <td><?= ucfirst(h($c['category_type'])) ?></td>
                                <td class="text-start"><?= h($c['name']) ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm editCategoryBtn"
                                        data-id="<?= h($c['id']) ?>" data-type="<?= h($c['category_type']) ?>"
                                        data-name="<?= h($c['name']) ?>">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </button>

                                    <form method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this category?');">
                                        <input type="hidden" name="id" value="<?= h($c['id']) ?>">
                                        <button type="submit" name="deleteCategory" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted p-4">No categories found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" novalidate>
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Add Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Type</label>
                            <select class="form-select" name="category_type" required>
                                <option value="">Select Type</option>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter category name"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-success" type="submit" name="addCategory">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" novalidate>
                    <input type="hidden" name="id">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Type</label>
                            <select class="form-select" name="category_type" required>
                                <option value="income">Income</option>
                                <option value="expense">Expense</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-warning" type="submit" name="updateCategory">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Edit modal population JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.editCategoryBtn');
        const editModal = document.getElementById('editCategoryModal');

        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id || '';
                const type = this.dataset.type || '';
                const name = this.dataset.name || '';

                editModal.querySelector('input[name="id"]').value = id;
                editModal.querySelector('select[name="category_type"]').value = type;
                editModal.querySelector('input[name="name"]').value = name;

                // Show modal
                const modal = new bootstrap.Modal(editModal);
                modal.show();
            });
        });
    });
    </script>
</body>

</html>