<?php
require 'header.php';

// Handle Add Teacher
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_teacher'])) {
    $name = sanitizeInput($_POST['name']);
    $username = sanitizeInput($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $qualification = sanitizeInput($_POST['qualification']);
    $contact = sanitizeInput($_POST['contact']);
    $address = sanitizeInput($_POST['address']);

    $stmt = $conn->prepare("INSERT INTO teachers (username, password, name, qualification, contact, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $password, $name, $qualification, $contact, $address);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success shadow-sm rounded-3 border-0'><i class='fas fa-check-circle me-2'></i> Teacher added successfully!</div>";
    } else {
        $msg = "<div class='alert alert-danger shadow-sm rounded-3 border-0'><i class='fas fa-exclamation-triangle me-2'></i> Error adding teacher. Username might exist!</div>";
    }
}

// Handle Delete Teacher
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM teachers WHERE id = $id");
    header("Location: teachers.php");
    exit;
}

// Fetch all teachers
$teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
?>

<?= isset($msg) ? $msg : '' ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">Manage Teachers</h2>
        <p class="text-muted mb-0">View, add, edit, and remove teaching staff</p>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
            <i class="fas fa-plus-circle me-2"></i> Add New Teacher
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 border-0">Teacher Info</th>
                        <th class="border-0">Username</th>
                        <th class="border-0">Qualification</th>
                        <th class="border-0">Contact</th>
                        <th class="text-center border-0">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php while ($row = $teachers->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-3 border-bottom-0">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random&color=fff&rounded=true" class="me-3 shadow-sm" width="40" height="40" alt="Avatar">
                                <div>
                                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($row['name']) ?></h6>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($substr = substr($row['address'], 0, 20)) . (strlen($row['address']) > 20 ? '...' : '') ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="border-bottom-0 text-muted"><?= htmlspecialchars($row['username']) ?></td>
                        <td class="border-bottom-0"><span class="badge bg-info text-dark rounded-pill px-3 py-2"><?= htmlspecialchars($row['qualification']) ?></span></td>
                        <td class="border-bottom-0 text-muted"><i class="fas fa-phone-alt me-2 text-primary opacity-50"></i><?= htmlspecialchars($row['contact']) ?></td>
                        <td class="text-center border-bottom-0">
                            <a href="edit_teacher.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-circle me-1" style="width: 32px; height: 32px; padding: 4px;" data-bs-toggle="tooltip" title="Edit Teacher"><i class="fas fa-pen"></i></a>
                            <a href="teachers.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 4px;" onclick="return confirm('Are you sure you want to remove this teacher?')" data-bs-toggle="tooltip" title="Delete Teacher"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Teacher Modal -->
<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Add New Teacher</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4 bg-light">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 text-dark small">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg border-0 shadow-sm" placeholder="e.g. Ramesh Kumar" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 text-dark small">Qualification</label>
                            <input type="text" name="qualification" class="form-control form-control-lg border-0 shadow-sm" placeholder="e.g. M.Sc. B.Ed" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 text-dark small">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg border-0 shadow-sm" placeholder="Login username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 text-dark small">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg border-0 shadow-sm" placeholder="Strong password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold mb-2 text-dark small">Contact Number</label>
                            <input type="text" name="contact" class="form-control form-control-lg border-0 shadow-sm" placeholder="10-digit number" required>
                        </div>
                        <div class="col-12">
                            <label class="fw-bold mb-2 text-dark small">Address</label>
                            <textarea name="address" class="form-control form-control-lg border-0 shadow-sm" rows="3" placeholder="Full residential address" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 py-3">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_teacher" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i>Save Teacher</button>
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
