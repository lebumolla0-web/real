<?php
// Include database connection
require_once '../includes/config.php';

// Check if user is logged in
session_start();
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get dashboard statistics with error handling
$total_properties = 0;
$for_sale_count = 0;
$for_rent_count = 0;
$featured_count = 0;
$recent_properties = [];

if (isDatabaseAvailable()) {
    // Total properties
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM properties");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $total_properties = $row['total'];
        }
        $stmt->close();
    }

    // For sale properties
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM properties WHERE status = 'for_sale'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $for_sale_count = $row['total'];
        }
        $stmt->close();
    }

    // For rent properties
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM properties WHERE status = 'for_rent'");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $for_rent_count = $row['total'];
        }
        $stmt->close();
    }

    // Featured properties
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM properties WHERE featured = 1");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $featured_count = $row['total'];
        }
        $stmt->close();
    }

    // Recent properties
    $stmt = $conn->prepare("SELECT * FROM properties ORDER BY created_at DESC LIMIT 5");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $recent_properties[] = $row;
            }
        }
        $stmt->close();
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
    <meta name="description" content="Real Estate Admin Dashboard">
    <meta name="keywords" content="real estate, admin, dashboard">
    <meta name="author" content="Real Estate">
    <title>Admin Dashboard - Real Estate Platform</title>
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
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-layer-group"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="properties.php"><i class="fa-solid fa-house"></i> Properties</a></li>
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
                                                    <a class="nav-link" href="#">Welcome, <?php echo isset($_SESSION['username']) ? safeOutput($_SESSION['username']) : 'Admin'; ?></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" href="#"><img src="../assets/images/user1.jpg" alt=""> <?php echo isset($_SESSION['username']) ? safeOutput($_SESSION['username']) : 'Admin'; ?></a>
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

                <!--============== Dashboard Start ==============-->
                <div class="full-row p-3">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3 color-dark">Dashboard</h5>
                            </div>
                        </div>
                        <div class="row row-cols-xl-4 row-cols-lg-2 row-cols-1 g-3 mb-4">
                            <div class="col">
                                <div class="counter-style-2" style="background-color: #55e3b0;">
                                    <div class="entry-wrapper">
                                        <div class="entry-thumbnail-wrapper">
                                            <div class="entry-thumbnail"><span class="unicode-house-1"></span></div>
                                        </div>
                                        <div class="entry-content-wrapper">
                                            <div class="entry-header">
                                                <span class="counter-num"><?php echo $total_properties; ?></span>
                                                <h5 class="counter-title">Total Properties</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="counter-style-2" style="background-color: #dc69f1;">
                                    <div class="entry-wrapper">
                                        <div class="entry-thumbnail-wrapper">
                                            <div class="entry-thumbnail"><span class="unicode-house-1"></span></div>
                                        </div>
                                        <div class="entry-content-wrapper">
                                            <div class="entry-header">
                                                <span class="counter-num"><?php echo $for_sale_count; ?></span>
                                                <h5 class="counter-title">For Sale</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="counter-style-2" style="background-color: #f1c643;">
                                    <div class="entry-wrapper">
                                        <div class="entry-thumbnail-wrapper">
                                            <div class="entry-thumbnail"><span class="unicode-house-1"></span></div>
                                        </div>
                                        <div class="entry-content-wrapper">
                                            <div class="entry-header">
                                                <span class="counter-num"><?php echo $for_rent_count; ?></span>
                                                <h5 class="counter-title">For Rent</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="counter-style-2" style="background-color: #ee6565;">
                                    <div class="entry-wrapper">
                                        <div class="entry-thumbnail-wrapper">
                                            <div class="entry-thumbnail"><span class="unicode-house-1"></span></div>
                                        </div>
                                        <div class="entry-content-wrapper">
                                            <div class="entry-header">
                                                <span class="counter-num"><?php echo $featured_count; ?></span>
                                                <h5 class="counter-title">Featured Properties</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row row-cols-xl-2 row-cols-1 g-3 mb-4">
                            <div class="col-lg-6">
                                <div class="bg-white p-4 clearfix mb-3">
                                    <h5 class="mb-4">Recent Properties</h5>
                                    <div class="table-responsive">
                                        <table class="table table-borderless">
                                            <thead>
                                                <tr>
                                                    <th>Title</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($recent_properties)): ?>
                                                    <?php foreach ($recent_properties as $prop): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($prop['title']); ?></td>
                                                        <td>
                                                            <?php if ($prop['status'] == 'for_sale'): ?>
                                                                <span class="badge bg-success">For Sale</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-primary">For Rent</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?php echo date('M j, Y', strtotime($prop['created_at'])); ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="3" class="text-center">No recent properties found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="bg-white p-4 mb-3">
                                    <h5 class="mb-4">System Status</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2 d-flex justify-content-between">
                                            <span>Database Connection:</span>
                                            <span class="text-<?php echo isDatabaseAvailable() ? 'success' : 'danger'; ?>">
                                                <?php echo isDatabaseAvailable() ? 'Connected' : 'Disconnected'; ?>
                                            </span>
                                        </li>
                                        <li class="mb-2 d-flex justify-content-between">
                                            <span>Properties Count:</span>
                                            <span><?php echo $total_properties; ?></span>
                                        </li>
                                        <li class="mb-2 d-flex justify-content-between">
                                            <span>Agents Count:</span>
                                            <span><?php echo '0'; ?></span>
                                        </li>
                                        <li class="mb-2 d-flex justify-content-between">
                                            <span>Users Count:</span>
                                            <span><?php echo '0'; ?></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--============== End Dashboard Start ==============-->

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