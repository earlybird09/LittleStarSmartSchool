<?php
require 'header.php';

if (!$has_class) {
    echo "<div class='alert alert-warning shadow-sm rounded-3 border-0'><i class='fas fa-exclamation-triangle me-2'></i> You have not been assigned any class yet. Please contact the administrator.</div>";
    require 'footer.php';
    exit;
}

$class_ids_arr = [];
$assigned_classes->data_seek(0);
while ($c = $assigned_classes->fetch_assoc()) {
    $class_ids_arr[] = $c['id'];
}
$class_ids_str = implode(',', $class_ids_arr);

$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : $class_ids_arr[0];

if (!in_array($class_id, $class_ids_arr)) {
    $class_id = $class_ids_arr[0];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_attendance'])) {
    $student_ids = $_POST['student_id'] ?? [];
    $statuses = $_POST['status'] ?? [];
    
    // Clear existing for this date and class
    $conn->query("DELETE FROM attendance WHERE class_id = $class_id AND date = '$date'");
    
    $stmt = $conn->prepare("INSERT INTO attendance (student_id, class_id, date, status) VALUES (?, ?, ?, ?)");
    foreach ($student_ids as $sid) {
        $status = isset($statuses[$sid]) ? $statuses[$sid] : 'Absent';
        $stmt->bind_param("iiss", $sid, $class_id, $date, $status);
        $stmt->execute();
    }
    $msg = "<div class='alert alert-success mt-3 shadow-sm rounded-3 border-0'><i class='fas fa-check-circle me-2'></i> Attendance saved successfully!</div>";
}

$students = $conn->query("SELECT * FROM students WHERE class_id = $class_id ORDER BY name ASC");
$existing_attendance = [];
$att_query = $conn->query("SELECT student_id, status FROM attendance WHERE class_id = $class_id AND date = '$date'");
while ($r = $att_query->fetch_assoc()) {
    $existing_attendance[$r['student_id']] = $r['status'];
}

// Ensure the class query is reset
$assigned_classes->data_seek(0);
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Record Attendance</h2>
        <p class="text-muted">Daily roll call for your students</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white rounded-4">
    <div class="card-body p-4">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="fw-bold mb-2">Select Date</label>
                <input type="date" name="date" class="form-control form-control-lg bg-light" value="<?= $date ?>" onchange="this.form.submit()">
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-2">Select Class</label>
                <select name="class_id" class="form-select form-select-lg bg-light" onchange="this.form.submit()">
                    <?php 
                    $assigned_classes->data_seek(0);
                    while ($c = $assigned_classes->fetch_assoc()): 
                    ?>
                        <option value="<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>>
                            Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </form>
        <?= isset($msg) ? $msg : '' ?>
    </div>
</div>

<?php if ($students->num_rows > 0): ?>
<form action="?date=<?= $date ?>&class_id=<?= $class_id ?>" method="POST">
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 border-0">Student Name</th>
                        <th class="border-0">Gender</th>
                        <th class="border-0">Parent Name</th>
                        <th class="border-0 text-center">Actions</th>
                        <th class="pe-3 border-0 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php while ($row = $students->fetch_assoc()): 
                        $status = isset($existing_attendance[$row['id']]) ? $existing_attendance[$row['id']] : 'Present';
                    ?>
                    <tr>
                        <td class="ps-3 fw-bold text-dark border-bottom-1">
                            <input type="hidden" name="student_id[]" value="<?= $row['id'] ?>">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random&color=fff&rounded=true" class="me-3 shadow-sm" width="35" height="35" alt="Avatar">
                                <?= htmlspecialchars($row['name']) ?>
                            </div>
                        </td>
                        <td class="border-bottom-1 text-muted"><?= htmlspecialchars($row['gender']) ?></td>
                        <td class="border-bottom-1 text-muted"><?= htmlspecialchars($row['parent_name']) ?></td>
                        <td class="text-center border-bottom-1">
                            <div class="btn-group shadow-sm" role="group" aria-label="Attendance toggle">
                                <input type="radio" class="btn-check" name="status[<?= $row['id'] ?>]" id="present_<?= $row['id'] ?>" value="Present" <?= $status == 'Present' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-success px-4 py-2" for="present_<?= $row['id'] ?>"><i class="fas fa-check-circle me-1"></i>P</label>
                                
                                <input type="radio" class="btn-check" name="status[<?= $row['id'] ?>]" id="absent_<?= $row['id'] ?>" value="Absent" <?= $status == 'Absent' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-danger px-4 py-2" for="absent_<?= $row['id'] ?>"><i class="fas fa-times-circle me-1"></i>A</label>
                            </div>
                        </td>
                        <td class="text-center pe-3 border-bottom-1">
                            <?php if ($status == 'Present'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 border border-success border-opacity-25 w-100"><i class="fas fa-check me-1"></i> Present</span>
                            <?php else: ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 border border-danger border-opacity-25 w-100"><i class="fas fa-times me-1"></i> Absent</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="text-end mb-5">
    <button type="submit" name="save_attendance" class="btn btn-primary btn-lg shadow-sm px-5"><i class="fas fa-save me-2"></i> Save All Records</button>
</div>
</form>
<?php else: ?>
<div class="alert alert-info shadow-sm rounded-3 border-0 py-4"><i class="fas fa-info-circle me-2"></i> No students are currently assigned to this class.</div>
<?php endif; ?>

<?php require 'footer.php'; ?>
