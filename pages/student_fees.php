<?php
include "config/db.php";
session_start();

// ================== ADD / GENERATE FEES ==================
if(isset($_POST['generate_fees'])) {
    $months   = $_POST['month'];      // array
    $years    = $_POST['year'];       // array
    $amounts  = $_POST['amount'];     // array
    $due_dates = $_POST['due_date'];   // array
    $status   = $_POST['status'];     // single value

    $students = mysqli_query($conn, "SELECT id FROM student"); // all students

    while ($stu = mysqli_fetch_assoc($students)) {
        $student_id = $stu['id'];
        for ($i = 0; $i < count($months); $i++) {
            $sql = "INSERT INTO student_fee_ledger 
                    (student_id, month, year, amount, due_date, status)
                    VALUES ('$student_id', '{$months[$i]}', '{$years[$i]}', '{$amounts[$i]}', '{$due_dates[$i]}', '$status')";
            mysqli_query($conn, $sql);
        }
    }

    header("Location: index.php?page=student_fees");
    exit;
}

// ================== UPDATE FEE ==================
if (isset($_POST['update_fee'])) {

    $id         = $_POST['id'];
    $student_id = $_POST['student_id'];
    $month      = $_POST['month'];
    $year       = $_POST['year'];
    $amount     = $_POST['amount'];
    $due_date   = $_POST['due_date'];
    $status     = $_POST['status'];

    $sql = "UPDATE student_fee_ledger SET
                student_id='$student_id',
                month='$month',
                year='$year',
                amount='$amount',
                due_date='$due_date',
                status='$status'
            WHERE id='$id'";

    mysqli_query($conn, $sql);
    header("Location: index.php?page=student_fees");
    exit;
}

// ================== DELETE FEE ==================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM student_fee_ledger WHERE id='$id'");
    header("Location: index.php?page=student_fees");
    exit;
}
?>

<div class="container mt-4">
    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= ucfirst($_GET['msg']); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white d-flex justify-content-between">
            <h5 class="mb-0">Student Fee Ledger</h5>
            <div>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#generateFeeModal">
                    Generate Fees
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Month</th>
                            <th>Year</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Generated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "
                            SELECT f.*, s.name 
                            FROM student_fee_ledger f 
                            JOIN student s ON s.id = f.student_id
                            ORDER BY f.id ASC
                        ");
                        $count = 1;
                        while ($row = mysqli_fetch_assoc($query)):
                        ?>
                        <tr>
                            <td><?= $count++; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td><?= date("F", mktime(0, 0, 0, $row['month'], 1)); ?></td>
                            <td><?= $row['year']; ?></td>
                            <td><?= $row['amount']; ?></td>
                            <td><?= $row['due_date']; ?></td>
                            <td><?= ucfirst($row['status']); ?></td>
                            <td><?= $row['generated_on']; ?></td>
                            <td>
                                <button class="btn btn-warning btn-sm editBtn" data-id="<?= $row['id']; ?>"
                                    data-student="<?= $row['student_id']; ?>" data-month="<?= $row['month']; ?>"
                                    data-year="<?= $row['year']; ?>" data-amount="<?= $row['amount']; ?>"
                                    data-due="<?= $row['due_date']; ?>" data-status="<?= $row['status']; ?>"
                                    data-bs-toggle="modal" data-bs-target="#editFeeModal">
                                    Edit
                                </button>

                                <a href="index.php?page=student_fees&delete=<?= $row['id']; ?>"
                                    onclick="return confirm('Delete this record?')" class="btn btn-danger btn-sm">
                                    Delete
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================== GENERATE FEE MODAL ================== -->
<div class="modal fade" id="generateFeeModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-warning text-white">
                    <h5>Generate Fee Ledger</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="feeContainer">
                        <div class="row feeRow mb-2">
                            <div class="col-md-3 mb-2">
                                <label>Month</label>
                                <select name="month[]" class="form-select">
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?= $i ?>"><?= date("F", mktime(0, 0, 0, $i, 1)) ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <label>Year</label>
                                <input type="number" name="year[]" class="form-control" value="<?= date('Y') ?>">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>Amount</label>
                                <input type="number" name="amount[]" class="form-control" value="0">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label>Due Date</label>
                                <input type="date" name="due_date[]" class="form-control">
                            </div>
                            <div class="col-md-1 mb-2 d-flex align-items-end">
                                <button type="button" class="btn btn-danger removeRow">X</button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" id="addRow">Add Month</button>
                    <div class="mt-2">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="partial">Partial</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="generate_fees">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================== EDIT FEE MODAL ================== -->
<div class="modal fade" id="editFeeModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-warning">
                    <h5 class="text-white">Edit Fee Ledger</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Student</label>
                            <select name="student_id" class="form-select">
                                <?php
                                $s = mysqli_query($conn, "SELECT * FROM student");
                                while ($std = mysqli_fetch_assoc($s)) {
                                    echo "<option value='{$std['id']}'>{$std['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Month</label>
                            <select name="month" class="form-select">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>"><?= date("F", mktime(0, 0, 0, $i, 1)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Year</label>
                            <input type="number" name="year" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Amount</label>
                            <input type="number" name="amount" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Due Date</label>
                            <input type="date" name="due_date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                                <option value="partial">Partial</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-warning" name="update_fee">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ================== EDIT MODAL FILL ==================
document.querySelectorAll(".editBtn").forEach(btn => {
    btn.addEventListener("click", function() {
        const modal = document.getElementById("editFeeModal");
        modal.querySelector("[name='id']").value = this.dataset.id;
        modal.querySelector("[name='student_id']").value = this.dataset.student;
        modal.querySelector("[name='month']").value = this.dataset.month;
        modal.querySelector("[name='year']").value = this.dataset.year;
        modal.querySelector("[name='amount']").value = this.dataset.amount;
        modal.querySelector("[name='due_date']").value = this.dataset.due;
        modal.querySelector("[name='status']").value = this.dataset.status;
    });
});
// ================== DYNAMIC ROWS IN GENERATE MODAL ==================
document.getElementById("addRow").addEventListener("click", function() {
    let container = document.getElementById("feeContainer");
    let row = container.querySelector(".feeRow").cloneNode(true);
    row.querySelectorAll("input").forEach(input => input.value = "");
    container.appendChild(row);
});
document.addEventListener("click", function(e) {
    if (e.target && e.target.classList.contains("removeRow")) {
        let row = e.target.closest(".feeRow");
        if (document.querySelectorAll(".feeRow").length > 1) {
            row.remove();
        }
    }
});
</script>