<?php
// Include database connection
require_once '../includes/config.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $property_type = $_POST['property_type'];
    $status = $_POST['status'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $area_sqft = $_POST['area_sqft'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip_code = $_POST['zip_code'];
    
    // Prepare and execute the insert statement
    $stmt = $conn->prepare("INSERT INTO properties (title, description, price, property_type, status, bedrooms, bathrooms, area_sqft, address, city, state, zip_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsdiiisssss", $title, $description, $price, $property_type, $status, $bedrooms, $bathrooms, $area_sqft, $address, $city, $state, $zip_code);
    
    if ($stmt->execute()) {
        $message = "Property added successfully!";
        // Clear form data
        $title = $description = $price = $property_type = $status = $bedrooms = $bathrooms = $area_sqft = $address = $city = $state = $zip_code = "";
    } else {
        $error = "Error adding property: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tag -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Add Property - Admin Dashboard">
    <meta name="keywords" content="real estate, admin, add property">
    <meta name="author" content="Real Estate">
    <title>Add Property - Admin Dashboard</title>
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
<body class="dashboard-main">

    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div id="page_wrapper" class="bg-light-gray">
        <div class="sidebar-page-wrapper">
            <div class="left-sidebar-block bg-dark p-0">
                <div class="dashboard-logo">
                   <h4 class="logo">Admin Panel</h4>
                </div>
                <nav class="dashboard-nav nav-light pb-3" id="navbarSupportedContent">
                    <ul class="navbar-nav left-collaps-nav">
                        <li class="dashboard-nav-title h5">Overview</li>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa-solid fa-layer-group"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link active" href="properties.php"><i class="fa-solid fa-house"></i> Properties</a></li>
                        <li class="nav-item"><a class="nav-link" href="agents.php"><i class="fa-solid fa-user"></i> Agents</a></li>
                        <li class="nav-item"><a class="nav-link" href="users.php"><i class="fa-solid fa-users"></i> Users</a></li>
                        <li class="dashboard-nav-title h5">Settings</li>
                        <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fa-solid fa-cog"></i> Settings</a></li>
                        <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fa-solid fa-sign-out"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
            <div class="right-sidebar-block">
                <!--============== Header Section Start ==============-->
                <header class="dashboard-header border-bottom bg-white">
                    <div class="main-nav">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-12">
                                    <nav class="navbar navbar-expand-lg nav-secondary nav-primary-hover py-0">
                                        <div class="navbar-collapse justify-content-between">
                                            <ul class="navbar-nav status-bar">
                                                <li class="nav-item">
                                                    <a class="nav-link" href="#"><i class="fa-solid fa-bell color-primary"></i><sup>10</sup></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="#"><i class="fa-solid fa-comment color-primary"></i><sup>2</sup></a>
                                                </li>
                                            </ul>
                                            <ul class="navbar-nav user-option">
                                                <li class="nav-item">
                                                    <a class="nav-link" href="#">Welcome, Admin</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="#"><img src="../assets/images/user1.jpg" alt=""> Admin</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                <!--============== Header Section End ==============-->

                <!--============== Add Property Start ==============-->
                <div class="full-row p-3">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3 color-dark">Add New Property</h5>
                            </div>
                        </div>
                        
                        <?php if (isset($message)): ?>
                            <div class="alert alert-success">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-12">
                                <div class="dashboard-panel border bg-white rounded p-4">
                                    <form method="POST" action="">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="title" class="form-label">Title *</label>
                                                <input type="text" class="form-control" id="title" name="title" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="property_type" class="form-label">Property Type *</label>
                                                <select class="form-select" id="property_type" name="property_type" required>
                                                    <option value="house">House</option>
                                                    <option value="apartment">Apartment</option>
                                                    <option value="condo">Condo</option>
                                                    <option value="villa">Villa</option>
                                                    <option value="commercial">Commercial</option>
                                                    <option value="land">Land</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="status" class="form-label">Status *</label>
                                                <select class="form-select" id="status" name="status" required>
                                                    <option value="for_sale">For Sale</option>
                                                    <option value="for_rent">For Rent</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="price" class="form-label">Price *</label>
                                                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="bedrooms" class="form-label">Bedrooms</label>
                                                <input type="number" class="form-control" id="bedrooms" name="bedrooms">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                                <input type="number" class="form-control" id="bathrooms" name="bathrooms">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="area_sqft" class="form-label">Area (Sq Ft)</label>
                                                <input type="number" class="form-control" id="area_sqft" name="area_sqft">
                                            </div>
                                            <div class="col-12">
                                                <label for="description" class="form-label">Description *</label>
                                                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="address" class="form-label">Address *</label>
                                                <input type="text" class="form-control" id="address" name="address" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="city" class="form-label">City *</label>
                                                <input type="text" class="form-control" id="city" name="city" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="state" class="form-label">State *</label>
                                                <input type="text" class="form-control" id="state" name="state" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="zip_code" class="form-label">Zip Code *</label>
                                                <input type="text" class="form-control" id="zip_code" name="zip_code" required>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">Add Property</button>
                                                <a href="properties.php" class="btn btn-secondary">Cancel</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--============== End Add Property Start ==============-->

                <!--============== Footer Start =============-->
                <div class="full-row py-3 mt-auto">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12 text-center"><span>© 2026 Real Estate Platform All right reserved</span></div>
                        </div>
                    </div>
                </div>
                <!--============== Footer End =============-->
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