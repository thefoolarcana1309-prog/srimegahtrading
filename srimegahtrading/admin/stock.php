<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/config.php";
// DB connection

// Get all stocks with product details
$sql = "
    SELECT 
        s.stock_id,
        s.imei_num,
        s.status,
        p.product_name,
        p.prod_variant,
        p.prod_color,
        p.prod_model,
        c.category_name,
        b.brand_name
    FROM stock s
    LEFT JOIN product p ON s.product_id = p.product_id
    LEFT JOIN category c ON p.category_id = c.category_id
    LEFT JOIN brand b ON p.brand_id = b.brand_id
    ORDER BY s.stock_id DESC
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
  <h2 class="mb-4">📑 Stock List</h2>

  <!-- Add Stock Button -->
  <a href="add_stock.php" class="btn btn-success mb-3">Add Stock</a>  <!-- Assuming add_stock.php exists -->

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Product Name</th>
        <th>Category</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Color</th>
        <th>Variant</th>
        <th>IMEI Num</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['product_name']); ?></td>
            <td><?= htmlspecialchars($row['category_name'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['brand_name'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['prod_model'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['prod_color'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['prod_variant'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['imei_num']); ?></td>
            <td>
              <?php
              $status = $row['status'];
              $badge = "secondary";
              if ($status === "available") $badge = "success";
              if ($status === "sold") $badge = "danger";
              if ($status === "defective") $badge = "warning";
              ?>
              <span class="badge bg-<?= $badge; ?>"><?= ucfirst($status); ?></span>
            </td>
            <td>
              <!-- Assuming edit_stock.php and delete_stock.php exist, with stock_id parameter -->
              <a href="edit_stock.php?id=<?= $row['stock_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <a href="delete_stock.php?id=<?= $row['stock_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="9" class="text-center">No stock found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>