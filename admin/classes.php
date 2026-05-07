<?php
require 'header.php';

// Handle Add Class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_class'])) {
    $class_name = intval($_POST['class_name']); // 1 to 5
    $section = sanitizeInput($_POST['section']);
    $teacher_id = isset($_POST['teacher_id']) && $_POST['teacher_id'] !== '' ? intval($_POST['teacher_id']) : NULL;

    $stmt = $conn->prepare("INSERT INTO classes (class_name, section, teacher_id) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $class_name, $section, $teacher_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Class added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error adding class: " . htmlspecialchars($stmt->error) . "</div>";
    }
}

// Handle Update Class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_class'])) {
    $class_id = intval($_POST['class_id']);
    $teacher_id = isset($_POST['teacher_id']) && $_POST['teacher_id'] !== '' ? intval($_POST['teacher_id']) : NULL;

    $stmt = $conn->prepare("UPDATE classes SET teacher_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $teacher_id, $class_id);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Class updated successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>Error updating class: " . htmlspecialchars($stmt->error) . "</div>";
    }
}

// Handle Delete Class
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM classes WHERE id = $id");
    header("Location: classes.php");
    exit;
}

// Fetch Classes
$classes = $conn->query("
    SELECT c.*, t.name as teacher_name 
    FROM classes c 
    LEFT JOIN teachers t ON c.teacher_id = t.id 
    ORDER BY c.class_name ASC, c.section ASC
");
// Fetch Teachers for dropdowns
$teachers = $conn->query("SELECT * FROM teachers ORDER BY name ASC");
$teachers_arr = [];
while ($t = $teachers->fetch_assoc()) {
    $teachers_arr[] = $t;
}
?>

<?= isset($msg) ? $msg : '' ?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Manage Classes</h2>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">
            <i class="fas fa-plus"></i> Add New Class
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Class Level</th>
                        <th>Section</th>
                        <th>Assigned Class Teacher</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $classes->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge bg-secondary rounded-pill px-3 py-2 fs-6">Class <?= $row['class_name'] ?></span></td>
                        <td><span class="fw-bold text-dark fs-5"><?= htmlspecialchars($row['section']) ?></span></td>
                        <td>
                            <?php if ($row['teacher_name']): ?>
                                <span class="text-success fw-bold"><i class="fas fa-user-tie me-2"></i><?= htmlspecialchars($row['teacher_name']) ?></span>
                            <?php else: ?>
                                <span class="text-danger fst-italic">Not Assigned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info text-white me-1" data-bs-toggle="modal" data-bs-target="#editClassModal<?= $row['id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                            <a href="classes.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this class? All linked students will have class_id set to NULL')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>

                    <!-- Edit Class Modal -->
                    <div class="modal fade" id="editClassModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="" method="POST">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title">Edit Class <?= $row['class_name'] ?> (<?= htmlspecialchars($row['section']) ?>)</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="class_id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label class="fw-bold">Assign Class Teacher</label>
                                            <select name="teacher_id" class="form-select form-select-lg">
                                                <option value="">-- No Teacher Assigned --</option>
                                                <?php foreach ($teachers_arr as $t): ?>
                                                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $row['teacher_id'] ? 'selected' : '' ?>><?= htmlspecialchars($t['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" name="update_class" class="btn btn-info text-white">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Class Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add Class</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Class Level (1 to 5)</label>
                        <select name="class_name" class="form-select" required>
                            <option value="1">Class 1</option>
                            <option value="2">Class 2</option>
                            <option value="3">Class 3</option>
                            <option value="4">Class 4</option>
                            <option value="5">Class 5</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Section</label>
                        <input type="text" name="section" class="form-control" placeholder="e.g. A, B, C" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold mb-2">Class Teacher (Optional)</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">-- Select Teacher --</option>
                            <?php foreach ($teachers_arr as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_class" class="btn btn-primary">Save Class</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
