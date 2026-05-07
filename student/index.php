<?php
require 'header.php';

// Calculate attendance percentage
$att_query = $conn->query("SELECT * FROM attendance WHERE student_id = $student_id");
$total_days = $att_query->num_rows;
$present_days = 0;
while ($att = $att_query->fetch_assoc()) {
    if ($att['status'] == 'Present') $present_days++;
}
$att_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;
?>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #5856D6, #6B63D6); color: white;">
            <div class="card-body p-5 position-relative">
                <i class="fas fa-graduation-cap position-absolute opacity-25" style="font-size: 150px; right: -20px; bottom: -20px;"></i>
                <h2 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars($student['name']) ?>!</h2>
                <p class="fs-5 opacity-75 mb-4">Class <?= $student['class_name'] ?> (<?= htmlspecialchars($student['section']) ?>)</p>
                <div class="d-flex align-items-center">
                    <div class="me-4">
                        <small class="text-uppercase fw-bold opacity-75 d-block">Student ID</small>
                        <span class="fs-4 fw-bold">#<?= str_pad($student['id'], 4, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div>
                        <small class="text-uppercase fw-bold opacity-75 d-block">DOB</small>
                        <span class="fs-4 fw-bold"><?= date('d M Y', strtotime($student['dob'])) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 text-center h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <h5 class="fw-bold text-muted mb-3">Overall Attendance</h5>
                <div class="position-relative d-inline-block mx-auto mb-3" style="width: 120px; height: 120px;">
                    <svg class="w-100 h-100" viewBox="0 0 36 36">
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#eee" stroke-width="3" />
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="<?= $att_percentage > 75 ? '#27ae60' : ($att_percentage > 50 ? '#f39c12' : '#e74c3c') ?>" stroke-width="3" stroke-dasharray="<?= $att_percentage ?>, 100" />
                    </svg>
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <h3 class="fw-bold mb-0 <?= $att_percentage > 75 ? 'text-success' : ($att_percentage > 50 ? 'text-warning' : 'text-danger') ?>"><?= $att_percentage ?>%</h3>
                    </div>
                </div>
                <p class="mb-0 text-muted fw-bold"><?= $present_days ?> out of <?= $total_days ?> days</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 text-center">
                <div class="mb-3"><i class="fas fa-calendar-check fa-3x text-info"></i></div>
                <h4 class="fw-bold">My Attendance</h4>
                <p class="text-muted">View your daily roll call records</p>
                <a href="attendance.php" class="btn btn-outline-info rounded-pill px-4">View Records</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 text-center">
                <div class="mb-3"><i class="fas fa-award fa-3x text-info"></i></div>
                <h4 class="fw-bold">Exam Results</h4>
                <p class="text-muted">Check your marks and performance</p>
                <a href="results.php" class="btn btn-outline-warning text-dark rounded-pill px-4 fw-bold">View Results</a>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
