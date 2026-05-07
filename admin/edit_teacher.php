<?php
require 'header.php';

if (!isset($_GET['id'])) {
    header("Location: teachers.php");
    exit;
}
$id = intval($_GET['id']);
$teacher = $conn->query("SELECT * FROM teachers WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_teacher'])) {
    $name = sanitizeInput($_POST['name']);
    $username = sanitizeInput($_POST['username']);
    $qualification = sanitizeInput($_POST['qualification']);
    $contact = sanitizeInput($_POST['contact']);
    $address = sanitizeInput($_POST['address']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE teachers SET name=?, username=?, password=?, qualification=?, contact=?, address=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $username, $password, $qualification, $contact, $address, $id);
    } else {
        $stmt = $conn->prepare("UPDATE teachers SET name=?, username=?, qualification=?, contact=?, address=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $username, $qualification, $contact, $address, $id);
    }
    
    if ($stmt->execute()) {
        header("Location: teachers.php");
        exit;
    } else {
        $msg = "<div class='alert alert-danger'>Update failed!</div>";
    }
}
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h3 class="mb-0 text-dark fw-bold"><i class="fas fa-edit me-2"></i>Edit Teacher</h3>
    </div>
    <div class="col-md-6 text-end">
        <a href="teachers.php" class="btn btn-secondary border-0 text-white"><i class="fas fa-arrow-left"></i> Back to Teachers</a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4">
        <?= isset($msg) ? $msg : '' ?>
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($teacher['name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Qualification</label>
                    <input type="text" name="qualification" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($teacher['qualification']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($teacher['username']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Password (Leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control form-control-lg bg-light">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold mb-2">Contact Number</label>
                    <input type="text" name="contact" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($teacher['contact']) ?>" required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="fw-bold mb-2">Address</label>
                    <textarea name="address" class="form-control form-control-lg bg-light" rows="3" required><?= htmlspecialchars($teacher['address']) ?></textarea>
                </div>
                <div class="col-12 text-end mt-3">
                    <button type="submit" name="update_teacher" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i> Update Details
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>
