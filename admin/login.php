<?php
// Start session
session_start();

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Include database connection
require_once '../includes/config.php';

$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate inputs
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Sanitize inputs
    $username = filter_var($username, FILTER_SANITIZE_STRING);
    
    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif (isDatabaseAvailable()) {
        // Prepare and execute the select statement
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? OR email = ?");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Verify password
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Log login event
                    error_log("User login successful: " . $user['username']);
                    
                    header("Location: dashboard.php");
                    exit();
                } else {
                    error_log("Failed login attempt for username: " . $username);
                    $error = "Invalid username or password";
                }
            } else {
                error_log("Failed login attempt for non-existent user: " . $username);
                $error = "Invalid username or password";
            }
            $stmt->close();
        } else {
            error_log("Failed to prepare login query for user: " . $username);
            $error = "System error. Please try again.";
        }
    } else {
        error_log("Database connection failed during login attempt");
        $error = "System error. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tag -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Admin Login">
    <meta name="keywords" content="real estate, admin, login">
    <meta name="author" content="Real Estate">
    <title>Login - Admin Dashboard</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/favicon2.ico">

    <!-- Google Font -->	
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

    <!--  CSS Style -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
    <link rel="stylesheet" href="../assets/webfonts/unicode/style.css">
    <link rel="stylesheet" href="../assets/css/layerslider.css">
    <link rel="stylesheet" href="../assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/control.css">
</head>
<body class="bg-light">

    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="full-row min-vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-primary text-white text-center">
                            <h4 class="mb-0">Admin Login</h4>
                        </div>
                        <div class="card-body p-5">
                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username or Email</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Login</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript Files -->
    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/bootstrap-select.min.js"></script>
    <script src="../assets/js/piechart/chart.min.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/wow.min.js"></script>
    <script src="../assets/js/mixitup.min.js"></script>
    <script src="../assets/js/range/tmpl.js"></script>
    <script src="../assets/js/range/jquery.dependClass.js"></script>
    <script src="../assets/js/range/draggable.js"></script>
    <script src="../assets/js/range/jquery.slider.js"></script>
    <script src="../assets/js/paraxify.js"></script>
    <script src="../assets/js/custom.js"></script>
</body>
</html>