<?php
session_start();
include "db.php";

// 1. Protection
if(!isset($_SESSION['username'])){
    header("Location: login.php"); // Redirect them back if they aren't admin
    exit();
}

// 2. Initialize Variables for Filtering
$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';

// 3. Build Dynamic Query
$sql = "SELECT * FROM sales WHERE 1=1";

if (!empty($from_date) && !empty($to_date)) {
    $sql .= " AND DATE(sale_date) BETWEEN '$from_date' AND '$to_date'";
}

$sql .= " ORDER BY sale_date DESC";
$result = mysqli_query($conn, $sql);

// 4. Calculate Summary Statistics
$total_revenue = 0;
$total_volume = mysqli_num_rows($result);
$sales_data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $total_revenue += $row['total'];
    $sales_data[] = $row; // Store for the table loop
}

$avg_ticket = ($total_volume > 0) ? ($total_revenue / $total_volume) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
        </div>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Filter Sales Report</h5>
                <form method="GET" action="" class="row align-items-end g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Action</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-filter"></i> Generate Report
                        </button>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Export</label>
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-printer"></i> Print PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4 mb-4 text-center">
            <div class="col-md-4">
                <div class="bg-white p-4 rounded shadow-sm border-top border-primary border-4">
                    <p class="text-muted mb-1 small fw-bold text-uppercase">Total Sales Volume</p>
                    <h3 class="fw-bold text-primary mb-0"><?php echo number_format($total_volume); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white p-4 rounded shadow-sm border-top border-success border-4">
                    <p class="text-muted mb-1 small fw-bold text-uppercase">Total Revenue</p>
                    <h3 class="fw-bold text-success mb-0">₹<?php echo number_format($total_revenue, 2); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white p-4 rounded shadow-sm border-top border-warning border-4">
                    <p class="text-muted mb-1 small fw-bold text-uppercase">Avg. Transaction Value</p>
                    <h3 class="fw-bold text-dark mb-0">₹<?php echo number_format($avg_ticket, 2); ?></h3>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Transaction Breakdown</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>Customer</th>
                                <th>Invoice ID</th>
                                <th>Medicine</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sales_data)): ?>
                                <?php foreach ($sales_data as $sale): ?>
                                <tr>
                                    <td><?php echo date('M d, Y | h:i A', strtotime($sale['sale_date'])); ?></td>
                                    <td><span class="badge bg-light text-dark border">#INV-<?php echo $sale['id']; ?></span></td>
                                    <td><?php echo htmlspecialchars($sale['customer_name']); ?></td>
                                    <td class="fw-bold"><?php echo htmlspecialchars($sale['medicine_name']); ?></td>
                                    <td><?php echo $sale['quantity']; ?></td>
                                    <td>₹<?php echo number_format($sale['price'], 2); ?></td>
                                    <td class="text-end fw-bold">₹<?php echo number_format($sale['total'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No sales found for the selected period.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>