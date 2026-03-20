<?php
session_start();
include "db.php";

// 1. Protection
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// 2. Query medicines expiring within 30 days OR already expired
$query = "SELECT *, DATEDIFF(expiry_date, CURDATE()) as days_left 
          FROM medicines 
          WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) 
          ORDER BY expiry_date ASC";
$result = mysqli_query($conn, $query);
$count = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expiry Alerts | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .table-danger-custom { background-color: #f8d7da !important; }
        .table-warning-custom { background-color: #fff3cd !important; }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Expiry Watchlist</h4>
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
            </div>
        </div>

        <?php if($count > 0): ?>
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4">
                <i class="bi bi-exclamation-triangle-fill me-3 fs-4 text-danger"></i>
                <div>There are <strong><?php echo $count; ?> item(s)</strong> requiring immediate attention (Expired or expiring within 30 days).</div>
            </div>
        <?php else: ?>
            <div class="alert alert-success border-0 shadow-sm d-flex align-items-center mb-4">
                <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                <div>All stock is fresh. No items expiring within the next 30 days.</div>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Medicine Name</th>
                                <th>Batch No</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Stock Left</th>
                                <!-- <th class="text-end pe-4">Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            while($row = mysqli_fetch_assoc($result)): 
                                $days = $row['days_left'];
                                
                                // Determine row color and label based on days remaining
                                if($days < 0) {
                                    $row_class = "table-danger";
                                    $status_badge = '<span class="badge bg-danger">Expired</span>';
                                    $action_btn = '<button class="btn btn-sm btn-danger">Dispose</button>';
                                } elseif($days <= 7) {
                                    $row_class = "table-danger-custom";
                                    $status_badge = '<span class="badge bg-danger">'.$days.' Days Left</span>';
                                    $action_btn = '<button class="btn btn-sm btn-warning">Mark Discount</button>';
                                } else {
                                    $row_class = "table-warning-custom";
                                    $status_badge = '<span class="badge bg-warning text-dark">'.$days.' Days Left</span>';
                                    $action_btn = '<button class="btn btn-sm btn-dark">Clearance Sale</button>';
                                }
                            ?>
                            <tr class="<?php echo $row_class; ?>">
                                <td class="ps-4">
                                    <strong><?php echo htmlspecialchars($row['product_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['company']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['batch']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></td>
                                <td><?php echo $status_badge; ?></td>
                                <td><?php echo $row['stock']; ?> Units</td>
                                <!-- <td class="text-end pe-4">
                                    <?php echo $action_btn; ?>
                                    <a href="edit-medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                </td> -->
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>