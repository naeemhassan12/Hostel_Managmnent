<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-4">

  <!-- First Row -->
  <div class="row g-4 mb-4">

    <!-- Total Students -->
    <div class="col-md-3">
      <div class="card text-white h-100 shadow-sm" style="background: linear-gradient(135deg,#6a11cb,#2575fc);">
        <div class="card-body d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h6 class="card-title text-uppercase">Total Students</h6>
              <h3>220</h3>
            </div>
            <div class="card-icon fs-2">👨‍🎓</div>
          </div>
          <button class="btn btn-light btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#studentsModal">View Students</button>
        </div>
      </div>
    </div>

    <!-- Available Rooms -->
    <div class="col-md-3">
      <div class="card text-white h-100 shadow-sm" style="background: linear-gradient(135deg,#11998e,#38ef7d);">
        <div class="card-body d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h6 class="card-title text-uppercase">Available Rooms</h6>
              <h3>35</h3>
            </div>
            <div class="card-icon fs-2">🛏️</div>
          </div>
          <button class="btn btn-light btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#roomsModal">Manage Rooms</button>
        </div>
      </div>
    </div>

    <!-- Pending Payments -->
    <div class="col-md-3">
      <div class="card text-white h-100 shadow-sm" style="background: linear-gradient(135deg,#f7971e,#ffd200);">
        <div class="card-body d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h6 class="card-title text-uppercase">Pending Payments</h6>
              <h3>12</h3>
            </div>
            <div class="card-icon fs-2">💰</div>
          </div>
          <button class="btn btn-light btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#paymentsModal">View Payments</button>
        </div>
      </div>
    </div>

    <!-- Complaints -->
    <div class="col-md-3">
      <div class="card text-white h-100 shadow-sm" style="background: linear-gradient(135deg,#e53935,#e35d5b);">
        <div class="card-body d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <h6 class="card-title text-uppercase">Complaints</h6>
              <h3>5</h3>
            </div>
            <div class="card-icon fs-2">⚠️</div>
          </div>
          <button class="btn btn-light btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#complaintsModal">View Complaints</button>
        </div>
      </div>
    </div>

  </div>

  <!-- Second Row -->
  <div class="row g-4 mb-4">

    <!-- Student Attendance -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-start border-4 border-primary">
        <div class="card-body d-flex flex-column justify-content-between">
          <div>
            <h6 class="card-title">Student Attendance</h6>
            <div class="progress mb-2" style="height: 12px;">
              <div class="progress-bar bg-primary" role="progressbar" style="width: 80%"></div>
            </div>
            <small>80% present today</small>
          </div>
          <button class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#attendanceModal">View Attendance</button>
        </div>
      </div>
    </div>

    <!-- Rooms Occupancy -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-start border-4 border-success">
        <div class="card-body d-flex flex-column justify-content-between">
          <div>
            <h6 class="card-title">Rooms Occupancy</h6>
            <div class="progress mb-2" style="height: 12px;">
              <div class="progress-bar bg-success" role="progressbar" style="width: 70%"></div>
            </div>
            <small>70% rooms occupied</small>
          </div>
          <button class="btn btn-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#occupancyModal">Manage Rooms</button>
        </div>
      </div>
    </div>

    <!-- New Complaints -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-start border-4 border-danger">
        <div class="card-body d-flex flex-column justify-content-between">
          <div>
            <h6 class="card-title">New Complaints</h6>
            <p class="fs-4 mb-1">3</p>
            <small class="text-muted">In last 24 hours</small>
          </div>
          <button class="btn btn-danger btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#newComplaintsModal">Resolve Now</button>
        </div>
      </div>
    </div>

  </div>

</div>

<!-- ================== Modals ================== -->
<!-- Students Modal -->
<div class="modal fade" id="studentsModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">All Students</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr><th>#</th><th>Name</th><th>Father Name</th><th>CNIC</th><th>Phone</th><th>Room Status</th></tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Ali Khan</td><td>Ahmed Khan</td><td>12345-1234567-1</td><td>0300-1234567</td><td>Active</td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Rooms Modal -->
<div class="modal fade" id="roomsModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Available Rooms</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr><th>#</th><th>Room Number</th><th>Floor</th><th>Type</th><th>Status</th><th>Capacity</th></tr>
          </thead>
          <tbody><tr><td>101</td><td>101</td><td>1</td><td>Single</td><td>Available</td><td>1</td></tr></tbody>
        </table>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Payments Modal -->
<div class="modal fade" id="paymentsModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Pending Payments</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr><th>#</th><th>Student Name</th><th>Room Number</th><th>Amount</th><th>Due Date</th></tr>
          </thead>
          <tbody><tr><td>1</td><td>Ali Khan</td><td>101</td><td>5000</td><td>2025-11-30</td></tr></tbody>
        </table>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Complaints Modal -->
<div class="modal fade" id="complaintsModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Complaints</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr><th>#</th><th>Student Name</th><th>Complaint</th><th>Status</th><th>Submitted At</th></tr>
          </thead>
          <tbody><tr><td>1</td><td>Sara Ali</td><td>No hot water</td><td>Pending</td><td>2025-11-23</td></tr></tbody>
        </table>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Student Attendance</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><p>Attendance data can be displayed here.</p></div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Occupancy Modal -->
<div class="modal fade" id="occupancyModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Rooms Occupancy</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><p>Rooms occupancy details can be displayed here.</p></div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- New Complaints Modal -->
<div class="modal fade" id="newComplaintsModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">New Complaints</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><p>New complaints in last 24 hours can be listed here.</p></div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
