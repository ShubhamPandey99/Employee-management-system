<?php
require_once __DIR__ . '/db.php';
$users = getUsers();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Users — PHP CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient mb-5">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-users me-2"></i>Employee Management System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <div class="ms-auto">
        <a class="btn btn-light btn-sm" href="create.php"><i class="fas fa-plus me-2"></i>Add User</a>
      </div>
    </div>
  </div>
</nav>

<div class="container-fluid px-3 px-md-4">
  <?php if (count($users) === 0): ?>
    <div class="row">
      <div class="col-12">
        <div class="alert alert-info text-center p-5" role="alert">
          <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
          <h4>No users found</h4>
          <p class="mb-3">Start by creating your first user</p>
          <a class="btn btn-primary" href="create.php"><i class="fas fa-plus me-2"></i>Create User</a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <!-- Desktop View -->
    <div class="d-none d-lg-block">
      <div class="card shadow-lg border-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light border-bottom-2">
              <tr>
                <th class="ps-4"><i class="fas fa-hashtag text-muted"></i></th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Salary</th>
                <th>Join Date</th>
                <th>Status</th>
                <th class="text-end pe-4">Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
              <tr class="border-bottom">
                <td class="ps-4 fw-bold text-primary"><?= htmlspecialchars($u['id']) ?></td>
                <td>
                  <div class="fw-semibold"><?= htmlspecialchars($u['name']) ?></div>
                  <small class="text-muted"><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></small>
                </td>
                <td><a href="mailto:<?= htmlspecialchars($u['email']) ?>" class="text-decoration-none"><?= htmlspecialchars($u['email']) ?></a></td>
                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u['department'] ?? 'N/A') ?></span></td>
                <td>$<?= number_format($u['salary'] ?? 0, 2) ?></td>
                <td><?= htmlspecialchars($u['join_date'] ?? 'N/A') ?></td>
                <td>
                  <?php 
                  $status = $u['status'] ?? 'Active';
                  $badge_class = $status === 'Active' ? 'bg-success' : ($status === 'Inactive' ? 'bg-secondary' : 'bg-warning text-dark');
                  ?>
                  <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($status) ?></span>
                </td>
                <td class="text-end pe-4">
                  <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= $u['id'] ?>" title="Edit"><i class="fas fa-edit"></i></a>
                  <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $u['id'] ?>" data-name="<?= htmlspecialchars($u['name'], ENT_QUOTES) ?>" title="Delete"><i class="fas fa-trash"></i></button>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Mobile View -->
    <div class="d-lg-none">
      <div class="row g-3">
      <?php foreach ($users as $u): ?>
        <div class="col-12">
          <div class="card shadow-sm border-0 user-card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h5 class="card-title mb-1"><?= htmlspecialchars($u['name']) ?></h5>
                  <p class="text-muted small mb-0"><i class="fas fa-envelope me-1"></i><?= htmlspecialchars($u['email']) ?></p>
                </div>
                <span class="badge <?php $status = $u['status'] ?? 'Active'; echo $status === 'Active' ? 'bg-success' : ($status === 'Inactive' ? 'bg-secondary' : 'bg-warning text-dark'); ?>"><?= htmlspecialchars($status) ?></span>
              </div>
              <hr class="my-2">
              <div class="row small mb-3">
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-phone me-1"></i>Phone</p>
                  <p class="fw-semibold"><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></p>
                </div>
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-birthday-cake me-1"></i>Age</p>
                  <p class="fw-semibold"><?= htmlspecialchars($u['age'] ?? 'N/A') ?></p>
                </div>
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-building me-1"></i>Department</p>
                  <p class="fw-semibold"><?= htmlspecialchars($u['department'] ?? 'N/A') ?></p>
                </div>
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-dollar-sign me-1"></i>Salary</p>
                  <p class="fw-semibold">$<?= number_format($u['salary'] ?? 0, 2) ?></p>
                </div>
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-calendar me-1"></i>Join Date</p>
                  <p class="fw-semibold"><?= htmlspecialchars($u['join_date'] ?? 'N/A') ?></p>
                </div>
                <div class="col-6 mb-2">
                  <p class="text-muted mb-1"><i class="fas fa-map-marker-alt me-1"></i>Address</p>
                  <p class="fw-semibold small"><?= htmlspecialchars(substr($u['address'] ?? 'N/A', 0, 20)) ?>...</p>
                </div>
              </div>
              <hr class="my-2">
              <div class="d-flex gap-2">
                <a class="btn btn-primary btn-sm flex-grow-1" href="edit.php?id=<?= $u['id'] ?>"><i class="fas fa-edit me-1"></i>Edit</a>
                <button class="btn btn-danger btn-sm flex-grow-1" type="button" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $u['id'] ?>" data-name="<?= htmlspecialchars($u['name'], ENT_QUOTES) ?>"><i class="fas fa-trash me-1"></i>Delete</button>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="delete.php" id="deleteForm">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel"><i class="fas fa-trash me-2 text-danger"></i>Confirm Delete</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p id="deleteModalBody" class="mb-0">Are you sure you want to delete this user? This action cannot be undone.</p>
          <input type="hidden" name="id" id="deleteUserId" value="">
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-2"></i>Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>