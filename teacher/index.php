<?php
require 'header.php';

if (!$has_class) {
    echo "<div class='alert alert-warning shadow-sm rounded-3 border-0'><i class='fas fa-exclamation-triangle me-2'></i> You have not been assigned any class yet. Please contact the administrator.</div>";
    require 'footer.php';
    exit;
}

// Fetch stats for the teacher's classes
$class_ids_arr = [];
while ($c = $assigned_classes->fetch_assoc()) {
    $class_ids_arr[] = $c['id'];
}
$class_ids_str = implode(',', $class_ids_arr);

$stu_query = "SELECT COUNT(*) as ttl FROM students WHERE class_id IN ($class_ids_str)";
$student_count = $conn->query($stu_query)->fetch_assoc()['ttl'];

$today = date('Y-m-d');
$att_query = "SELECT COUNT(*) as ttl FROM attendance WHERE date = '$today' AND status='Present' AND class_id IN ($class_ids_str)";
$present_count = $conn->query($att_query)->fetch_assoc()['ttl'];
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Overview</h2>
        <p class="text-muted">Summary of your assigned classes</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card card-stat text-white" style="background: linear-gradient(135deg, #5856D6, #6B63D6); border-left-color: #3F39B5;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 fw-bold text-white-50">Total Students</h6>
                    <h2 class="mb-0 fw-bold"><?= $student_count ?></h2>
                </div>
                <div><i class="fas fa-users fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-stat text-white" style="background: linear-gradient(135deg, #27ae60, #2ecc71); border-left-color: #1e8449;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2 fw-bold text-white-50">Present Today</h6>
                    <h2 class="mb-0 fw-bold"><?= $present_count ?></h2>
                </div>
                <div><i class="fas fa-calendar-check fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chalkboard me-2 text-primary"></i>My Classes</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <?php 
            $assigned_classes->data_seek(0); 
            while($c = $assigned_classes->fetch_assoc()): 
            ?>
            <div class="col-md-4">
                <div class="bg-light p-4 rounded-3 text-center border">
                    <h4 class="fw-bold text-dark mb-1">Class <?= $c['class_name'] ?></h4>
                    <span class="badge bg-secondary mb-3 px-3 py-2">Section <?= htmlspecialchars($c['section']) ?></span>
                    <div class="d-grid gap-2">
                        <a href="students.php?class_id=<?= $c['id'] ?>" class="btn btn-outline-primary"><i class="fas fa-users me-2"></i>Students</a>
                        <a href="attendance.php?class_id=<?= $c['id'] ?>" class="btn btn-primary"><i class="fas fa-check-square me-2"></i>Attendance</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
