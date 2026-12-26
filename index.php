<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/includes/header.php');
    ?>

    <div class="wrapper">
    <?php
        include(__DIR__ . '/includes/nav.html');
    ?>
    
    <main class="main-content-page">
        <?php
            function getPromotionalMaterials() {
                return [
                    [
                        'title' => 'New Arrival: 2024 Tesla Model S',
                        'description' => 'Experience the future of driving with the all-new Tesla Model S.',
                        'image' => 'assets/images/tesla-model-s.png'
                    ],
                    [
                        'title' => 'Offer of the Day: 20% Off on All SUVs',
                        'description' => 'Get 20% off on all SUV rentals. Limited time offer!',
                        'image' => 'assets/images/suv-offer.png'
                    ]
                ];
            }

            $promotions = getPromotionalMaterials();

            foreach ($promotions as $promo) {
                echo '<div class="promo-container">';
                
                echo '<div class="about-container">';
                echo '<h3>' . $promo['title'] . '</h3>';
                echo '<p>' . $promo['description'] . '</p>';
                echo '</div>';
            
                echo '<div class="building-container">';
                echo '<img src="' . $promo['image'] . '" alt="' . $promo['title'] . '">';
                echo '</div>';
                
                echo '</div>'; // close promo-container
            }
        ?>
    </main>

    </div>
    <?php
        include(__DIR__ . '/includes/footer.html');
    ?>

</body>
</html>
