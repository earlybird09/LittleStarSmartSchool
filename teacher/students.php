<?php
require 'header.php';

if (!$has_class) {
    echo "<div class='alert alert-warning shadow-sm rounded-3 border-0'><i class='fas fa-exclamation-triangle me-2'></i> You have not been assigned any class yet. Please contact the administrator.</div>";
    require 'footer.php';
    exit;
}

$class_ids_arr = [];
$assigned_classes->data_seek(0);
while ($c = $assigned_classes->fetch_assoc()) {
    $class_ids_arr[] = $c['id'];
}
$class_ids_str = implode(',', $class_ids_arr);

$filter_class = isset($_GET['class_id']) ? intval($_GET['class_id']) : '';

$query = "SELECT s.*, c.class_name, c.section FROM students s LEFT JOIN classes c ON s.class_id = c.id WHERE c.id IN ($class_ids_str)";
if ($filter_class) {
    $query .= " AND c.id = $filter_class";
}
$query .= " ORDER BY c.class_name ASC, s.name ASC";

$students = $conn->query($query);
?>

<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h2 class="text-dark fw-bold mb-0">My Students</h2>
        <p class="text-muted">View all students enrolled in your assigned classes</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white rounded-4">
    <div class="card-body p-4">
        <form action="" method="GET" class="row g-3">
            <div class="col-md-6">
                <label class="fw-bold mb-2">Filter by Class</label>
                <select name="class_id" class="form-select form-select-lg bg-light" onchange="this.form.submit()">
                    <option value="">-- All My Classes --</option>
                    <?php 
                    $assigned_classes->data_seek(0);
                    while ($c = $assigned_classes->fetch_assoc()): 
                    ?>
                        <option value="<?= $c['id'] ?>" <?= $filter_class == $c['id'] ? 'selected' : '' ?>>
                            Class <?= $c['class_name'] ?> (<?= htmlspecialchars($c['section']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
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
                        <th>Student Name</th>
                        <th>Class Level</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Parent Name</th>
                        <th>Contact</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold text-dark">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['name']) ?>&background=random&color=fff&rounded=true" class="me-3 shadow-sm" width="40" height="40" alt="Avatar">
                                <?= htmlspecialchars($row['name']) ?>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary rounded-pill px-3 py-2">Class <?= $row['class_name'] ?> (<?= htmlspecialchars($row['section']) ?>)</span></td>
                        <td><i class="fas fa-birthday-cake me-2 text-info opacity-75"></i><?= date('d M Y', strtotime($row['dob'])) ?></td>
                        <td>
                            <?php if ($row['gender'] == 'Male'): ?>
                                <i class="fas fa-male text-primary fs-5"></i>
                            <?php elseif ($row['gender'] == 'Female'): ?>
                                <i class="fas fa-female text-danger fs-5"></i>
                            <?php else: ?>
                                <i class="fas fa-genderless fs-5"></i>
                            <?php endif; ?>
                            <span class="ms-1"><?= $row['gender'] ?></span>
                        </td>
                        <td><i class="fas fa-user-friends me-2 text-muted"></i><?= htmlspecialchars($row['parent_name']) ?></td>
                        <td><i class="fas fa-phone-alt me-2 text-muted"></i><?= htmlspecialchars($row['contact']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
