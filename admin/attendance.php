<?php
require 'header.php';

$filter_date = isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$filter_class = isset($_GET['class_id']) && !empty($_GET['class_id']) ? intval($_GET['class_id']) : null;

// Build query with prepared statement
$query = "
    SELECT s.name as student_name, c.class_name, c.section, 
           IFNULL(a.status, 'Not Marked') as status, ? as report_date
    FROM students s 
    JOIN classes c ON s.class_id = c.id 
    LEFT JOIN attendance a ON a.student_id = s.id AND a.class_id = s.class_id AND a.date = ?
    WHERE 1=1
";
$params = [$filter_date, $filter_date];
$types = 'ss';

if ($filter_class) {
    $query .= " AND s.class_id = ?";
    $params[] = $filter_class;
    $types .= 'i';
}
$query .= " ORDER BY c.class_name ASC, s.name ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$attendance = $stmt->get_result();

$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC, section ASC");
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Attendance Report</h2>
        <p class="text-muted">View student attendance logs</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white rounded-4">
    <div class="card-body p-4">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="fw-bold mb-2">Select Date</label>
                <input type="date" name="date" class="form-control form-control-lg bg-light" value="<?= isset($_GET['date']) ? $_GET['date'] : date('Y-m-d') ?>">
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-2">Filter by Class</label>
                <select name="class_id" class="form-select form-select-lg bg-light">
                    <option value="">-- All Classes --</option>
                    <?php while ($c = $classes->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" <?= $filter_class == $c['id'] ? 'selected' : '' ?>>
                            Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-filter me-2"></i>Filter Records</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $attendance->fetch_assoc()): ?>
                    <tr>
                        <td class="text-muted"><i class="fas fa-calendar-alt me-2"></i><?= date('d M Y', strtotime($row['report_date'])) ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['student_name']) ?>&background=random&color=fff&rounded=true" class="me-3 shadow-sm" width="35" height="35" alt="Avatar">
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['student_name']) ?></span>
                            </div>
                        </td>
                        <td>Class <?= $row['class_name'] ?> (<?= htmlspecialchars($row['section']) ?>)</td>
                        <td>
                            <?php if ($row['status'] == 'Present'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 border border-success border-opacity-25 rounded-pill"><i class="fas fa-check-circle me-1"></i> Present</span>
                            <?php elseif ($row['status'] == 'Absent'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 border border-danger border-opacity-25 rounded-pill"><i class="fas fa-times-circle me-1"></i> Absent</span>
                            <?php else: ?>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 border border-info border-opacity-25 rounded-pill"><i class="fas fa-question-circle me-1"></i> Not Marked</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
