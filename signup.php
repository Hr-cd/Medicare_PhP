<?php
include "db.php";

$message = "";
$messageClass = "";

if (isset($_POST['signup'])) {
    // Sanitize and collect input
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Use Prepared Statements for security
    $stmt = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $message = "Account created successfully!";
        $messageClass = "alert-success";
    } else {
        $message = "Error creating account: " . $conn->error;
        $messageClass = "alert-danger";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Medicare Pharmacy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-image: url('./background.jpeg'); min-height: 100vh; display: flex; align-items: center; }
        .signup-container { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .signup-side-text { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; display: flex; flex-direction: column; justify-content: center; padding: 3rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="row signup-container">
                    <div class="col-lg-5 signup-side-text d-none d-lg-flex">
                        <div class="mb-4"><i class="bi bi-capsule-pill fs-1"></i></div>
                        <h2 class="fw-bold mb-3">Join Medicare Pharmacy</h2>
                        <p class="lead opacity-75">Professional Pharmacy Management Solution.</p>
                    </div>

                    <div class="col-lg-7 p-4 p-md-5">
                        <h3 class="fw-bold mb-4">Create Account</h3>

                        <?php if($message !== ""): ?>
                            <div class="alert <?php echo $messageClass; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-semibold">Username</label>
                                    <input type="text" name="username" class="form-control bg-light" placeholder="Username" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-semibold">Email Address</label>
                                    <input type="email" name="email" class="form-control bg-light" placeholder="Email" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Password</label>
                                    <input type="password" name="password" class="form-control bg-light" placeholder="••••••••" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Confirm Password</label>
                                    <input type="password" class="form-control bg-light" placeholder="••••••••" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" name="signup" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                                        Register System
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="text-muted small">Already have an account? <a href="login.php" class="fw-bold text-decoration-none">Log In</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>