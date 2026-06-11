<?php
// Include database connection
require_once 'includes/config.php';

// Fetch all properties with error handling
$properties = [];
if (isDatabaseAvailable()) {
    $stmt = $conn->prepare("SELECT * FROM properties ORDER BY created_at DESC");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $properties[] = $row;
            }
        }
        $stmt->close();
    } else {
        error_log("Failed to prepare properties query");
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
    <title>Property Grid - Real Estate Website</title>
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
                                    <li class="breadcrumb-item"><a href="#">Listing</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Grid View</li>
                                </ol>
                            </nav>
                            <h1 class="page-title">Property Grid Version 1</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--============== Page Banner Section End ==============-->

        <!--=============== Start Listing ====================-->
        <div class="full-row pt-0">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="listing-sidebar">
                            <!-- Category Widget -->
                            <div class="widget widget-category">
                                <h5 class="widget-title">Property Category</h5>
                                <ul>
                                    <li><a href="#">House <span>(<?php echo count(array_filter($properties, function($p) { return $p['property_type'] === 'house'; })); ?>)</span></a></li>
                                    <li><a href="#">Office <span>(<?php echo count(array_filter($properties, function($p) { return $p['property_type'] === 'commercial'; })); ?>)</span></a></li>
                                    <li><a href="#">Appartment <span>(<?php echo count(array_filter($properties, function($p) { return $p['property_type'] === 'apartment'; })); ?>)</span></a></li>
                                    <li><a href="#">Condos <span>(<?php echo count(array_filter($properties, function($p) { return $p['property_type'] === 'condo'; })); ?>)</span></a></li>
                                    <li><a href="#">Villa <span>(<?php echo count(array_filter($properties, function($p) { return $p['property_type'] === 'villa'; })); ?>)</span></a></li>
                                </ul>
                            </div>

                            <!-- Advance Widget Filter Start -->
                            <div class="widget advance-search-widget">
                                <h5 class="widget-title">Filter Property</h5>
                                <form class="quick-search form-icon-right position-relative" action="#" method="post">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="form-group field-icon">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                                <input type="text" class="form-control" name="keyword" placeholder="Enter Keywords...">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>Types</option>
                                                    <option>House</option>
                                                    <option>Office</option>
                                                    <option>Appartment</option>
                                                    <option>Condos</option>
                                                    <option>Villa</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select" aria-label="Default select example">
                                                <option selected>Status</option>
                                                <option>For Sale</option>
                                                <option>For Rent</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select" aria-label="Default select example">
                                                <option selected>Bedroom</option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <select class="form-select" aria-label="Default select example">
                                                <option selected>Bathroom</option>
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <input type="number" class="form-control" name="min_price" placeholder="Min. Price">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <input type="number" class="form-control" name="max_price" placeholder="Max. Price">
                                            </div>
                                        </div>
                                        <div class="col-12 mb-20">
                                            <div class="form-group mb-0">
                                                <button class="btn btn-primary w-100">Search Property</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Advance Widget Filter End -->

                            <!-- Widget Slider Start -->
                            <div class="widget property-carousel-widget">
                                <h5 class="widget-title">Featured Property</h5>
                                <div class="single-carusel nav-disable owl-carousel">
                                    <div class="item">
                                        <!-- Property Grid -->
                                        <div class="property-grid-1 property-block">
                                            <div class="entry-wrapper">
                                                <div class="entry-thumbnail">
                                                    <div class="type"><span class="sale text-white">For Rent</span></div>
                                                    <ul class="quick-meta">
                                                        <li><a href="#" title="Add Compare"><i class="fa-solid fa-shuffle"></i></a></li>
                                                        <li><a href="#" title="Add Favourite"><i class="fa-regular fa-heart"></i></a></li>
                                                        <li class="md-mx-none"><a class="quick-view" href="#quick-view" title="Quick View"><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                                    </ul>
                                                    <a href="property-single.php?id=1" class="entry-thumbnail-image"><img src="assets/images/property/property-grid-1.png" alt="real estate template"></a>
                                                </div>
                                                <div class="entry-content-wrapper">
                                                    <div class="entry-header">
                                                        <span class="listing-price">$1850<small> / Monthly</small></span>
                                                        <h5 class="listing-title"><a href="property-single.php?id=1">Awesome Family Appartment</a></h5>
                                                        <span class="listing-location"><i class="fas fa-map-marker-alt"></i> 4213 South Burlington, VT 05403</span>
                                                    </div>
                                                    <div class="entry-content">
                                                        <ul class="property-info">
                                                            <li title="Beds"><span><i class="fa-solid fa-bed"></i></span>2</li>
                                                            <li title="Baths"><span><i class="fa-solid fa-shower"></i></span>2</li>
                                                            <li title="Area"><span><i class="fa-solid fa-vector-square"></i></span>1200 Sqft</li>
                                                        </ul>
                                                    </div>
                                                    <div class="entry-footer">
                                                        <div class="post-meta">
                                                            <div class="property-type"><a href="#"><i class="fa-solid fa-layer-group"></i> Appartment</a></div>
                                                            <div class="post-date"><i class="fa-regular fa-calendar-days"></i> <span>June 12, 2023</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item">
                                        <!-- Property Grid -->
                                        <div class="property-grid-1 property-block">
                                            <div class="entry-wrapper">
                                                <div class="entry-thumbnail">
                                                    <div class="type"><span class="sale text-white">For Sale</span><span class="featured text-white">Featured</span></div>
                                                    <ul class="quick-meta">
                                                        <li><a href="#" title="Add Compare"><i class="fa-solid fa-shuffle"></i></a></li>
                                                        <li><a href="#" title="Add Favourite"><i class="fa-regular fa-heart"></i></a></li>
                                                        <li class="md-mx-none"><a class="quick-view" href="#quick-view" title="Quick View"><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                                    </ul>
                                                    <a href="property-single.php?id=2" class="entry-thumbnail-image"><img src="assets/images/property/property-grid-2.png" alt="real estate template"></a>
                                                </div>
                                                <div class="entry-content-wrapper">
                                                    <div class="entry-header">
                                                        <span class="listing-price">$120,5500<small> / Fixed</small></span>
                                                        <h5 class="listing-title"><a href="property-single.php?id=2">Luxury Condos Riverside</a></h5>
                                                        <span class="listing-location"><i class="fas fa-map-marker-alt"></i> 2305 Frog Lane Overlandpk, MO 66210</span>
                                                    </div>
                                                    <div class="entry-content">
                                                        <ul class="property-info">
                                                            <li title="Beds"><span><i class="fa-solid fa-bed"></i></span>7</li>
                                                            <li title="Baths"><span><i class="fa-solid fa-shower"></i></span>5</li>
                                                            <li title="Area"><span><i class="fa-solid fa-vector-square"></i></span>3200 Sqft</li>
                                                        </ul>
                                                    </div>
                                                    <div class="entry-footer">
                                                        <div class="post-meta">
                                                            <div class="property-type"><a href="#"><i class="fa-solid fa-layer-group"></i> Condos</a></div>
                                                            <div class="post-date"><i class="fa-regular fa-calendar-days"></i> <span>June 17, 2023</span></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Widget Slider End -->
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="row g-4">
                            <?php if (!empty($properties)): ?>
                                <?php foreach ($properties as $property): ?>
                                <div class="col-lg-6">
                                    <div class="property-grid-1 property-block">
                                        <div class="entry-wrapper">
                                            <div class="entry-thumbnail">
                                                <div class="type">
                                                    <?php if ($property['status'] == 'for_sale'): ?>
                                                        <span class="sale text-white">For Sale</span>
                                                    <?php else: ?>
                                                        <span class="rent text-white">For Rent</span>
                                                    <?php endif; ?>
                                                </div>
                                                <ul class="quick-meta">
                                                    <li><a href="#" title="Add Compare"><i class="fa-solid fa-shuffle"></i></a></li>
                                                    <li><a href="#" title="Add Favourite"><i class="fa-regular fa-heart"></i></a></li>
                                                    <li class="md-mx-none"><a class="quick-view" href="#quick-view" title="Quick View"><i class="fa-solid fa-magnifying-glass"></i></a></li>
                                                </ul>
                                                <a href="property-single.php?id=<?php echo $property['id']; ?>" class="entry-thumbnail-image">
                                                    <img src="assets/images/property/property-grid-1.png" alt="Property image">
                                                </a>
                                            </div>
                                            <div class="entry-content-wrapper">
                                                <div class="entry-header">
                                                    <span class="listing-price">$<?php echo number_format($property['price']); ?></span>
                                                    <h5 class="listing-title">
                                                        <a href="property-single.php?id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a>
                                                    </h5>
                                                    <span class="listing-location">
                                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['address'] ?? ''); ?>
                                                    </span>
                                                </div>
                                                <div class="entry-content">
                                                    <ul class="property-info">
                                                        <li title="Beds"><span><i class="fa-solid fa-bed"></i></span><?php echo $property['bedrooms'] ?? 0; ?></li>
                                                        <li title="Baths"><span><i class="fa-solid fa-shower"></i></span><?php echo $property['bathrooms'] ?? 0; ?></li>
                                                        <li title="Area"><span><i class="fa-solid fa-vector-square"></i></span><?php echo $property['area_sqft'] ?? 0; ?> Sqft</li>
                                                    </ul>
                                                </div>
                                                <div class="entry-footer">
                                                    <div class="post-meta">
                                                        <div class="property-type">
                                                            <a href="#">
                                                                <i class="fa-solid fa-layer-group"></i> <?php echo ucfirst($property['property_type']); ?>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <p>No properties available.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--=============== End Listing ====================-->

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