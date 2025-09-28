<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kalau user tak login, redirect ke login page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Assign variable dengan fallback (supaya elak warning)
$userName  = $_SESSION['user_name'] ?? 'Unknown User';
$userPhone = $_SESSION['user_phonenum'] ?? 'N/A';
?>
<div class="sidebar d-flex flex-column p-3 bg-dark text-white" style="width:250px; min-height:100vh;">
    <!-- Logo + Profile -->
    <div class="text-center mb-4 border-bottom pb-3">
        <!-- Company Logo -->
        <img src="../assets/img/smt_logo.png" alt="Company Logo" 
             class="mb-2" style="width:100%; height:60px; background:white; padding:5px;">
        
        <!-- User Info -->
        <h5 class="mt-2 mb-0"><?= htmlspecialchars($userName) ?></h5>
        <small class="text-light"><?= htmlspecialchars($userPhone) ?></small>
    </div>

    <!-- Navigation -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li>
            <a href="../admin/admin_dashboard.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="../admin/sale.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'sale.php' ? 'active' : '' ?>">
                <i class="bi bi-cash-stack"></i> Sales
            </a>
        </li>
        <li>
            <a href="../admin/stock.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : '' ?>">
                <i class="bi bi-box-seam"></i> Stock
            </a>
        </li>
        <li>
            <a href="../admin/product.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'product.php' ? 'active' : '' ?>">
                <i class="bi bi-phone"></i> Products
            </a>
        </li>
        <li>
            <a href="freegift.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'freegift.php' ? 'active' : '' ?>">
                <i class="bi bi-gift"></i> Free Gift
            </a>
        </li>
        <li>
            <a href="../admin/branch.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'branch.php' ? 'active' : '' ?>">
                <i class="bi bi-diagram-3"></i> Branch
            </a>
        </li>
        <li>
            <a href="../admin/employee.php" 
               class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) == 'employee.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Employee
            </a>
        </li>
    </ul>
    
    <!-- Logout -->
    <hr>
    <div>
        <a href="../auth/logout.php" class="btn btn-danger btn-sm w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>
