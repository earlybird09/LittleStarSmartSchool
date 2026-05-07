<?php
require 'header.php';

if (!$has_class) {
    echo "<div class='alert alert-warning'>You have no assigned classes.</div>";
    require 'footer.php';
    exit;
}

$class_ids_arr = [];
$assigned_classes->data_seek(0);
while ($c = $assigned_classes->fetch_assoc()) {
    $class_ids_arr[] = $c['id'];
}

$class_id = isset($_GET['class_id']) ? intval($_GET['class_id']) : $class_ids_arr[0];
if (!in_array($class_id, $class_ids_arr)) $class_id = $class_ids_arr[0];

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : '';
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : '';

// Fetch related data
$exams = $conn->query("SELECT * FROM exams WHERE class_id = $class_id ORDER BY date DESC");
$subjects = $conn->query("SELECT * FROM subjects WHERE class_id = $class_id");
$students = $conn->query("SELECT * FROM students WHERE class_id = $class_id ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_marks'])) {
    $student_ids = $_POST['student_id'];
    $marks_obtained = $_POST['marks_obtained'];
    $total_marks = $_POST['total_marks'];

    foreach ($student_ids as $sid) {
        $mo = $marks_obtained[$sid];
        $tm = $total_marks[$sid];
        
        // Delete existing marks
        $conn->query("DELETE FROM marks WHERE exam_id=$exam_id AND subject_id=$subject_id AND student_id=$sid");
        
        if ($mo !== '') {
            $stmt = $conn->prepare("INSERT INTO marks (exam_id, student_id, subject_id, marks_obtained, total_marks) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiidd", $exam_id, $sid, $subject_id, $mo, $tm);
            $stmt->execute();
        }
    }
    $msg = "<div class='alert alert-success mt-3'>Marks saved successfully!</div>";
}

$existing_marks = [];
if ($exam_id && $subject_id) {
    $m_query = $conn->query("SELECT * FROM marks WHERE exam_id=$exam_id AND subject_id=$subject_id");
    while ($m = $m_query->fetch_assoc()) {
        $existing_marks[$m['student_id']] = $m;
    }
}

// Reset classes pointer
$assigned_classes->data_seek(0);
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Enter Marks</h2>
        <p class="text-muted">Record student scores for exams</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 rounded-4">
    <div class="card-body p-4 bg-light">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="fw-bold mb-2">Class</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <?php while ($c = $assigned_classes->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>>
                            Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-2">Exam</label>
                <select name="exam_id" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Select Exam --</option>
                    <?php while ($e = $exams->fetch_assoc()): ?>
                        <option value="<?= $e['id'] ?>" <?= $exam_id == $e['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['exam_name']) ?> (<?= date('d M', strtotime($e['date'])) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="fw-bold mb-2">Subject</label>
                <select name="subject_id" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Select Subject --</option>
                    <?php while ($s = $subjects->fetch_assoc()): ?>
                        <option value="<?= $s['id'] ?>" <?= $subject_id == $s['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['subject_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-2"></i>Load</button>
            </div>
        </form>
        <?= isset($msg) ? $msg : '' ?>
    </div>
</div>

<?php if ($exam_id && $subject_id): ?>
<form action="?class_id=<?= $class_id ?>&exam_id=<?= $exam_id ?>&subject_id=<?= $subject_id ?>" method="POST">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Total Marks</th>
                            <th>Marks Obtained</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $students->fetch_assoc()): 
                            $em = isset($existing_marks[$row['id']]) ? $existing_marks[$row['id']] : null;
                        ?>
                        <tr>
                            <td class="fw-bold">
                                <input type="hidden" name="student_id[]" value="<?= $row['id'] ?>">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random" class="rounded-circle me-3" width="35">
                                    <?= htmlspecialchars($row['name']) ?>
                                </div>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="total_marks[<?= $row['id'] ?>]" class="form-control" value="<?= $em ? $em['total_marks'] : '100.00' ?>" required>
                            </td>
                            <td>
                                <input type="number" step="0.01" name="marks_obtained[<?= $row['id'] ?>]" class="form-control" value="<?= $em ? $em['marks_obtained'] : '' ?>" placeholder="Enter marks">
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-4">
                <button type="submit" name="save_marks" class="btn btn-success btn-lg px-5 shadow"><i class="fas fa-save me-2"></i> Save Marks</button>
            </div>
        </div>
    </div>
</form>
<?php endif; ?>

<?php require 'footer.php'; ?>
