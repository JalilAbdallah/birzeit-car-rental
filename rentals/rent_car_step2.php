<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Rental - Birzeit Car Rental Agency</title>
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

        $carID = $_POST['car_id'];
        $stmt = $pdo->prepare('SELECT * FROM Car WHERE CarID = :carID');
        $stmt->execute([':carID' => $carID]);
        $car = $stmt->fetch();

        $stmt = $pdo->prepare('SELECT * FROM Location WHERE LocationID = :locationID');
        $stmt->execute([':locationID' => $_POST['pickup_location']]);
        $pickupLocation = $stmt->fetch();

        $stmt->execute([':locationID' => $_POST['return_location']]);
        $returnLocation = $stmt->fetch();


        $pickupDateTime = new DateTime($_POST['pickup_datetime']);
        $returnDateTime = new DateTime($_POST['return_datetime']);
        $interval = $pickupDateTime->diff($returnDateTime);
        $days = $interval->days;
        $totalAmount = $days * $car['PricePerDay'];

        $insurance = isset($_POST['insurance']);
        $babySeat = isset($_POST['baby_seat']);
        if ($insurance) {
            $totalAmount *= 1.10;  
        }
        if ($babySeat) {
            $totalAmount *= 1.10;  
        }

        $_SESSION['rental_details'] = [
            'car_id' => $carID,
            'pickup_datetime' => $_POST['pickup_datetime'],
            'return_datetime' => $_POST['return_datetime'],
            'pickup_location' => $_POST['pickup_location'],
            'return_location' => $_POST['return_location'],
            'insurance' => $insurance,
            'baby_seat' => $babySeat,
            'total_amount' => $totalAmount
        ];
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <h1>Confirm Rental</h1>
            <p>Please review the details below and confirm your rental.</p>
            <form action="rentals/rent_car_step3.php" method="post" class="car-form">
                <div class="form-group">
                    <label for="customer_id">Customer ID:</label>
                    <input type="text" id="customer_id" name="customer_id" value="<?php echo htmlspecialchars($user['UserID']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['Name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($user['Address']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="telephone">Telephone:</label>
                    <input type="text" id="telephone" name="telephone" value="<?php echo htmlspecialchars($user['Telephone']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="car_model">Car Model:</label>
                    <input type="text" id="car_model" name="car_model" value="<?php echo htmlspecialchars($car['CarModel']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="pickup_datetime">Pick-Up Date and Time:</label>
                    <input type="datetime-local" id="pickup_datetime" name="pickup_datetime" value="<?php echo htmlspecialchars($_SESSION['rental_details']['pickup_datetime']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="return_datetime">Return Date and Time:</label>
                    <input type="datetime-local" id="return_datetime" name="return_datetime" value="<?php echo htmlspecialchars($_SESSION['rental_details']['return_datetime']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="pickup_location">Pick-Up Location:</label>
                    <input type="text" id="pickup_location" name="pickup_location" value="<?php echo htmlspecialchars($pickupLocation['Name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="return_location">Return Location:</label>
                    <input type="text" id="return_location" name="return_location" value="<?php echo htmlspecialchars($returnLocation['Name']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="special_requirements">Special Requirements:</label>
                    <textarea id="special_requirements" name="special_requirements" readonly><?php
                        $requirements = [];
                        if ($_SESSION['rental_details']['insurance']) $requirements[] = 'Insurance';
                        if ($_SESSION['rental_details']['baby_seat']) $requirements[] = 'Baby Seat';
                        echo htmlspecialchars(implode(', ', $requirements));
                    ?></textarea>
                </div>
                <div class="form-group">
                    <label for="total_amount">Total Amount:</label>
                    <input type="text" id="total_amount" name="total_amount" value="<?php echo htmlspecialchars($_SESSION['rental_details']['total_amount']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="credit_card_number">Credit Card Number:</label>
                    <input type="text" id="credit_card_number" name="credit_card_number" value="<?php echo htmlspecialchars($user['CreditCardNumber']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="credit_card_expiry">Credit Card Expiry Date:</label>
                    <input type="date" id="credit_card_expiry" name="credit_card_expiry" value="<?php echo htmlspecialchars($user['CreditCardExpiry']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="credit_card_name">Credit Card Holder Name:</label>
                    <input type="text" id="credit_card_name" name="credit_card_name" value="<?php echo htmlspecialchars($user['CreditCardName']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="credit_card_bank">Credit Card Bank:</label>
                    <input type="text" id="credit_card_bank" name="credit_card_bank" value="<?php echo htmlspecialchars($user['CreditCardBank']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="contract_terms">I accept the contract terms and conditions:</label>
                    <input type="checkbox" id="contract_terms" name="contract_terms" required>
                </div>
                <div class="form-group">
                    <label for="confirmation_name">Enter your name to confirm:</label>
                    <input type="text" id="confirmation_name" name="confirmation_name" required>
                </div>
                <div class="form-group">
                    <label for="confirmation_date">Date:</label>
                    <input type="date" id="confirmation_date" name="confirmation_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <button type="submit">Confirm Rental</button>
            </form>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
