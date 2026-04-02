<?php
session_start();
include "db.php";

// 1. Session Protection
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// 2. Data Fetching
// Total Medicines
$total_medicines_query = "SELECT COUNT(*) as total FROM medicines";
$total_medicines_result = mysqli_query($conn, $total_medicines_query);
$total_medicines = mysqli_fetch_assoc($total_medicines_result)['total'];

// Low Stock Alert
$low_stock_query = "SELECT COUNT(*) as total FROM medicines WHERE stock < 10 AND expiry_date >= CURDATE()";
$low_stock_result = mysqli_query($conn, $low_stock_query);
$low_stock = mysqli_fetch_assoc($low_stock_result)['total'];

// Expired Items
$expired_query = "SELECT COUNT(*) as total FROM medicines WHERE expiry_date < CURDATE()";
$expired_result = mysqli_query($conn, $expired_query);
$expired = mysqli_fetch_assoc($expired_result)['total'];

// Manufacturers/Companies
$company_query = "SELECT COUNT(DISTINCT company) as total FROM medicines";
$company_result = mysqli_query($conn, $company_query);
$companies = mysqli_fetch_assoc($company_result)['total'];

// Today's Sales (Example of a dynamic calculation)
$sales_query = "SELECT SUM(total) AS today_total 
                FROM sales 
                WHERE DATE(sale_date) = CURDATE()";

$sales_result = mysqli_query($conn, $sales_query);
$sales_row = mysqli_fetch_assoc($sales_result);

$today_sales = $sales_row['today_total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 250px; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #212529; color: white; transition: 0.3s; z-index: 1000; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; background: #f8f9fa; }
        .nav-link { color: rgba(255,255,255,0.7); border-radius: 8px; margin: 5px 15px; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } .sidebar.show { transform: translateX(0); } }
    </style>
</head>
<body>
    <nav class="sidebar d-flex flex-column" id="sidebar">
        <div class="p-4 mb-2"><h4 class="fw-bold"><i class="bi bi-capsule-pill me-2"></i>Medicare Pharmacy</h4></div>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="add_medicine.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Add Medicine</a></li>
            <li><a href="stock.php" class="nav-link"><i class="bi bi-box-seam me-2"></i> Medicine Stock</a></li>
            <li><a href="sales.php" class="nav-link"><i class="bi bi-cart-check me-2"></i> Sales</a></li>
            <li><a href="sales_report.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Reports</a></li>
            <li><a href="expiry_alert.php" class="nav-link text-danger"><i class="bi bi-exclamation-triangle me-2"></i> Expiry Alerts</a></li>
        </ul>
        <hr>
        <div class="p-3">
            <a href="logout.php" class="nav-link text-warning"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
        </div>
    </nav>

    <main class="main-content">
        <header class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3">
            <div class="container-fluid">
                <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <div class="ms-auto d-flex align-items-center">
                    <span class="me-3 d-none d-md-block">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                    <i class="bi bi-person-circle fs-4 text-primary"></i>
                </div>
            </div>
        </header>

        <div class="p-4">
            <h3 class="fw-bold mb-4">Dashboard Overview</h3>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3"><i class="bi bi-currency-rupee text-primary fs-3"></i></div>
                            <div>
                                <p class="text-muted mb-0 small uppercase fw-bold">Today's Sales</p>
                                <h4 class="fw-bold mb-0">₹<?php echo number_format($today_sales, 2); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3"><i class="bi bi-exclamation-octagon text-danger fs-3"></i></div>
                            <div>
                                <p class="text-muted mb-0 small uppercase fw-bold">Expired Items</p>
                                <h4 class="fw-bold mb-0 text-danger"><?php echo $expired; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3"><i class="bi bi-box-seam text-success fs-3"></i></div>
                            <div>
                                <p class="text-muted mb-0 small uppercase fw-bold">Total Medicines</p>
                                <h4 class="fw-bold mb-0"><?php echo $total_medicines; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3"><i class="bi bi-graph-down text-warning fs-3"></i></div>
                            <div>
                                <p class="text-muted mb-0 small uppercase fw-bold">Low Stock Alert</p>
                                <h4 class="fw-bold mb-0"><?php echo $low_stock; ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">Recent Transactions</h5>
                    <a href="sales_report.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice ID</th>
                                    <th>Customer</th>
                                    <th>Medicine</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Fetching actual recent sales from DB
                                $recent_sales_query = "SELECT * FROM sales ORDER BY id DESC LIMIT 5";
                                $recent_sales_result = mysqli_query($conn, $recent_sales_query);
                                
                                if(mysqli_num_rows($recent_sales_result) > 0):
                                    while($sale = mysqli_fetch_assoc($recent_sales_result)):
                                ?>
                                <tr>
                                    <td>#INV-<?php echo $sale['id']; ?></td>
                                    <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($sale['medicine_name']); ?></td>
                                    <td><?php echo $sale['quantity']; ?></td>
                                    <td>₹<?php echo number_format($sale['price'],2); ?></td>
                                    <td>₹<?php echo number_format($sale['total'],2); ?></td>
                                    <td><span class="badge bg-success-subtle text-success">Paid</span></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($sale['sale_date'])); ?></td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No recent sales found</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>