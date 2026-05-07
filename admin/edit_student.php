<?php
require 'header.php';

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit;
}
$id = intval($_GET['id']);
$student = $conn->query("SELECT * FROM students WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_student'])) {
    $name = sanitizeInput($_POST['name']);
    $username = sanitizeInput($_POST['username']);
    $dob = sanitizeInput($_POST['dob']);
    $gender = sanitizeInput($_POST['gender']);
    $parent_name = sanitizeInput($_POST['parent_name']);
    $contact = sanitizeInput($_POST['contact']);
    $class_id = intval($_POST['class_id']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE students SET name=?, username=?, password=?, dob=?, gender=?, parent_name=?, contact=?, class_id=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $name, $username, $password, $dob, $gender, $parent_name, $contact, $class_id, $id);
    } else {
        $stmt = $conn->prepare("UPDATE students SET name=?, username=?, dob=?, gender=?, parent_name=?, contact=?, class_id=? WHERE id=?");
        $stmt->bind_param("sssssssi", $name, $username, $dob, $gender, $parent_name, $contact, $class_id, $id);
    }
    
    if ($stmt->execute()) {
        header("Location: students.php");
        exit;
    } else {
        $msg = "<div class='alert alert-danger'>Update failed!</div>";
    }
}
$classes = $conn->query("SELECT * FROM classes ORDER BY class_name ASC, section ASC");
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="mb-0 text-dark fw-bold"><i class="fas fa-edit me-2"></i>Edit Student</h3>
    </div>
    <div class="col-md-6 text-end">
        <a href="students.php" class="btn btn-secondary border-0 text-white"><i class="fas fa-arrow-left"></i> Back to Students</a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <?= isset($msg) ? $msg : '' ?>
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($student['name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Class</label>
                    <select name="class_id" class="form-select form-select-lg bg-light" required>
                        <?php while ($c = $classes->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= $c['id'] == $student['class_id'] ? 'selected' : '' ?>>
                                Class <?= $c['class_name'] ?> (<?= $c['section'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($student['username']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Password (Leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control form-control-lg bg-light">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Date of Birth</label>
                    <input type="date" name="dob" class="form-control form-control-lg bg-light" value="<?= $student['dob'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Gender</label>
                    <select name="gender" class="form-select form-select-lg bg-light" required>
                        <option <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                        <option <?= $student['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Parent Name</label>
                    <input type="text" name="parent_name" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($student['parent_name']) ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="fw-bold mb-2">Contact Number</label>
                    <input type="text" name="contact" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($student['contact']) ?>" required>
                </div>
                <div class="col-12 text-end mt-3">
                    <button type="submit" name="update_student" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i> Update Details
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
