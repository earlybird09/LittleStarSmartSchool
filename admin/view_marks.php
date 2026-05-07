<?php
require 'header.php';

if (!isset($_GET['exam_id']) || !isset($_GET['class_id'])) {
    header("Location: exams.php");
    exit;
}
$exam_id = intval($_GET['exam_id']);
$class_id = intval($_GET['class_id']);

$exam = $conn->query("SELECT * FROM exams WHERE id = $exam_id")->fetch_assoc();
$class = $conn->query("SELECT * FROM classes WHERE id = $class_id")->fetch_assoc();

// Fetch subjects for this class
$subjects = $conn->query("SELECT * FROM subjects WHERE class_id = $class_id ORDER BY id ASC");
$subject_list = [];
while ($sub = $subjects->fetch_assoc()) {
    $subject_list[] = $sub;
}

// Fetch students for this class
$students = $conn->query("SELECT * FROM students WHERE class_id = $class_id ORDER BY name ASC");

// Fetch marks
$marks_query = $conn->query("SELECT * FROM marks WHERE exam_id = $exam_id");
$marks_data = [];
while ($m = $marks_query->fetch_assoc()) {
    $marks_data[$m['student_id']][$m['subject_id']] = $m;
}
?>

<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h2 class="text-dark fw-bold mb-1"><i class="fas fa-chart-line me-2 text-primary"></i>Exam Results</h2>
        <div class="d-flex align-items-center mt-2">
            <span class="badge bg-primary fs-6 me-2 px-3 py-2"><i class="fas fa-scroll me-1"></i><?= htmlspecialchars($exam['exam_name']) ?></span>
            <span class="badge bg-secondary fs-6 px-3 py-2"><i class="fas fa-chalkboard me-1"></i>Class <?= $class['class_name'] ?> (<?= htmlspecialchars($class['section']) ?>)</span>
        </div>
    </div>
    <div class="col-md-4 text-end">
        <a href="exams.php" class="btn btn-secondary px-4 shadow-sm border-0"><i class="fas fa-arrow-left me-2"></i>Back to Exams</a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle text-center mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th class="text-start bg-light">Student Name</th>
                        <?php foreach ($subject_list as $sub): ?>
                            <th class="bg-light"><?= htmlspecialchars($sub['subject_name']) ?></th>
                        <?php endforeach; ?>
                        <th class="bg-light bg-opacity-75 bg-info text-dark">Total</th>
                        <th class="bg-light bg-opacity-75 bg-primary text-dark">Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($stu = $students->fetch_assoc()): 
                        $total_marks = 0;
                        $obtained_marks = 0;
                        $has_marks = false;
                    ?>
                    <tr>
                        <td class="text-start fw-bold text-dark">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($stu['name']) ?>&background=random&color=fff&rounded=true" class="me-3 shadow-sm" width="35" height="35" alt="Avatar">
                                <?= htmlspecialchars($stu['name']) ?>
                            </div>
                        </td>
                        <?php foreach ($subject_list as $sub): 
                            $m_val = '-';
                            if (isset($marks_data[$stu['id']][$sub['id']])) {
                                $mark_info = $marks_data[$stu['id']][$sub['id']];
                                $m_val = $mark_info['marks_obtained'] . ' / ' . $mark_info['total_marks'];
                                $obtained_marks += $mark_info['marks_obtained'];
                                $total_marks += $mark_info['total_marks'];
                                $has_marks = true;
                            }
                        ?>
                            <td class="<?= $m_val == '-' ? 'text-muted' : 'fw-bold' ?>"><?= $m_val ?></td>
                        <?php endforeach; ?>
                        
                        <td class="fw-bold bg-info bg-opacity-10 text-dark border-start border-info">
                            <?= $has_marks ? $obtained_marks . ' / ' . $total_marks : '-' ?>
                        </td>
                        <td class="fw-bold bg-primary bg-opacity-10 text-primary border-start border-primary">
                            <?php 
                                if ($has_marks && $total_marks > 0) {
                                    $percentage = ($obtained_marks / $total_marks) * 100;
                                    echo number_format($percentage, 2) . '%';
                                } else {
                                    echo '-';
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
