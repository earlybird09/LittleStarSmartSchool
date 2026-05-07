<?php
require 'header.php';

$student_id = $_SESSION['user_id'];
$class_id = $student['class_id'];

// Get exams for this student's class
$exams = $conn->query("
    SELECT e.* 
    FROM exams e 
    WHERE e.class_id = $class_id 
    ORDER BY e.date DESC
");

$marks_query = $conn->query("
    SELECT m.*, s.subject_name 
    FROM marks m 
    JOIN subjects s ON m.subject_id = s.id 
    WHERE m.student_id = $student_id
");

$marks_data = [];
while ($m = $marks_query->fetch_assoc()) {
    $marks_data[$m['exam_id']][] = $m;
}
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">My Exam Results</h2>
        <p class="text-muted">View your academic performance</p>
    </div>
</div>

<?php if ($exams->num_rows > 0): ?>
    <?php while ($exam = $exams->fetch_assoc()): ?>
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-file-signature me-2 text-info"></i><?= htmlspecialchars($exam['exam_name']) ?></h5>
                    <span class="text-muted"><i class="fas fa-calendar-alt me-2"></i><?= date('d M Y', strtotime($exam['date'])) ?></span>
                </div>
            </div>
            <div class="card-body p-4">
                <?php if (isset($marks_data[$exam['id']])): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start">Subject</th>
                                    <th>Total Marks</th>
                                    <th>Marks Obtained</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_max = 0;
                                $total_obt = 0;
                                foreach ($marks_data[$exam['id']] as $m): 
                                    $total_max += $m['total_marks'];
                                    $total_obt += $m['marks_obtained'];
                                    $pct = ($m['marks_obtained'] / $m['total_marks']) * 100;
                                ?>
                                    <tr>
                                        <td class="text-start fw-bold text-dark"><i class="fas fa-book-open me-2 text-primary opacity-50"></i><?= htmlspecialchars($m['subject_name']) ?></td>
                                        <td class="text-muted"><?= $m['total_marks'] ?></td>
                                        <td class="fw-bold fs-5 <?= $pct >= 35 ? 'text-success' : 'text-danger' ?>"><?= $m['marks_obtained'] ?></td>
                                        <td><span class="badge <?= $pct >= 35 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2"><?= number_format($pct, 2) ?>%</span></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr class="table-info border-info">
                                    <td class="text-start fw-bold fs-5 text-dark">Overall Total</td>
                                    <td class="fw-bold fs-5 text-dark"><?= $total_max ?></td>
                                    <td class="fw-bold fs-4 text-primary"><?= $total_obt ?></td>
                                    <td class="fw-bold fs-5 text-dark">
                                        <?php if ($total_max > 0): ?>
                                            <?= number_format(($total_obt / $total_max) * 100, 2) ?>%
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light border border-info text-info d-flex align-items-center mb-0" role="alert">
                        <i class="fas fa-info-circle fa-2x me-3"></i>
                        <div>
                            <strong>Results Pending</strong><br>
                            Results for this exam have not been published yet.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-5 text-center text-muted">
            <i class="fas fa-folder-open fa-4x mb-3 opacity-25"></i>
            <h4>No Exams Found</h4>
            <p>You have not been assigned to any exams yet.</p>
        </div>
    </div>
<?php endif; ?>

<?php require 'footer.php'; ?>
