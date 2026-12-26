<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return a Car - Birzeit Car Rental Agency</title>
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
        $userID = $_SESSION['userid'];

        $stmt = $pdo->prepare('SELECT r.RentalID, c.CarMake, c.CarType, c.CarModel, r.PickUpDateTime, r.ReturnDateTime, l.Name AS ReturnLocation
                               FROM Rental r
                               JOIN Car c ON r.CarID = c.CarID
                               JOIN Location l ON r.ReturnLocationID = l.LocationID
                               WHERE r.UserID = :userID AND r.RentalStatus = "Current"');
        $stmt->execute([':userID' => $userID]);
        $activeRentals = $stmt->fetchAll();

    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rental_id'])): 
            $rentalID = $_POST['rental_id'];

            $currentDateTime = new DateTime();
            $currentDateTimeFormatted = $currentDateTime->format('Y-m-d H:i:s');

            $stmt = $pdo->prepare('UPDATE Rental SET RentalStatus = "Past", ReturnDateTime = :currentDateTime WHERE RentalID = :rentalID');
            $stmt->execute([':currentDateTime' => $currentDateTimeFormatted, ':rentalID' => $rentalID]);

            $stmt = $pdo->prepare('UPDATE Car SET Status = "Returning" WHERE CarID = (SELECT CarID FROM Rental WHERE RentalID = :rentalID)');
            $stmt->execute([':rentalID' => $rentalID]);
           
            ?>

            <main class="main-content">
                <div class="about-container">
                    <h1>Returning Process Completed</h1>
                    <p>The car has been successfully returned. The return date has been updated to the current date and time.</p>
                </div>

                <div class="building-container">
                    <img src="assets/images/done-succ.png" alt="Return Completed">
                </div>
            </main>        
        <?php else: ?>
        <main class="main-content-page">
            <h1>Return a Car</h1>
            <form method="POST" action="rentals/return_car.php">
                <table class="return-cars">
                    <thead>
                        <tr>
                            <th>Car Reference</th>
                            <th>Car Make</th>
                            <th>Car Type</th>
                            <th>Car Model</th>
                            <th>Pick-Up Date</th>
                            <th>Return Date</th>
                            <th>Return Location</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeRentals as $rental): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rental['RentalID']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarMake']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarType']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarModel']); ?></td>
                                <td><?php echo htmlspecialchars($rental['PickUpDateTime']); ?></td>
                                <td><?php echo htmlspecialchars($rental['ReturnDateTime']); ?></td>
                                <td><?php echo htmlspecialchars($rental['ReturnLocation']); ?></td>
                                <td>
                                    <button type="submit" name="rental_id" value="<?php echo htmlspecialchars($rental['RentalID']); ?>">Return</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </main>
        <?php endif; ?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
