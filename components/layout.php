<?php include_once "./components/utils.php" ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Nfor Nde Nyambi - Portfolio</title>
    <meta content="Explore my portfolio showcasing a collection of my creative design projects, web development work, and digital artwork. Get inspired by my innovative solutions and diverse range of skills." name="description">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Open Graph Tags -->
    <meta property="og:title" content="Nfor Nde Nyambi - Portfolio">
    <meta property="og:description" content="Explore my portfolio showcasing a collection of my creative design projects, web development work, and digital artwork. Get inspired by my innovative solutions and diverse range of skills.">
    <meta property="og:url" content="https://nde.ndetek.com">
    <meta property="og:image" content="https://nde.ndetek.com/assets/img/og-image.jpg">
    <meta property="og:image:alt" content="Nfor Nde Nyambi">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nfor Nde Nyambi - Portfolio">

    <!-- Favicons -->
    <?php include_once "./components/favicons.php" ?>
</head>

<body>

    <?php if ($showHeader) : ?>
        <!-- ======= Header ======= -->
        <header id="header">
            <div class="container">

                <h1><a href="index.php">Nfor Nde Nyambi</a></h1>
                <!-- Uncomment below if you prefer to use an image logo -->
                <!-- <a href="index.php" class="mr-auto"><img src="assets/img/logo.png" alt="Nfor Nde Nyambi" class="img-fluid"></a> -->
                <h2 class="text-center text-lg-start">I'm a passionate <span>Fullstack Software Engineer</span> from Cameroon</h2>

                <nav id="navbar" class="navbar">
                    <ul>
                        <li><a class="nav-link active" href="#header">Home</a></li>
                        <li><a class="nav-link" href="#about">About</a></li>
                        <li><a class="nav-link" href="#resume">Resume</a></li>
                        <li><a class="nav-link" href="#services">Services</a></li>
                        <!-- <li><a class="nav-link" href="#portfolio">Portfolio</a></li> -->
                        <li><a class="nav-link" href="#contact">Contact</a></li>
                    </ul>
                    <i class="bi bi-list mobile-nav-toggle"></i>
                </nav><!-- .navbar -->

                <div class="social-links">
                    <?php foreach ($socials as $icon => $link) : ?>
                        <a href="<?php echo $link ?>" target="_blank">
                            <i class="bi bi-<?php echo $icon ?>"></i>
                        </a>
                    <?php endforeach ?>
                </div>
                <div class="mt-5">
                    <a href="./new_resume.pdf" class="button" download="nfor_nde_nyambi_resume.pdf">
                        <i class="bi bi-download"></i>
                        <span>Download Resume</span>
                    </a>
                </div>
            </div>
        </header><!-- End Header -->
    <?php endif ?>

    <?php echo $content ?>

    <div class="credits">
        Powered by <a href="https://ndetek.com" target="_blank">NdeTek</a>
    </div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/axios.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/form.js"></script>

</body>

</html>