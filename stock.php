<?php
session_start();
include "db.php";

// 1. Session Protection
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// 2. Handle Delete Request
if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];
    $delete_stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
    $delete_stmt->bind_param("i", $delete_id);
    if($delete_stmt->execute()){
        header("Location: medicine-stock.php?msg=deleted");
    }
    $delete_stmt->close();
}

// 3. Fetch Stock Data
$query = "SELECT * FROM medicines ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicine Stock | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                Medicine removed from inventory successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 g-3">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">Inventory Stock</h4>
                        <p class="text-muted small mb-0">Total Products: <?php echo mysqli_num_rows($result); ?></p>
                    </div>
                    <div class="d-flex gap-2 mt-3 mt-md-0">
                        <a href="add_medicine.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add New</a>
                        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Batch ID</th>
                                <th>Medicine Name</th>
                                <th>Manufacturer</th>
                                <th>In Stock</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result) > 0):
                                while($row = mysqli_fetch_assoc($result)): 
                                    $stock = $row['stock'];
                                    $expiry = $row['expiry_date'];
                                    $today = date('Y-m-d');

                                    if($expiry < $today) {
                                        // Priority 1: If expired, show Expired regardless of stock
                                        $status = '<span class="badge bg-secondary">Expired</span>';
                                    } elseif($stock <= 0) {
                                        // Priority 2: Out of stock
                                        $status = '<span class="badge bg-danger">Out of Stock</span>';
                                    } elseif($stock < 10) {
                                        // Priority 3: Low stock (only shows if NOT expired)
                                        $status = '<span class="badge bg-warning text-dark">Low Stock</span>';
                                    } else {
                                        $status = '<span class="badge bg-success">In Stock</span>';
                                    }
                                ?>
                            <tr>
                                <td><small class="text-muted"><?php echo htmlspecialchars($row['batch']); ?></small></td>
                                <td><strong><?php echo htmlspecialchars($row['product_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['company']); ?></td>
                                <td><?php echo $stock; ?> Units</td>
                                <td>₹<?php echo number_format($row['price'], 2); ?></td>
                                <td><?php echo $status; ?></td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <!-- <a href="edit-medicine.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i>
                                        </a> -->
                                        <a href="stock.php?delete_id=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this product?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else: 
                            ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                                    No medicines found in inventory.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>