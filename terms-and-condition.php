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
    <meta name="description" content="Real Estate Terms and Conditions">
    <meta name="keywords" content="real estate, terms, conditions">
    <meta name="author" content="Real Estate">
    <title>Terms & Conditions - Real Estate Platform</title>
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
                                    <li class="breadcrumb-item active" aria-current="page">Terms & Conditions</li>
                                </ol>
                            </nav>
                            <h1 class="page-title">Terms & Conditions</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--============== Page Banner Section End ==============-->

        <!--============== Terms and Conditions Section Start ==============-->
        <div class="full-row pt-5 pb-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="terms-content bg-white p-4">
                            <h2 class="mb-4">Terms and Conditions</h2>
                            <p class="mb-4">These terms and conditions outline the rules and regulations for the use of our Real Estate Platform.</p>
                            
                            <h4 class="mb-3">Interpretation and Definitions</h4>
                            <p class="mb-4">The words of which the initial letter is capitalized have meanings defined under the following conditions. The following definitions shall have the same meaning regardless of whether they appear in singular or in plural.</p>
                            
                            <h4 class="mb-3">Interpretation</h4>
                            <p class="mb-4">These Terms and Conditions are entered into between the Company and the user of this website ("User" or "you"). By accessing or using the Service, you agree to be bound by these Terms and Conditions.</p>
                            
                            <h4 class="mb-3">Intellectual Property Rights</h4>
                            <p class="mb-4">Unless otherwise stated, the Company and/or its licensors own the intellectual property rights for all material on this website. All intellectual property rights are reserved.</p>
                            
                            <h4 class="mb-3">Restrictions</h4>
                            <p class="mb-4">You may not:</p>
                            <ul class="mb-4">
                                <li>Republish material from this website</li>
                                <li>Sell, rent, or sub-license material from this website</li>
                                <li>Reproduce, duplicate, or copy material from this website</li>
                                <li>Redistribute content from this website</li>
                            </ul>
                            
                            <h4 class="mb-3">User Contributions</h4>
                            <p class="mb-4">Users may post content on our website, but by doing so they agree to these terms:</p>
                            <ul class="mb-4">
                                <li>You warrant that all information is accurate and not defamatory</li>
                                <li>You will not post anything illegal</li>
                                <li>You will not violate others' intellectual property rights</li>
                                <li>You will not post spam or promotional content</li>
                            </ul>
                            
                            <h4 class="mb-3">Limitations of Liability</h4>
                            <p class="mb-4">In no event shall the Company be liable for any indirect, incidental, special, consequential or punitive damages resulting from your access to or use of the services.</p>
                            
                            <h4 class="mb-3">Modifications to These Terms</h4>
                            <p class="mb-4">We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material we will make reasonable efforts to provide at least 30 days notice prior to any new terms taking effect.</p>
                            
                            <h4 class="mb-3">Contact Us</h4>
                            <p class="mb-4">If you have any questions about these Terms, please contact us at info@realestate.com</p>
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