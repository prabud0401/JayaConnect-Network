<?php include("config/constant.php");?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outer Clove Restaurant</title>

    <!-- Link Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Link your custom CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar Section Starts Here -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="images/jg.png" alt="Restaurant Logo" class="img-fluid">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="<?php echo SITEURL;?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEURL;?>categories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEURL;?>foods.php">Foods</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEURL;?>login/login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEURL;?>About-Us.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITEURL;?>contact-us.php">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- Navbar Section Ends Here -->

<!-- Optional: Add animations and JavaScript functionality -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

    <!-- Navbar Section Ends Here -->
