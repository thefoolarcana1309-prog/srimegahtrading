<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/config.php";
// DB connection

// Get all users (employees)
$sql = "
    SELECT 
        user_id,
        user_name,
        user_phonenum,
        user_role,
        user_status
    FROM users
    ORDER BY user_id DESC
";

$result = $conn->query($sql);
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
  </style>
</head>
<body>
  <!-- Sidebar -->
  <?php include "../admin/nav/sidebar.php"; ?>
<div class="container mt-4">
  <h2 class="mb-4">📑 Employees List</h2>

  <!-- Add Employee Button -->
  <a href="add_employee.php" class="btn btn-success mb-3">Add Employee</a>  <!-- Assuming add_employee.php exists -->

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Name</th>
        <th>Phone Number</th>
        <th>Role</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['user_name']); ?></td>
            <td><?= htmlspecialchars($row['user_phonenum']); ?></td>
            <td><?= ucfirst(htmlspecialchars($row['user_role'])); ?></td>
            <td>
              <?php
              $status = $row['user_status'];
              $badge = "secondary";
              if ($status === "active") $badge = "success";
              if ($status === "inactive") $badge = "warning";
              if ($status === "banned") $badge = "danger";
              ?>
              <span class="badge bg-<?= $badge; ?>"><?= ucfirst($status); ?></span>
            </td>
            <td>
              <!-- Assuming edit_employee.php and delete_employee.php exist, with user_id parameter -->
              <a href="edit_employee.php?id=<?= $row['user_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <a href="delete_employee.php?id=<?= $row['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center">No employees found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>