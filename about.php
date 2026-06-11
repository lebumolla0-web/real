<?php
// Include database connection
require_once 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Tag -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Real Estate About Page">
    <meta name="keywords" content="real estate, about">
    <meta name="author" content="Real Estate">
    <title>About Us - Real Estate Platform</title>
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
                                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                                </ol>
                            </nav>
                            <h1 class="page-title">About Our Platform</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--============== Page Banner Section End ==============-->

        <!--============== About Section Start ==============-->
        <div class="full-row pt-5 pb-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="about-content">
                            <h2 class="mb-4">Welcome to Our Real Estate Platform</h2>
                            <p class="mb-4">Our platform connects buyers and sellers with the best real estate opportunities in the market. We are committed to providing exceptional service and helping our clients achieve their property goals.</p>
                            <p class="mb-4">With years of experience in the industry, our team of professionals brings expertise and dedication to every project we undertake.</p>
                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fa-solid fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">Our Locations</h5>
                                            <p class="mb-0">Multiple Branches</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fa-solid fa-users"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0">Professional Team</h5>
                                            <p class="mb-0">Expert Agents</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-image">
                            <img src="assets/images/about.jpg" alt="About us" class="img-fluid w-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--============== Stats Section Start ==============-->
        <div class="full-row bg-primary py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h2 class="text-white display-4 mb-0">250+</h2>
                            <p class="text-white mb-0">Properties Sold</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h2 class="text-white display-4 mb-0">50+</h2>
                            <p class="text-white mb-0">Expert Agents</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h2 class="text-white display-4 mb-0">15+</h2>
                            <p class="text-white mb-0">Years Experience</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="text-center">
                            <h2 class="text-white display-4 mb-0">500+</h2>
                            <p class="text-white mb-0">Happy Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--============== Team Section Start ==============-->
        <div class="full-row pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="mb-4">Meet Our Team</h2>
                        <p class="mb-5">Our experienced team is dedicated to providing excellent service to all our clients</p>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member text-center">
                            <div class="member-image mb-3">
                                <img src="assets/images/team/member1.jpg" alt="Team member" class="img-fluid rounded-circle">
                            </div>
                            <h5 class="mb-1">John Smith</h5>
                            <p class="text-muted mb-3">Founder & CEO</p>
                            <ul class="social-links list-inline mb-0">
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member text-center">
                            <div class="member-image mb-3">
                                <img src="assets/images/team/member2.jpg" alt="Team member" class="img-fluid rounded-circle">
                            </div>
                            <h5 class="mb-1">Sarah Johnson</h5>
                            <p class="text-muted mb-3">Sales Manager</p>
                            <ul class="social-links list-inline mb-0">
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member text-center">
                            <div class="member-image mb-3">
                                <img src="assets/images/team/member3.jpg" alt="Team member" class="img-fluid rounded-circle">
                            </div>
                            <h5 class="mb-1">Michael Brown</h5>
                            <p class="text-muted mb-3">Property Specialist</p>
                            <ul class="social-links list-inline mb-0">
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member text-center">
                            <div class="member-image mb-3">
                                <img src="assets/images/team/member4.jpg" alt="Team member" class="img-fluid rounded-circle">
                            </div>
                            <h5 class="mb-1">Emily Davis</h5>
                            <p class="text-muted mb-3">Marketing Director</p>
                            <ul class="social-links list-inline mb-0">
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-facebook-f"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-twitter"></i></a></li>
                                <li class="list-inline-item"><a href="#" class="text-primary"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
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