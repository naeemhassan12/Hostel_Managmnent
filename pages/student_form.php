<?php
include "config/db.php";
//session_start();
session_start();

// AUTO LOAD LAST SELECTED STUDENT
if (!isset($_POST['StudentFilter']) && isset($_SESSION['student_id'])) {
    $_POST['StudentFilter'] = true;
    $_POST['student_id'] = $_SESSION['student_id'];
}


// Load students into array for dropdown 
$students = [];
$stu_q = mysqli_query($conn, "SELECT id, name FROM student ORDER BY name ASC");
if ($stu_q) {
    while ($s = mysqli_fetch_assoc($stu_q)) {
        $students[] = $s;
    }
}

// initialize
$records = [];
$error = "";

// Handle POST filter
if (isset($_POST['StudentFilter'])) {

    //$student_id = $_POST['student_id'] ?? '';
      $student_id = $_POST['student_id'];
    $_SESSION['student_id'] = $student_id;  // STORE IN SESSION

    if (empty($student_id)) {
        $error = "Please select a student.";
    } else {
        // sanitize quick (prefer prepared statements in production)
        $student_id_safe = mysqli_real_escape_string($conn, $student_id);

        // fetch only unpaid + partial (case-insensitive)
        $sql = "SELECT month, year, amount, due_date, status
                FROM student_fee_ledger
                WHERE student_id = '$student_id_safe'
                  AND (LOWER(status) = 'unpaid' OR LOWER(status) = 'partial')
                ORDER BY year DESC, month DESC";

        $result = mysqli_query($conn, $sql);

        if ($result === false) {
            $error = "Database error: " . mysqli_error($conn);
        } elseif (mysqli_num_rows($result) === 0) {
            $error = "No unpaid or partial records found for the selected student.";
        } else {
            while ($row = mysqli_fetch_assoc($result)) {
                // Normalize status to start-case for display
                $row['status'] = ucwords(strtolower($row['status']));

                // If month is numeric convert to month name; otherwise use as-is
                if (isset($row['month']) && is_numeric($row['month'])) {
                    $m = intval($row['month']);
                    if ($m >= 1 && $m <= 12) {
                        $row['month_name'] = date("F", mktime(0, 0, 0, $m, 1));
                    } else {
                        $row['month_name'] = $row['month'];
                    }
                } else {
                    $row['month_name'] = $row['month'] ?? '-';
                }

                $records[] = $row;
            }
        }
    }
}



?>
<!--  -->
<body class="bg-light">
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Income Records </h5>
        </div>

        <div class="card-body">

            <!-- FILTER FORM -->
            <form class="row g-3 mb-4" method="POST" novalidate>
                <div class="col-md-6">
                    <label class="form-label">Student Name</label>
                    <select class="form-select" name="student_id" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= htmlspecialchars($s['id']) ?>"
                                <?= (isset($student_id) && $student_id == $s['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" name="StudentFilter">Fetch</button>
                </div>
            </form>

            <!-- ERROR MESSAGE -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <!-- TABLE -->
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($records) && empty($error)): ?>
                            <tr>
                                <td colspan="6">Select a student to see records.</td>
                            </tr>
                        <?php endif; ?>

                        <?php $i = 1; foreach ($records as $row): 
                            $badge = ($row['status'] === "Unpaid") ? "bg-danger" : "bg-warning text-dark";
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['month_name']) ?></td>
                                <td><?= htmlspecialchars($row['year']) ?></td>
                                <td><?= htmlspecialchars($row['amount']) ?></td>
                                <td><?= htmlspecialchars($row['due_date']) ?></td>
                               
                                <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Modal -->
<!-- <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editForm" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Hostel Fee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="month_name" id="month_name">
          <div class="mb-3">
            <label for="year" class="form-label">Year</label>
            <input type="text" class="form-control" name="year" id="year" required>
          </div>
          <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" class="form-control" name="amount" id="amount" required>
          </div>
          <div class="mb-3">
            <label for="due_date" class="form-label">Due Date</label>
            <input type="date" class="form-control" name="due_date" id="due_date" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="updatehostel" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div> -->

