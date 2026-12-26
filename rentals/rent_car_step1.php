<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent a Car - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');

        if (!isset($_SESSION['username'])) {
            header('Location: ../account/login.php');
            exit();
        }

        $pdo = db_connect();
        $username = $_SESSION['username'];

        $stmt = $pdo->prepare('SELECT * FROM User WHERE Username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        $carID = $_GET['car_id'];
        $stmt = $pdo->prepare('SELECT * FROM Car WHERE CarID = :carID');
        $stmt->execute([':carID' => $carID]);
        $car = $stmt->fetch();

        $stmt = $pdo->query('SELECT * FROM Location');
        $locations = $stmt->fetchAll();
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <h1>Rent a Car</h1>
            <form action="rentals/rent_car_step2.php" method="post" class="car-form">
                <input type="hidden" name="car_id" value="<?php echo htmlspecialchars($car['CarID']); ?>">
                <div class="form-group">
                    <label for="car_model">Car Model:</label>
                    <input type="text" id="car_model" name="car_model" value="<?php echo htmlspecialchars($car['CarModel']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" readonly><?php echo htmlspecialchars($car['Description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="pickup_datetime">Pick-Up Date and Time:</label>
                    <input type="datetime-local" id="pickup_datetime" name="pickup_datetime" required>
                </div>
                <div class="form-group">
                    <label for="return_datetime">Return Date and Time:</label>
                    <input type="datetime-local" id="return_datetime" name="return_datetime" required>
                </div>
                <div class="form-group">
                    <label for="pickup_location">Pick-Up Location:</label>
                    <select id="pickup_location" name="pickup_location" required>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?php echo htmlspecialchars($location['LocationID']); ?>"><?php echo htmlspecialchars($location['Name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="return_location">Return Location:</label>
                    <select id="return_location" name="return_location" required>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?php echo htmlspecialchars($location['LocationID']); ?>"><?php echo htmlspecialchars($location['Name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="checkbox-container">
                    <label for="special_requirements">Special Requirements:</label>
                    <div class="checkbox-extra">
                        <input type="checkbox" id="insurance" name="insurance" value="yes">
                        <label for="insurance">Insurance (adds 10% to total cost)</label>
                    </div>
                    <div class="checkbox-extra">
                        <input type="checkbox" id="baby_seat" name="baby_seat" value="yes">
                        <label for="baby_seat">Baby Seat (adds 10% to total cost)</label>
                    </div>
                </div>
                <button type="submit" class="submit-button">Proceed to Next Step</button>
            </form>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
