<?php
// Include database connection
require_once '../includes/config.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle property deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Property deleted successfully!";
    } else {
        $error = "Error deleting property.";
    }
    $stmt->close();
}

// Fetch all properties
$properties = [];
$sql = "SELECT * FROM properties ORDER BY created_at DESC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $properties[] = $row;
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
    <meta name="description" content="Real Estate Admin Properties">
    <meta name="keywords" content="real estate, admin, properties">
    <meta name="author" content="Real Estate">
    <title>Properties - Admin Dashboard</title>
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

                <!--============== Properties Start ==============-->
                <div class="full-row p-3">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3 color-dark">Manage Properties</h5>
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
                                <div class="dashboard-panel border bg-white rounded overflow-hidden w-100">
                                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                        <h6 class="mb-0">All Properties</h6>
                                        <a href="add-property.php" class="btn btn-primary">Add New Property</a>
                                    </div>
                                    <div class="overflow-x-scroll font-fifteen">
                                        <table class="w-100 items-list bg-transparent">
                                            <thead>
                                                <tr>
                                                    <th>Title</th>
                                                    <th>Price</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($properties as $property): ?>
                                                <tr>
                                                    <td>
                                                        <div class="property-info">
                                                            <h5 class="property-title"><?php echo htmlspecialchars($property['title']); ?></h5>
                                                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['address'] ?? ''); ?></span>
                                                        </div>
                                                    </td>
                                                    <td><span class="price">$<?php echo number_format($property['price']); ?></span></td>
                                                    <td><?php echo ucfirst($property['property_type']); ?></td>
                                                    <td>
                                                        <?php if ($property['status'] == 'for_sale'): ?>
                                                            <span class="badge bg-success">For Sale</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-primary">For Rent</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo date('M j, Y', strtotime($property['created_at'])); ?></td>
                                                    <td>
                                                        <div class="list-action">
                                                            <a href="edit-property.php?id=<?php echo $property['id']; ?>"><i class="fas fa-edit"></i></a>
                                                            <a href="?delete=<?php echo $property['id']; ?>" onclick="return confirm('Are you sure you want to delete this property?')"><i class="fas fa-trash"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--============== End Properties Start ==============-->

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