<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/config.php";
// DB connection

// Get all products with category and brand
$sql = "
    SELECT 
        p.product_id,
        p.product_name,
        p.prod_variant,
        p.prod_color,
        p.prod_model,
        c.category_name,
        b.brand_name
    FROM product p
    LEFT JOIN category c ON p.category_id = c.category_id
    LEFT JOIN brand b ON p.brand_id = b.brand_id
    ORDER BY p.product_id DESC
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
  <h2 class="mb-4">📑 Products List</h2>

  <!-- Add Product Button -->
  <a href="add_product.php" class="btn btn-success mb-3">Add Product</a>  <!-- Assuming add_product.php exists -->

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Product Name</th>
        <th>Category</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Color</th>
        <th>Variant</th>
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
            <td>
              <!-- Assuming edit_product.php and delete_product.php exist, with product_id parameter -->
              <a href="edit_product.php?id=<?= $row['product_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <a href="delete_product.php?id=<?= $row['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">No products found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>