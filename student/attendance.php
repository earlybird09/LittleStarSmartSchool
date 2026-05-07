<?php
require 'header.php';

// ================= GET MONTH =================
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

// ================= GET STUDENT ID =================
// Make sure session stores correct student id
$student_id = $_SESSION['user_id'] ?? 0;

if (!$student_id) {
    echo "<div class='alert alert-danger'>Student not logged in properly.</div>";
    require 'footer.php';
    exit;
}

// ================= FETCH ATTENDANCE =================
$stmt = $conn->prepare("
    SELECT date, status 
    FROM attendance 
    WHERE student_id = ? 
    AND date LIKE ? 
    ORDER BY date DESC
");

$month_param = $month . '-%';
$stmt->bind_param("is", $student_id, $month_param);
$stmt->execute();
$att_query = $stmt->get_result();

// ================= CALCULATE SUMMARY =================
$total_days = 0;
$present = 0;
$absent = 0;

$temp_data = [];
while ($row = $att_query->fetch_assoc()) {
    $temp_data[] = $row;
    $total_days++;

    if ($row['status'] == 'Present') {
        $present++;
    } else {
        $absent++;
    }
}

// Calculate percentage
$percentage = $total_days > 0 ? round(($present / $total_days) * 100) : 0;
?>

<!-- ================= UI ================= -->

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">My Attendance</h2>
        <p class="text-muted">Track your daily presence</p>
    </div>
</div>

<!-- FILTER -->
<div class="card shadow-sm border-0 mb-4 bg-white rounded-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="fw-bold mb-2 text-muted">Filter by Month</label>
                <input type="month" name="month" 
                       class="form-control form-control-lg bg-light border-0 shadow-sm" 
                       value="<?= htmlspecialchars($month) ?>" 
                       onchange="this.form.submit()">
            </div>
        </form>
    </div>
</div>

<!-- SUMMARY -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h5>Total Days</h5>
            <h3><?= $total_days ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h5 class="text-success">Present</h5>
            <h3><?= $present ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h5 class="text-danger">Absent</h5>
            <h3><?= $absent ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm text-center p-3">
            <h5>Attendance %</h5>
            <h3><?= $percentage ?>%</h3>
        </div>
    </div>
</div>

<!-- TABLE -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($temp_data)): ?>
                        <?php foreach ($temp_data as $row): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                <i class="fas fa-calendar-day me-3 text-info"></i>
                                <?= date('l, d F Y', strtotime($row['date'])) ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['status'] == 'Present'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-4 py-2 border border-success border-opacity-25">
                                        Present
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-4 py-2 border border-danger border-opacity-25">
                                        Absent
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted py-5">
                                No attendance recorded for this month.
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>