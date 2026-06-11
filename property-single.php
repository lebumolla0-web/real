<?php
// Include database connection
require_once 'includes/config.php';

// Get property ID from URL with validation
$property_id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;

// Fetch property details with error handling
$property = null;
if ($property_id > 0 && isDatabaseAvailable()) {
    $stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $property_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $property = $result->fetch_assoc();
        } else {
            error_log("Property not found with ID: " . $property_id);
        }
        $stmt->close();
    } else {
        error_log("Failed to prepare property query for ID: " . $property_id);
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
    <meta name="description" content="Real Estate Website">
    <meta name="keywords" content="real estate, property, property search, agent, apartments, booking, business, idx, housing, real estate agency, rental">
    <meta name="author" content="Real Estate">
    <title><?php echo $property ? htmlspecialchars($property['title']) : 'Property Details'; ?> - Real Estate Website</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon2.ico">

    <!-- Google Font -->	
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

    <!--  CSS Style -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/fancybox.min.css">
    <link rel="stylesheet" href="assets/css/layerslider.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/control.css">
</head>
<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div id="page_wrapper" class="bg-light-gray">
        <!--============== Header Section Start ==============-->
        <header class="main-header header-style-1 bg-white">
            <div class="main-nav">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <nav class="navbar navbar-expand-lg nav-dark nav-active-primary nav-hover-primary nav-line-active">
                                <a class="navbar-brand" href="index.php"><img class="nav-logo" src="assets/images/logo/logo.png" alt="real estate template"></a>
                                <button class="mobile-login" title="Login or Registration" data-bs-toggle="modal" data-bs-target="#loginmodal"><i class="fa-regular fa-user"></i></button>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon flaticon-menu flat-small text-primary"></span>
                                </button>
                                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                    <ul class="navbar-nav ms-auto">
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#">Home</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="index.php">Default</a></li>
                                            </ul>
                                        </li>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#">Listing</a>
                                            <ul class="dropdown-menu">
                                                <li class="dropdown"> 
                                                    <a class="dropdown-toggle dropdown-item" href="property-grid.php">Property Grid</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="property-grid.php">Grid View V1</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#">Features</a>
                                            <ul class="dropdown-menu">
                                                <li class="dropdown"> <a class="dropdown-toggle dropdown-item" href="property-single.php">Single Property</a>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="property-single.php">Single Property V1</a></li>
                                                    </ul>
                                                </li>
                                                <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
                                                <li><a class="dropdown-item" href="agent-grid-view.html">Agents</a></li>
                                            </ul>
                                        </li>
                                        <li class="nav-item dropdown mega-dropdown">
                                            <a class="nav-link dropdown-toggle" href="#">Pages</a>
                                            <ul class="dropdown-menu mega-dropdown-menu">
                                                <li class="mega-container">
                                                    <div class="row row-cols-lg-4 row-cols-1">
                                                        <div class="col">
                                                            <ul>
                                                                <li><a class="dropdown-item" href="about.php">About Us</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="col">
                                                            <ul>
                                                                <li><a class="dropdown-item" href="dashboard.php">My Profile</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="col">
                                                            <ul>
                                                                <li><a class="dropdown-item" href="terms-and-condition.php">Terms And Condition</a></li>
                                                            </ul>
                                                        </div>
                                                        <div class="col">
                                                            <ul>
                                                                <li><a class="dropdown-item" href="contact.php">Contact</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link dropdown-toggle" href="#">Blog</a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="blog-grid-v1.php">Blog Grid</a></li>
                                            </ul>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="contact.php">Contact</a>
                                        </li>
                                    </ul>
                                    <div class="user-panel">
                                        <a href="dashboard.php" class="fw-semibold" title="Dashboard"><i class="fa-regular fa-user"></i> Dashboard</a>
                                    </div>
                                    <a href="dashboard.php" class="btn btn-primary btn-hover-secondary hover-flash-move">+ Add Property</a>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--============== Header Section End ==============-->

        <!--============== Page Banner Section Start ==============-->
        <div class="full-row inner-page-banner">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="page-title-wrapper d-lg-flex flex-column gap-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 bg-transparent p-0">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="property-grid.php">Listing</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Single Property</li>
                                </ol>
                            </nav>
                            <h1 class="page-title">Property Details</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--============== Page Banner Section End ==============-->

        <div class="full-row">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <?php if ($property): ?>
                            <!-- Property Gallery -->
                            <div class="property-detail-gallery">
                                <img src="assets/images/property/property-grid-1.png" alt="<?php echo htmlspecialchars($property['title']); ?>" class="img-fluid w-100">
                            </div>

                            <!-- Property Detail -->
                            <div class="property-detail-content pt-4">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h2 class="mb-2"><?php echo htmlspecialchars($property['title']); ?></h2>
                                        <span class="listing-location d-block mb-3">
                                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['address'] ?? ''); ?>
                                        </span>
                                    </div>
                                    <span class="listing-price fs-3 fw-bold">
                                        $<?php echo number_format($property['price']); ?>
                                        <?php if ($property['status'] == 'for_rent'): ?>
                                            <small>/ Monthly</small>
                                        <?php endif; ?>
                                    </span>
                                </div>

                                <div class="property-info mb-4">
                                    <ul class="d-flex flex-wrap gap-3">
                                        <li class="d-flex align-items-center">
                                            <span class="me-2"><i class="fa-solid fa-bed"></i></span>
                                            <span><?php echo $property['bedrooms'] ?? 0; ?> Bedrooms</span>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <span class="me-2"><i class="fa-solid fa-shower"></i></span>
                                            <span><?php echo $property['bathrooms'] ?? 0; ?> Bathrooms</span>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <span class="me-2"><i class="fa-solid fa-vector-square"></i></span>
                                            <span><?php echo $property['area_sqft'] ?? 0; ?> Sqft</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="property-description mb-4">
                                    <h4 class="mb-3">Description</h4>
                                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                                </div>

                                <div class="property-features mb-4">
                                    <h4 class="mb-3">Features</h4>
                                    <ul class="row row-cols-lg-3 row-cols-md-2 row-cols-1 g-3">
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Air Conditioning</li>
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Swimming Pool</li>
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Parking Space</li>
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Garden</li>
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Security System</li>
                                        <li class="col"><i class="fa-solid fa-check-circle text-success me-2"></i> Modern Kitchen</li>
                                    </ul>
                                </div>

                                <div class="property-map mb-4">
                                    <h4 class="mb-3">Location</h4>
                                    <div class="map-wrapper">
                                        <iframe src="https://maps.google.com/maps?q=<?php echo urlencode($property['address'] ?? ''); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <p>Property not found.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-4">
                        <div class="sticky-top">
                            <!-- Contact Agent Form -->
                            <div class="widget widget-contact-agent bg-white p-4 mb-4">
                                <h5 class="widget-title mb-4">Contact Agent</h5>
                                <form>
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Your Name" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="tel" class="form-control" placeholder="Phone Number">
                                    </div>
                                    <div class="form-group mb-3">
                                        <textarea class="form-control" rows="4" placeholder="Message"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                                </form>
                            </div>

                            <!-- Agent Info -->
                            <div class="widget widget-agent-info bg-white p-4 mb-4">
                                <h5 class="widget-title mb-4">Agent Information</h5>
                                <div class="agent-info d-flex align-items-center mb-3">
                                    <img src="assets/images/user1.jpg" alt="Agent" class="rounded-circle me-3" width="80">
                                    <div>
                                        <h6 class="mb-0">John Smith</h6>
                                        <span class="text-muted">Real Estate Agent</span>
                                    </div>
                                </div>
                                <ul class="agent-contact-info list-unstyled">
                                    <li class="mb-2"><i class="fa-solid fa-phone me-2"></i> +1-234-567-8900</li>
                                    <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i> john@realestate.com</li>
                                    <li class="mb-2"><i class="fa-solid fa-map-marker-alt me-2"></i> 123 Main Street, City</li>
                                </ul>
                                <a href="#" class="btn btn-outline-primary w-100">View Agent Profile</a>
                            </div>

                            <!-- Quick Enquiry -->
                            <div class="widget widget-quick-enquiry bg-white p-4">
                                <h5 class="widget-title mb-4">Quick Enquiry</h5>
                                <form>
                                    <div class="form-group mb-3">
                                        <select class="form-select">
                                            <option selected>Select Property</option>
                                            <option>House</option>
                                            <option>Apartment</option>
                                            <option>Condo</option>
                                        </select>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="text" class="form-control" placeholder="Your Name" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <input type="tel" class="form-control" placeholder="Phone Number">
                                    </div>
                                    <div class="form-group mb-3">
                                        <textarea class="form-control" rows="3" placeholder="Message"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Request</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

    <!-- Javascript Files -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/bootstrap-select.min.js"></script>
    <script src="assets/js/piechart/chart.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/mixitup.min.js"></script>
    <script src="assets/js/range/tmpl.js"></script>
    <script src="assets/js/range/jquery.dependClass.js"></script>
    <script src="assets/js/range/draggable.js"></script>
    <script src="assets/js/range/jquery.slider.js"></script>
    <script src="assets/js/paraxify.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>