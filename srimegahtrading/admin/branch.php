<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/config.php";
// DB connection

// Get all branches
$branch_sql = "
    SELECT 
        b.branch_id,
        b.branch_name,
        b.branch_loc
    FROM branch b
    ORDER BY b.branch_id DESC
";

$branch_result = $conn->query($branch_sql);

// Get kiosks for each branch
$kiosk_sql = "
    SELECT 
        k.kiosk_id,
        k.kiosk_name,
        k.branch_id
    FROM kiosk k
    ORDER BY k.kiosk_id DESC
";

$kiosk_result = $conn->query($kiosk_sql);
$kiosks = [];
if ($kiosk_result && $kiosk_result->num_rows > 0) {
    while ($row = $kiosk_result->fetch_assoc()) {
        $kiosks[$row['branch_id']][] = $row; // Group kiosks by branch_id
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body {
      min-height: 100vh;
      display: flex;
    }
    .sidebar {
      width: 250px;
      background: #0d6efd;
      color: white;
      flex-shrink: 0;
    }
    .sidebar .nav-link {
      color: white;
    }
    .sidebar .nav-link.active {
      background: rgba(255,255,255,0.2);
      font-weight: bold;
    }
    .content {
      flex-grow: 1;
      padding: 20px;
      background: #f8f9fa;
    }
    .card-custom {
      border-radius: 15px;
      box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
    }
    .kiosk-table {
      margin-left: 20px;
      background: #fff;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <?php include "../admin/nav/sidebar.php"; ?>
<div class="container mt-4">
  <h2 class="mb-4">📑 Branches List</h2>

  <!-- Add Branch Button -->
  <a href="add_branch.php" class="btn btn-success mb-3">Add Branch</a>  <!-- Assuming add_branch.php exists -->

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Branch Name</th>
        <th>Location</th>
        <th>Kiosks</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($branch_result && $branch_result->num_rows > 0): ?>
        <?php while ($branch = $branch_result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($branch['branch_name']); ?></td>
            <td><?= htmlspecialchars($branch['branch_loc']); ?></td>
            <td>
              <!-- Button to toggle kiosk list -->
              <button class="btn btn-sm btn-info" type="button" data-bs-toggle="collapse" data-bs-target="#kioskList<?= $branch['branch_id']; ?>" aria-expanded="false" aria-controls="kioskList<?= $branch['branch_id']; ?>">
                <i class="bi bi-shop"></i> View Kiosks
              </button>
              <!-- Add Kiosk Button -->
              <a href="add_kiosk.php?branch_id=<?= $branch['branch_id']; ?>" class="btn btn-sm btn-success"><i class="bi bi-plus-circle"></i> Add Kiosk</a>
            </td>
            <td>
              <!-- Branch actions -->
              <a href="edit_branch.php?id=<?= $branch['branch_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <a href="delete_branch.php?id=<?= $branch['branch_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? This will also delete associated kiosks.');"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <!-- Kiosk list (collapsible) -->
          <tr class="collapse" id="kioskList<?= $branch['branch_id']; ?>">
            <td colspan="4">
              <table class="table table-bordered table-striped kiosk-table">
                <thead>
                  <tr>
                    <th>Kiosk Name</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (isset($kiosks[$branch['branch_id']])): ?>
                    <?php foreach ($kiosks[$branch['branch_id']] as $kiosk): ?>
                      <tr>
                        <td><?= htmlspecialchars($kiosk['kiosk_name']); ?></td>
                        <td>
                          <!-- Kiosk actions -->
                          <a href="edit_kiosk.php?id=<?= $kiosk['kiosk_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                          <a href="delete_kiosk.php?id=<?= $kiosk['kiosk_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="2" class="text-center">No kiosks found for this branch</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="4" class="text-center">No branches found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Bootstrap JS for collapse functionality -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>