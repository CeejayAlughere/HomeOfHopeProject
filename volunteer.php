<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Volunteer | Home Of Hope</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Libraries -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Top Bar Start -->
    <div class="top-bar d-none d-md-block">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="top-bar-left">
                        <div class="text">
                            <i class="fa fa-phone-alt"></i>
                            <p>084 212 4937</p>
                        </div>
                        <div class="text">
                            <i class="fa fa-envelope"></i>
                            <p>info@homeofhope.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="top-bar-right">
                        <div class="social">
                            <a href="https://www.facebook.com/SiyazigabisaHomeOfHope/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/siyazigabisa/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Top Bar End -->

    <!-- Nav Bar Start -->
    <div class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand">Home Of Hope</a>
            <button type="button" class="navbar-toggler" aria-label="Toggle navigation" aria-controls="navbarCollapse" aria-expanded="false" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    <a href="about.php" class="nav-item nav-link">About</a>
                    <a href="causes.php" class="nav-item nav-link">Causes</a>
                    <a href="event.php" class="nav-item nav-link">Events</a>
                    <a href="blog.php" class="nav-item nav-link">Blog</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu">
                            <a href="service.php" class="dropdown-item">Our Services</a>
                            <a href="donate.php" class="dropdown-item">Donate Now</a>
                            <a href="volunteer.php" class="dropdown-item active" aria-current="page">Become A Volunteer</a>
                        </div>
                    </div>
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Nav Bar End -->


    <!-- Page Header Start -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2>Become A Volunteer</h2>
                </div>
                <div class="col-12">
                    <a href="index.php">Home</a>
                    <a href="volunteer.php">Volunteer</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Volunteer Start -->
    <div class="container">
        <div class="volunteer" data-parallax="scroll" data-image-src="img/volunteer.jpg">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="volunteer-form">

                        <!-- Success / Error messages -->
                        <?php if (isset($_GET['volunteer']) && $_GET['volunteer'] == '1'): ?>
                            <div class="alert alert-success">
                                Thank you! You have successfully signed up as a volunteer.
                            </div>
                        <?php elseif (isset($_GET['volunteer']) && $_GET['volunteer'] == 'error'): ?>
                            <div class="alert alert-danger">
                                Something went wrong. Please try again.
                            </div>
                        <?php endif; ?>

                        <form action="volunteer_handler.php" method="POST">
                            <div class="control-group">
                                <label for="volunteer-name">Full name</label>
                                <input type="text"
                                    class="form-control"
                                    id="volunteer-name" name="name"
                                    placeholder="Your Full Name"
                                    required />
                            </div>
                            <div class="control-group">
                                <label for="volunteer-email">Email address</label>
                                <input type="email"
                                    class="form-control"
                                    id="volunteer-email" name="email"
                                    placeholder="Your Email Address"
                                    required />
                            </div>
                            <div class="control-group">
                                <label for="volunteer-reason">Why would you like to volunteer?</label>
                                <textarea class="form-control"
                                    id="volunteer-reason" name="reason"
                                    placeholder="Tell us why you'd like to volunteer with us..."
                                    required></textarea>
                            </div>
                            <div>
                                <button class="btn btn-custom" type="submit">Become A Volunteer</button>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="volunteer-content">
                        <div class="section-header">
                            <p>Become A Volunteer</p>
                            <h2>Lend your time and change someone's life</h2>
                        </div>
                        <div class="volunteer-text">
                            <p>
                                At Siyazigabisa Home Of Hope, our volunteers are the heartbeat
                                of everything we do. Whether you help serve meals, assist with
                                educational programmes, support our shelter residents or simply
                                show up with a kind heart, your time and effort means the world
                                to the people we serve. No special skills are required, only a
                                willingness to give back to your community. Fill in the form and
                                take the first step towards making a lasting impact.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Volunteer End -->


    <!-- Footer Start -->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="footer-contact">
                        <h2>Our Head Office</h2>
                        <p><i class="fa fa-map-marker-alt"></i>35 Morocco St, Isivana, Thembisa, South Africa </p>
                        <p><i class="fa fa-phone-alt"></i>084 212 4937</p>
                        <p><i class="fa fa-envelope"></i>info@homeofhope.com</p>
                        <div class="footer-social">
                            <a class="btn btn-custom" href="https://www.facebook.com/SiyazigabisaHomeOfHope/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-custom" href="https://www.instagram.com/siyazigabisa/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-link">
                        <h2>Popular Links</h2>
                        <a href="about.php">About Us</a>
                        <a href="contact.php">Contact Us</a>
                        <a href="causes.php">Popular Causes</a>
                        <a href="event.php">Events</a>
                        <a href="blog.php">Latest Blog</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-link">
                        <h2>Useful Links</h2>
                        <a href="terms.php">Terms of use</a>
                        <a href="privacy.php">Privacy policy</a>
                        <a href="cookies.php">Cookies</a>
                        <a href="help.php">Help</a>
                        <a href="fqa.php">FAQs</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="footer-newsletter" id="newsletter">
                        <h2>Subscribe to Our Monthly Newsletter</h2>

                        <?php require __DIR__ . '/includes/newsletter_feedback.php'; ?>

                        <form action="newsletter_handler.php" method="POST">
                            <input type="hidden" name="return_page" value="volunteer.php" />
                            <input class="form-control"
                                name="newsletter_email" aria-label="Newsletter email address"
                                type="email"
                                placeholder="Enter your email address..."
                                required />
                            <button class="btn btn-custom" type="submit">Submit</button>
                            <label>Don't worry, we don't spam!</label>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container copyright">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; <?php echo date('Y'); ?> <a href="#">Siyazigabisa Home Of Hope</a>, All Rights Reserved.</p>
                </div>
                <div class="col-md-6">
                    <p>Making a difference, one life at a time &hearts;</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to top button -->
    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

    <!-- Pre Loader -->
    <div id="loader" class="show">
        <div class="loader"></div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/parallax/parallax.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Javascript -->
    <script src="js/main.js"></script>
</body>

</html>