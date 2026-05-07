<?php
require 'header.php';

// Handle Add Exam
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_exam'])) {
    $exam_name = sanitizeInput($_POST['exam_name']);
    $class_id = intval($_POST['class_id']);
    $date = sanitizeInput($_POST['date']);

    $stmt = $conn->prepare("INSERT INTO exams (exam_name, class_id, date) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $exam_name, $class_id, $date);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Exam added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error adding exam!</div>";
    }
}

// Handle Delete Exam
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM exams WHERE id = $id");
    header("Location: exams.php");
    exit;
}

// Fetch Exams
$exams = $conn->query("
    SELECT e.*, c.class_name, c.section 
    FROM exams e 
    LEFT JOIN classes c ON e.class_id = c.id 
    ORDER BY e.date DESC
");

// Fetch Classes for dropdown
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC, section ASC");
?>

<?= isset($msg) ? $msg : '' ?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Manage Exams</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#addExamModal">
            <i class="fas fa-plus-circle me-2"></i> Schedule New Exam
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Exam Date</th>
                        <th>Exam Name</th>
                        <th>Class</th>
                        <th class="text-center">Results</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $exams->fetch_assoc()): ?>
                    <tr>
                        <td class="text-muted"><i class="fas fa-calendar-alt me-2 text-primary"></i><?= date('d M Y', strtotime($row['date'])) ?></td>
                        <td><span class="fw-bold text-dark fs-6"><?= htmlspecialchars($row['exam_name']) ?></span></td>
                        <td><span class="badge bg-secondary rounded-pill px-3 py-2">Class <?= $row['class_name'] ?> (<?= htmlspecialchars($row['section']) ?>)</span></td>
                        <td class="text-center">
                            <a href="view_marks.php?exam_id=<?= $row['id'] ?>&class_id=<?= $row['class_id'] ?>" class="btn btn-sm btn-outline-info rounded-pill px-3">
                                <i class="fas fa-chart-bar me-1"></i> View Results
                            </a>
                        </td>
                        <td class="text-center">
                            <a href="exams.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle p-2" onclick="return confirm('Deleting this exam will also delete all associated marks! Are you sure?')" data-bs-toggle="tooltip" title="Delete Exam"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Exam Modal -->
<div class="modal fade" id="addExamModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-calendar-plus me-2"></i>Schedule Exam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4 bg-light">
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Exam Title <span class="text-danger">*</span></label>
                        <input type="text" name="exam_name" class="form-control form-control-lg border-0 shadow-sm" placeholder="e.g. Mid Term Exam 2026" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Target Class <span class="text-danger">*</span></label>
                        <select name="class_id" class="form-select form-select-lg border-0 shadow-sm" required>
                            <option value="">-- Select Target Class --</option>
                            <?php while ($c = $classes->fetch_assoc()): ?>
                                <option value="<?= $c['id'] ?>">Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Exam Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control form-control-lg border-0 shadow-sm" required>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 p-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_exam" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i>Schedule Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Enable tooltips
    document.addEventListener("DOMContentLoaded", function(){
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<?php require 'footer.php'; ?>
