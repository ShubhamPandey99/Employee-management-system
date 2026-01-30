<?php
require_once __DIR__ . '/db.php';
$errors = [];
$id = (int)($_GET['id'] ?? 0);
$user = $id ? getUser($id) : null;
if (!$user) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $salary = (float)($_POST['salary'] ?? 0);
    $join_date = trim($_POST['join_date'] ?? '');
    $status = trim($_POST['status'] ?? 'Active');

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

    if (empty($errors)) {
        updateUser($id, ['name'=>$name,'email'=>$email,'age'=>$age,'phone'=>$phone,'address'=>$address,'department'=>$department,'salary'=>$salary,'join_date'=>$join_date,'status'=>$status]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Edit User — PHP CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient mb-5">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-users me-2"></i>User Manager</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="ms-auto">
        <a class="btn btn-light btn-sm" href="index.php"><i class="fas fa-arrow-left me-2"></i>Back</a>
      </div>
    </div>
  </div>
</nav>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8">
      <div class="card shadow-lg border-0">
        <div class="card-body p-4 p-md-5">
          <h2 class="card-title mb-1"><i class="fas fa-user-edit me-2 text-primary"></i>Edit User</h2>
          <p class="text-muted mb-4">Update user details below</p>
          
          <?php if ($errors): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>Errors</h5>
              <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                  <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
              </ul>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>
          
          <form method="post" novalidate>
            <!-- Personal Information Section -->
            <div class="mb-4">
              <h6 class="text-uppercase text-muted fw-bold mb-3"><i class="fas fa-id-card me-2"></i>Personal Information</h6>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                <input name="name" class="form-control form-control-lg" placeholder="Enter full name" value="<?= htmlspecialchars($_POST['name'] ?? $user['name']) ?>" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                <input name="email" type="email" class="form-control form-control-lg" placeholder="Enter email address" value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>" required>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Age</label>
                  <input name="age" type="number" class="form-control form-control-lg" placeholder="Enter age" value="<?= htmlspecialchars($_POST['age'] ?? $user['age']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Phone Number</label>
                  <input name="phone" class="form-control form-control-lg" placeholder="Enter phone number" value="<?= htmlspecialchars($_POST['phone'] ?? $user['phone']) ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Enter address"><?= htmlspecialchars($_POST['address'] ?? $user['address']) ?></textarea>
              </div>
            </div>

            <!-- Employment Information Section -->
            <div class="mb-4">
              <h6 class="text-uppercase text-muted fw-bold mb-3"><i class="fas fa-briefcase me-2"></i>Employment Information</h6>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Department</label>
                <select name="department" class="form-select form-select-lg">
                  <option value="">Select department</option>
                  <option value="Engineering" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'Engineering' ? 'selected' : '' ?>>Engineering</option>
                  <option value="Sales" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'Sales' ? 'selected' : '' ?>>Sales</option>
                  <option value="Marketing" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                  <option value="Management" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'Management' ? 'selected' : '' ?>>Management</option>
                  <option value="HR" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'HR' ? 'selected' : '' ?>>HR</option>
                  <option value="Finance" <?= ($_POST['department'] ?? $user['department'] ?? '') === 'Finance' ? 'selected' : '' ?>>Finance</option>
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Salary</label>
                  <div class="input-group input-group-lg">
                    <span class="input-group-text">$</span>
                    <input name="salary" type="number" step="0.01" class="form-control" placeholder="0.00" value="<?= htmlspecialchars($_POST['salary'] ?? $user['salary']) ?>">
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-semibold">Join Date</label>
                  <input name="join_date" type="date" class="form-control form-control-lg" value="<?= htmlspecialchars($_POST['join_date'] ?? $user['join_date']) ?>">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Employment Status</label>
                <select name="status" class="form-select form-select-lg">
                  <option value="Active" <?= ($_POST['status'] ?? $user['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                  <option value="Inactive" <?= ($_POST['status'] ?? $user['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                  <option value="On Leave" <?= ($_POST['status'] ?? $user['status'] ?? '') === 'On Leave' ? 'selected' : '' ?>>On Leave</option>
                </select>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2 pt-3">
              <a class="btn btn-outline-secondary btn-lg flex-grow-1" href="index.php"><i class="fas fa-times me-2"></i>Cancel</a>
              <button class="btn btn-primary btn-lg flex-grow-1" type="submit"><i class="fas fa-save me-2"></i>Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>