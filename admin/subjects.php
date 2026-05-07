<?php
require 'header.php';

// Handle Add Subject
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_subject'])) {
    $subject_name = sanitizeInput($_POST['subject_name']);
    $class_id = intval($_POST['class_id']);

    $stmt = $conn->prepare("INSERT INTO subjects (subject_name, class_id) VALUES (?, ?)");
    $stmt->bind_param("si", $subject_name, $class_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Subject added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error adding subject!</div>";
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM subjects WHERE id = $id");
    header("Location: subjects.php");
    exit;
}

// Fetch Subjects
$subjects = $conn->query("
    SELECT s.*, c.class_name, c.section 
    FROM subjects s 
    LEFT JOIN classes c ON s.class_id = c.id 
    ORDER BY c.class_name ASC, s.subject_name ASC
");
// Fetch Classes for dropdown
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC, section ASC");
$classes_arr = [];
while ($c = $classes->fetch_assoc()) {
    $classes_arr[] = $c;
}
?>

<?= isset($msg) ? $msg : '' ?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Manage Subjects</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
            <i class="fas fa-plus"></i> Add New Subject
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Subject ID</th>
                        <th>Subject Name</th>
                        <th>Assigned Class</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $subjects->fetch_assoc()): ?>
                    <tr>
                        <td class="text-muted fw-bold">#<?= $row['id'] ?></td>
                        <td><span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="fas fa-book me-2"></i><?= htmlspecialchars($row['subject_name']) ?></span></td>
                        <td>Class <?= $row['class_name'] ?> (<?= htmlspecialchars($row['section']) ?>)</td>
                        <td>
                            <a href="subjects.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this subject?')"><i class="fas fa-trash"></i> Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-book-medical me-2"></i>Add Subject</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Subject Name</label>
                        <input type="text" name="subject_name" class="form-control form-control-lg" placeholder="e.g. Mathematics" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Assign to Class</label>
                        <select name="class_id" class="form-select form-select-lg" required>
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes_arr as $c): ?>
                                <option value="<?= $c['id'] ?>">Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer pb-4 pe-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_subject" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Save Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
