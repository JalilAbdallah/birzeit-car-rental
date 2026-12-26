<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Details</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');
        $pdo = db_connect();

        $car_id = isset($_GET['car_id']) ? $_GET['car_id'] : 0;

        $sql = "SELECT * FROM Car WHERE CarID = :car_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':car_id', $car_id);
        $stmt->execute();
        $car = $stmt->fetch();


        $from_date = $_SESSION['search_params']['from_date'];
        $to_date = $_SESSION['search_params']['to_date'];
        $days = (strtotime($to_date) - strtotime($from_date)) / (60 * 60 * 24);
        $total_price = $days * $car['PricePerDay'];

        $imageDir = 'carsImages/';
        $imagePaths = array_map(
            function ($file) use ($imageDir) { return $imageDir . basename($file); },
            glob(__DIR__ . '/../' . $imageDir . 'car' . $car['CarID'] . 'img*.*')
        );
    ?>
    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <div class="car-details-container">
                <div class="car-details">
                    <div class="car-photos">
                        <?php if ($imagePaths): ?>
                            <?php foreach ($imagePaths as $imagePath): ?>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo $car['CarModel']; ?>" width="50">
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="car-info">
                        <ul>
                            <li><strong>Car Reference Number:</strong> <?php echo $car['CarID']; ?></li>
                            <li><strong>Car Model:</strong> <?php echo $car['CarModel']; ?></li>
                            <li><strong>Car Type:</strong> <?php echo $car['CarType']; ?></li>
                            <li><strong>Car Make:</strong> <?php echo $car['CarMake']; ?></li>
                            <li><strong>Registration Year:</strong> <?php echo $car['RegistrationYear']; ?></li>
                            <li><strong>Color:</strong> <?php echo $car['Color']; ?></li>
                            <li><strong>Description:</strong> <?php echo $car['Description']; ?></li>
                            <li><strong>Price Per Day:</strong> <?php echo $car['PricePerDay']; ?></li>
                            <li><strong>Capacity (People):</strong> <?php echo $car['CapacityPeople']; ?></li>
                            <li><strong>Capacity (Suitcases):</strong> <?php echo $car['CapacitySuitcases']; ?></li>
                            <li><strong>Total Price:</strong> <?php echo $total_price; ?></li>
                            <li><strong>Fuel Type:</strong> <?php echo $car['FuelType']; ?></li>
                            <li><strong>Average Consumption (per 100 km):</strong> <?php echo $car['AverageConsumption']; ?></li>
                            <li><strong>Horsepower:</strong> <?php echo $car['Horsepower']; ?></li>
                            <li><strong>Length:</strong> <?php echo $car['Length']; ?> cm</li>
                            <li><strong>Width:</strong> <?php echo $car['Width']; ?> cm</li>
                            <li><strong>Gear Type:</strong> <?php echo $car['GearType']; ?></li>
                            <li><strong>Conditions/Restrictions:</strong> <?php echo $car['Conditions']; ?></li>
                        </ul>
                    </div>
                </div>
                <div class="car-marketing">
                    <h2>Why you'll love this car:</h2>
                    <p>This car is enjoyable to drive due to its smooth handling and comfortable interior. It's perfect for long drives and offers excellent fuel efficiency.</p>
                </div>

                <a href="rentals/rent_car_step1.php?car_id=<?php echo $car['CarID']; ?>" class="rent-button">Rent This Car</a>

            </div>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
