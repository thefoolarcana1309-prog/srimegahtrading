<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/config.php";
// DB connection

// Get filter date from GET parameter, default to today
$date_filter = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Get counts for statuses (overall or filtered? Assuming filtered by date for consistency)
$count_sql_pending = "SELECT COUNT(*) as count FROM sale WHERE sale_status = 'pending' AND DATE(created_at) = '$date_filter'";
$count_sql_rejected = "SELECT COUNT(*) as count FROM sale WHERE sale_status = 'rejected' AND DATE(created_at) = '$date_filter'";
$count_sql_resubmit = "SELECT COUNT(*) as count FROM sale WHERE sale_status = 'resubmit' AND DATE(created_at) = '$date_filter'";
$count_sql_approved = "SELECT COUNT(*) as count FROM sale WHERE sale_status = 'approved' AND DATE(created_at) = '$date_filter'";

$count_pending = $conn->query($count_sql_pending)->fetch_assoc()['count'];
$count_rejected = $conn->query($count_sql_rejected)->fetch_assoc()['count'];
$count_resubmit = $conn->query($count_sql_resubmit)->fetch_assoc()['count'];
$count_approved = $conn->query($count_sql_approved)->fetch_assoc()['count'];

// Get sales for the filtered date
$sql = "
    SELECT 
        s.sale_id,
        s.bill_num,
        s.sale_price,
        s.sale_status,
        s.imei_num,  -- Assuming imei_num exists in sale table
        s.created_at,
        u.user_name,
        u.user_role,
        f.freegift_name
    FROM sale s
    LEFT JOIN users u ON s.user_id = u.user_id
    LEFT JOIN freegift f ON s.freegift_id = f.freegift_id
    WHERE DATE(s.created_at) = '$date_filter'
    ORDER BY s.created_at DESC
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
  <h2 class="mb-4">📑 Sales List</h2>

  <!-- Status Cards -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card card-custom bg-warning text-white">
        <div class="card-body">
          <h5 class="card-title">Pending</h5>
          <p class="card-text display-4"><?php echo $count_pending; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-custom bg-danger text-white">
        <div class="card-body">
          <h5 class="card-title">Rejected</h5>
          <p class="card-text display-4"><?php echo $count_rejected; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-custom bg-primary text-white">
        <div class="card-body">
          <h5 class="card-title">Resubmit</h5>
          <p class="card-text display-4"><?php echo $count_resubmit; ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card card-custom bg-info text-white">
        <div class="card-body">
          <h5 class="card-title">Approved</h5>
          <p class="card-text display-4"><?php echo $count_approved; ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Date Filter Form -->
  <form method="GET" class="mb-4">
    <div class="input-group">
      <input type="date" name="date" class="form-control" value="<?php echo $date_filter; ?>">
      <button type="submit" class="btn btn-primary">Filter</button>
    </div>
  </form>

  <!-- Add Sale Button -->
  <a href="add_sale.php" class="btn btn-success mb-3">Add Sale</a>  <!-- Assuming add_sale.php exists -->

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Bill Num</th>
        <th>Promoter</th>
        <th>Sale Price (RM)</th>
        <th>IMEI Num</th>
        <th>Freegift</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['bill_num']); ?></td>
            <td><?= htmlspecialchars($row['user_name']); ?> (<?= $row['user_role']; ?>)</td>
            <td><?= number_format($row['sale_price'], 2); ?></td>
            <td><?= htmlspecialchars($row['imei_num'] ?? '-'); ?></td>
            <td><?= $row['freegift_name'] ?? '-'; ?></td>
            <td>
              <?php
              $status = $row['sale_status'];
              $badge = "secondary";
              if ($status === "pending") $badge = "warning";
              if ($status === "approved") $badge = "info";
              if ($status === "completed") $badge = "success";
              if ($status === "rejected") $badge = "danger";
              if ($status === "resubmit") $badge = "primary";
              ?>
              <span class="badge bg-<?= $badge; ?>"><?= ucfirst($status); ?></span>
            </td>
            <td>
              <!-- Assuming edit_sale.php and delete_sale.php exist, with sale_id parameter -->
              <a href="edit_sale.php?id=<?= $row['sale_id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
              <a href="delete_sale.php?id=<?= $row['sale_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center">No sales found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>