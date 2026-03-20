<?php
session_start();
include "db.php";

// Redirect if not logged in
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$message = "";
$messageClass = "";

if(isset($_POST['add_medicine'])){
    // Collecting data from form
    $product_name = $_POST['product_name'];
    $company      = $_POST['company'];
    $price        = $_POST['price']; // Selling Price
    $stock        = $_POST['stock'];
    $expiry_date  = $_POST['expiry_date'];
    $batch        = $_POST['batch'];
    $supplier     = $_POST['supplier'];

    // Using Prepared Statements for security
    $stmt = $conn->prepare("INSERT INTO medicines (product_name, company, price, stock, expiry_date, batch, supplier) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdisss", $product_name, $company, $price, $stock, $expiry_date, $batch, $supplier);

    if($stmt->execute()){
        $message = "Medicine added successfully!";
        $messageClass = "alert-success";
    } else {
        $message = "Error adding medicine: " . $conn->error;
        $messageClass = "alert-danger";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medicine | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container-fluid p-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <?php if($message != ""): ?>
                    <div class="alert <?php echo $messageClass; ?> alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-info-circle me-2"></i> <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Add New Medicine</h5>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Medicine Name</label>
                                <input type="text" name="product_name" class="form-control" placeholder="e.g. Paracetamol" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Manufacturer / Company</label>
                                <input type="text" name="company" class="form-control" placeholder="e.g. Pfizer" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Batch Number</label>
                                <input type="text" name="batch" class="form-control" placeholder="BT-1002" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control" placeholder="0" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Selling Price (₹)</label>
                                <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Supplier Name</label>
                                <input type="text" name="supplier" class="form-control" placeholder="Global Meds Dist.">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Expiry Date</label>
                                <input type="date" name="expiry_date" class="form-control" required>
                            </div>

                            <div class="col-12 mt-4 pt-3 border-top text-end">
                                <button type="reset" class="btn btn-light px-4 me-2">Clear Form</button>
                                <button type="submit" name="add_medicine" class="btn btn-primary px-5 fw-bold">
                                    <i class="bi bi-check-lg me-1"></i> Save Medicine
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>