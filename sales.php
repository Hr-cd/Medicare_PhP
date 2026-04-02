<?php
session_start();
include "db.php";

// 1. Protection
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$message = "";
$messageClass = "";

// 2. Process Sale
if(isset($_POST['sell'])){

    $medicine_id = $_POST['medicine_id'];
    $quantity = (int)$_POST['quantity'];
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);

    // Fetch medicine
    $stmt = $conn->prepare("SELECT product_name, price, stock FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $medicine_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($row = $result->fetch_assoc()){

        $name = $row['product_name'];
        $price = $row['price'];
        $stock = $row['stock'];

        $total = $price * $quantity;

        if($stock >= $quantity){

            // Insert sale
            $sale_stmt = $conn->prepare("INSERT INTO sales (customer_name, medicine_id, medicine_name, quantity, price, total, sale_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $sale_stmt->bind_param("sisidd", $customer_name, $medicine_id, $name, $quantity, $price, $total);
            $sale_stmt->execute();

            // Update stock
            $new_stock = $stock - $quantity;

            $update_stmt = $conn->prepare("UPDATE medicines SET stock=? WHERE id=?");
            $update_stmt->bind_param("ii", $new_stock, $medicine_id);
            $update_stmt->execute();

            $message = "Sale for $name completed!";
            $messageClass = "alert-success";

        } else {

            $message = "Insufficient stock for $name";
            $messageClass = "alert-danger";

        }
    }
}

// 3. Fetch all medicines for the dropdown
$med_list = mysqli_query($conn, "SELECT id, product_name, price, stock FROM medicines WHERE stock > 0 AND expiry_date >= CURDATE()");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Point of Sale | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        
        <?php if($message): ?>
            <div class="alert <?php echo $messageClass; ?> alert-dismissible fade show shadow-sm" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">New Transaction</h5>
                        
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div class="col-md-12 mb-2">
                                        <label class="form-label small fw-bold">Customer Name</label>
                                        <input type="text" name="customer_name" class="form-control" placeholder="Enter customer name" required>
                                    </div>
                                    <label class="form-label small fw-bold">Select Medicine</label>
                                    <select name="medicine_id" class="form-select py-2" required>
                                        <option value="">Choose a medicine...</option>
                                        <?php while($med = mysqli_fetch_assoc($med_list)): ?>
                                            <option value="<?php echo $med['id']; ?>">
                                                <?php echo htmlspecialchars($med['product_name']); ?> 
                                                ($<?php echo number_format($med['price'], 2); ?>) 
                                                - Stock: <?php echo $med['stock']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Quantity</label>
                                    <input type="number" name="quantity" class="form-control py-2" value="1" min="1" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" name="sell" class="btn btn-primary w-100 py-2">
                                        <i class="bi bi-cart-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-muted">Recent Items Sold</h6>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Customer</th>
                                        <th>Medicine</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $recent = mysqli_query($conn, "SELECT * FROM sales ORDER BY sale_date DESC LIMIT 5");
                                    while($s = mysqli_fetch_assoc($recent)):
                                    ?>
                                    <tr>
                                        <td><i class="bi bi-person me-1"></i> <?php echo htmlspecialchars($s['customer_name']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($s['medicine_name']); ?></strong></td>
                                        <td>₹<?php echo number_format($s['price'], 2); ?></td>  
                                        <td><?php echo $s['quantity']; ?></td>
                                        <td class="fw-bold">₹<?php echo number_format($s['total'], 2); ?></td>
                                        <td class="small text-muted"><?php echo date('H:i A', strtotime($s['sale_date'])); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm bg-primary text-white h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="mb-4">Daily Revenue</h5>
                       <?php
                            $today = mysqli_query($conn, "SELECT SUM(total) as total FROM sales WHERE DATE(sale_date) = CURDATE()");
                            $today_sum = mysqli_fetch_assoc($today)['total'] ?? 0;
                        ?>
                        <div class="mb-auto">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="opacity-75">Today's Transactions</span>
                                <span>
                                    <?php 
                                    $count = mysqli_query($conn, "SELECT COUNT(*) as count FROM sales WHERE DATE(sale_date) = CURDATE()");
                                    echo mysqli_fetch_assoc($count)['count'];
                                    ?>
                                </span>
                            </div>
                            <hr class="opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <h4 class="mb-0 fw-bold">Total Sales</h4>
                                <h2 class="mb-0 fw-bold">₹<?php echo number_format($today_sum, 2); ?></h2>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-top border-white border-opacity-25">
                            <a href="dashboard.php" class="btn btn-light w-100 fw-bold py-2 mb-2">Back to Dashboard</a>
                            <button class="btn btn-outline-light w-100" onclick="window.print()">Print Report</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>