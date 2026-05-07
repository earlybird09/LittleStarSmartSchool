<?php
require 'header.php';

// Fetch stats
$stu_query = "SELECT COUNT(*) as ttl FROM students";
$student_count = $conn->query($stu_query)->fetch_assoc()['ttl'];

$tech_query = "SELECT COUNT(*) as ttl FROM teachers";
$teacher_count = $conn->query($tech_query)->fetch_assoc()['ttl'];

$cls_query = "SELECT COUNT(*) as ttl FROM classes";
$class_count = $conn->query($cls_query)->fetch_assoc()['ttl'];

// Today's attendance
$today = date('Y-m-d');
$att_query = "SELECT COUNT(*) as ttl FROM attendance WHERE date = '$today' AND status='Present'";
$present_count = $conn->query($att_query)->fetch_assoc()['ttl'];
?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card card-stat bg-primary text-white" style="border-left-color: #1a365d;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Students</h6>
                    <h2 class="mb-0 fw-bold"><?= $student_count ?></h2>
                </div>
                <div><i class="fas fa-user-graduate fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-success text-white" style="border-left-color: #146c43;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Teachers</h6>
                    <h2 class="mb-0 fw-bold"><?= $teacher_count ?></h2>
                </div>
                <div><i class="fas fa-chalkboard-teacher fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-warning text-dark" style="border-left-color: #d39e00;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Total Classes</h6>
                    <h2 class="mb-0 fw-bold"><?= $class_count ?></h2>
                </div>
                <div><i class="fas fa-chalkboard fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat bg-danger text-white" style="border-left-color: #b02a37;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Present Today</h6>
                    <h2 class="mb-0 fw-bold"><?= $present_count ?></h2>
                </div>
                <div><i class="fas fa-calendar-check fa-3x opacity-50"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white pb-0 border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-dark">Recent Activities</h5>
            </div>
            <div class="card-body px-4">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0"><i class="fas fa-check-circle text-success me-2"></i> Attendance marked for Class 1 by Ramesh Kumar</li>
                    <li class="list-group-item px-0"><i class="fas fa-check-circle text-success me-2"></i> Results published for Quarterly Exams</li>
                    <li class="list-group-item px-0"><i class="fas fa-info-circle text-primary me-2"></i> New student Rahul Sharma enrolled in Class 1</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
