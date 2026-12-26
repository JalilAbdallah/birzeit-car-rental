<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/includes/header.php');
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/includes/nav.html'); ?>

        <main class="main-content">
            <div class="about-container">
                <h1>About Us</h1>
                <p>Welcome to Birzeit Car Rental Agency, your trusted partner for all your car rental needs. Since our inception, we have been committed to providing top-notch car rental services to our valued customers. Our agency offers a wide range of vehicles to meet the diverse needs of our clients, from compact cars to luxury SUVs.</p>
                    <p>Thank you for choosing Birzeit Car Rental Agency. We look forward to serving you and making your car rental experience as enjoyable and hassle-free as possible.</p>

            </div>
        
            <div class="building-container">
                <img src="assets/images/agency-building.jpg" alt="Agency Buliding"> <!-- Add your animated content here -->
            </div>
        </main>
    </div>

    <?php include(__DIR__ . '/includes/footer.html'); ?>
</body>
</html>
