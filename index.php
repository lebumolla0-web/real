<?php
// Include database connection
require_once 'includes/config.php';

// Initialize dummy data for testing when database is not available
$featured_properties = [];
if (isDatabaseAvailable()) {
    // Fetch featured properties from database
    $stmt = $conn->prepare("SELECT * FROM properties WHERE featured = 1 ORDER BY created_at DESC LIMIT 6");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $featured_properties[] = $row;
            }
        }
        $stmt->close();
    } else {
        error_log("Failed to prepare featured properties query");
    }
} else {
    // Dummy data for testing
    $featured_properties = [
        [
            'id' => 1,
            'title' => 'Luxury Villa',
            'price' => 750000,
            'property_type' => 'villa',
            'status' => 'for_sale',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area_sqft' => 3500,
            'address' => '123 Main St, City'
        ],
        [
            'id' => 2,
            'title' => 'Modern Apartment',
            'price' => 450000,
            'property_type' => 'apartment',
            'status' => 'for_sale',
            'bedrooms' => 2,
            'bathrooms' => 2,
            'area_sqft' => 1800,
            'address' => '456 Oak Ave, City'
        ],
        [
            'id' => 3,
            'title' => 'Beachfront Condo',
            'price' => 950000,
            'property_type' => 'condo',
            'status' => 'for_sale',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area_sqft' => 2200,
            'address' => '789 Beach Rd, City'
        ]
    ];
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
    <title>Real Estate Website</title>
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
<body class="bg-light">

    <div class="preloader">
        <div class="loader"></div>
    </div>

    <div class="purchase-btn-envato">
        <a href="#" data-toggle="tooltip" data-placement="right" title="Purchase"><img src="assets/images/envato.png" alt="Image not found !"></a>
        <div class="spinner xy-center">
            <div class="double-bounce1"></div>
            <div class="double-bounce2"></div>
        </div>
    </div>

    <div class="follow-vertical xs-d-none position-fixed left color-white">
        <span class="color-white">Follow Us:</span>
        <a class="color-white" href="#">Fb.</a>/<a class="color-white" href="#">In.</a>/<a class="color-white" href="#">Tw.</a>
    </div>

    <!-- Header Section Start -->
    <header class="line-seperate-header bg-secondary fixed-bg-secondary nav-on-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav class="navbar navbar-expand-lg nav-white nav-dropdown-white nav-primary-hover nav-primary-hover py-2">
                        <a class="navbar-brand" href="index.php" style="width: 160px"><img class="nav-logo" src="assets/images/logo/logo-white.png" alt="Image not found !"></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="navbar-toggler-icon flaticon-menu flat-small text-white"></i></button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav one-page-nav mx-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="#all-demo">Demos</a>
                                </li>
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
                            <div class="navbar-nav nav-element ml-3">
                                <div class="purchase">
                                    <a class="btn-primary btn-buy" style="background-color: #7bb441" href="dashboard.php" data-toggle="tooltip" data-placement="right" title="Dashboard"><span>DASHBOARD </span></a>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Header Section End -->

    <div class="full-row p-0 overflow-hidden">
        <!-- Slider HTML markup -->
        <div id="slider" style="width:1400px; height:740px; margin:0 auto;margin-bottom: 0px;">
            <!-- Slide 1-->
            <div class="ls-slide" data-ls="bgsize:cover; kenburnsscale:1.2; parallaxtype:3d; parallaxevent:scroll; parallaxdurationmove:500; parallaxdistance:12; parallaxrotate:3;">
                <img width="1920" height="960" src="assets/images/landing_bg.png" class="ls-bg" alt="">
                <p style="top:35%; left:100px; text-align:left; font-weight:400; font-style:normal; text-decoration:none; font-size:45px; line-height:60px;" class="ls-l higlight-font text-white" data-ls="showinfo:1; offsetyin:60; durationin:1400; easingin:easeOutQuint;">Reliable Solutions For Your <br>Real Estate Company</p>
                <p style="top:52%; left:100px; width: 600px; text-align:initial; font-weight:400; font-style:normal; text-decoration:none; white-space: normal; font-size:18px; line-height:30px;" class="ls-l ordinary-font text-white" data-ls="showinfo:1; offsetyin:90; durationin:1200; delayin:200; easingin:easeOutQuint;">Welcome to our real estate platform. Find your dream property today with our extensive listings and powerful search tools.</p>
                <div style="top:89%; left:50%; height:44px; width:26px; border-top:2px solid; border-right:2px solid; border-bottom:2px solid; border-left:2px solid;  border-color: var(--theme-primary-color); border-radius:15px;" class="ls-l ls-mouse ls-hide-phone" data-ls="offsetyin:40; delayin:1000; offsetxout:-80; durationout:400; parallaxlevel:0; position:fixed;"></div>
                <div style="-webkit-backface-visibility: hidden; backface-visibility: hidden; margin-top:-11px;top:90%; left:50%; border-top:2px solid; border-bottom:2px solid; border-radius:15px; width:4px; border-color: var(--theme-primary-color); background:var(--theme-primary-color); height:4px;" class="ls-l ls-mouse ls-hide-phone" data-ls="offsetyin:40; delayin:1000; offsetxout:-80; durationout:400; loop:true; loopoffsety:4; loopduration:600; loopeasing:easeInOutSine; looprotatex:60; looptransformorigin:50% 50% 5px; loopcount:-1; loopyoyo:true; parallaxlevel:0; rotationX:-30; position:fixed;"></div>
                <a style="" class="ls-l ls-hide-phone" href="#property-grid" target="_self" data-ls="delayin:1200; easingin:easeOutBack; rotatexin:-360; offsetxout:-80; durationout:400; hover:true; hoverdurationin:300; hoveropacity:1; parallaxlevel:0;">
                    <p style="cursor:pointer; padding-top:20px; padding-right:35px; padding-bottom:20px; padding-left:35px; font-family:Open Sans; font-weight:600; font-size:15px; color:#fff; background:#aa8453; border-radius:0; top:70%; left:100px; text-align:center; letter-spacing:2px;" class=""><i class="flaticon-movie flat-mini text-white"></i> Explore Properties</p>
                </a>
                <a style="" class="ls-l" href="#" target="ls-scroll" data-ls="offsetyin:40; delayin:1000; offsetxout:-80; durationout:400; parallaxlevel:0; position:fixed;">
                    <p style="font-weight: normal;padding-top:50px; font-family:Montserrat; font-size:10px; top:91%; left:50%;" class="color-primary ls-hide-phone">SCROLL</p>
                </a>
            </div>
        </div>
    </div>

    <div class="full-row bg-dark">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="title-block d-table mx-auto text-center">
                        <h3 class="display-1 color-primary fw-bold">Featured Properties</h3>
                        <span class="display-4 color-white font-medium">Discover Our Premium Listings</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Properties -->
    <div class="full-row pt-5 pb-5">
        <div class="container">
            <div class="row g-4">
                <?php if (!empty($featured_properties)): ?>
                    <?php foreach ($featured_properties as $property): ?>
                    <div class="col-lg-4 col-md-6">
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
                    <div class="col-12 text-center">
                        <p>No featured properties available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="full-row bg-primary py-5">
        <div class="container">
            <div class="row">
                <h2 class="m-0 text-center text-white font-italic font-weight-normal mx-auto">Find your dream property today</h2>
            </div>
        </div>
    </div>

    <div class="full-row bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="color-primary mx-auto tagline">Features</span>
                    <h4 class="down-linemx-auto text-center mb-4">Why Choose Our Platform</h4>
                    <span class="w-50 d-table mx-auto text-center mb-5">We provide the best real estate experience with our advanced features and user-friendly interface.</span>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="border border-2 p-5 mb-5">
                        <h5 class="mb-3">Easy To Use</h5>
                        <p>Our intuitive interface makes property searching simple and efficient for all users.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="border border-2 p-5 mb-5">
                        <h5 class="mb-3">Extensive Listings</h5>
                        <p>Comprehensive property listings from all over the country.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="border border-2 p-5 mb-5">
                        <h5 class="mb-3">Expert Agents</h5>
                        <p>Connect with experienced real estate professionals.</p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="border border-2 p-5 mb-5">
                        <h5 class="mb-3">Advanced Search</h5>
                        <p>Powerful filters and search tools to find exactly what you're looking for.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="full-row bg-dark" style="background-image: url(assets/images/background/oh_bg-min.png); background-repeat: no-repeat;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="text-center text-white font-italic">Start Creating Beautiful Websites<br>With Our Real Estate Platform!</h1>
                    <p class="w-50 text-light text-center mt-5 mx-auto">Discover your perfect home with our extensive property listings and expert agents.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Copyright Section Start -->
    <div class="copyright bg-dark text-light text-center py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <span>© 2026 Real Estate Platform All right reserved</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright Section End -->

    <!-- Scroll to top -->
    <div class="scroll-top-vertical xs-mx-none" id="scroll">Back to top <i class="ms-2 fa-solid fa-arrow-right-long"></i></div>

    <!-- Javascript Files -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/greensock.js"></script>
    <script src="assets/js/layerslider.transitions.js"></script>
    <script src="assets/js/layerslider.kreaturamedia.jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/fancybox.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/mixitup.min.js"></script>
    <script src="assets/js/paraxify.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#slider').layerSlider({
                sliderVersion: '6.2.2',
                type: 'fullwidth',
                maxRatio: 1,
                skin: 'v6',
                sliderFadeInDuration: 450,
                showCircleTimer: false,
                skinsPath: 'skins/',
                height: 870
            });
        });
    </script>
</body>
</html>