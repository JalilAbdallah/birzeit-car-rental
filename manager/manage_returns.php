<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Car Returns - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');

        $pdo = db_connect();

        $stmt = $pdo->prepare('
        SELECT r.RentalID, u.Name AS CustomerName, c.CarMake, c.CarType, c.CarModel, r.PickUpDateTime, r.ReturnDateTime, pl.Name AS PickUpLocation, rl.Name AS ReturnLocation
        FROM Rental r
        JOIN User u ON r.UserID = u.UserID
        JOIN Car c ON r.CarID = c.CarID
        JOIN Location pl ON r.PickUpLocationID = pl.LocationID
        JOIN Location rl ON r.ReturnLocationID = rl.LocationID
        WHERE c.Status = "Returning"
    ');
        $stmt->execute();
        $returningRentals = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['rental_id'])) {
            $rentalID = $_POST['rental_id'];
            $newStatus = $_POST['car_status'];
            $newLocation = $_POST['pickup_location'];

            $stmt = $pdo->prepare('UPDATE Car SET Status = :newStatus WHERE CarID = (SELECT CarID FROM Rental WHERE RentalID = :rentalID)');
            $stmt->execute([':newStatus' => $newStatus, ':rentalID' => $rentalID]);

            $stmt = $pdo->prepare('UPDATE Rental SET RentalStatus = "Past" WHERE RentalID = :rentalID');
            $stmt->execute([':rentalID' => $rentalID]);

            if ($newLocation) {
                $stmt = $pdo->prepare('UPDATE Rental SET PickUpLocationID = (SELECT LocationID FROM Location WHERE Name = :newLocation) WHERE RentalID = :rentalID');
                $stmt->execute([':newLocation' => $newLocation, ':rentalID' => $rentalID]);
            }

            echo '<p>Car return process completed. The car status has been updated to "' . htmlspecialchars($newStatus) . '".</p>';
        }
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>
        <?php if (!isset($_SESSION['isManager']) || $_SESSION['isManager'] != 1): ?>
            <main class="main-content">
                <div class="about-container">
                    <h1>Wrong Way!</h1>
                    <p>You do not have permission to access this page.</p>
                </div>

                <div class="building-container">
                    <img src="assets/images/restriction.png" alt="Agency Building">
                </div>
            </main>        
        <?php else:?>

        <main class="main-content-page">
            <h1>Manage Car Returns</h1>
            <form method="POST" action="manager/manage_returns.php">
                <table class="return-cars">
                    <thead>
                        <tr>
                            <th>Rental ID</th>
                            <th>Customer Name</th>
                            <th>Car Make</th>
                            <th>Car Type</th>
                            <th>Car Model</th>
                            <th>Pick-Up Date</th>
                            <th>Return Date</th>
                            <th>Return Location</th>
                            <th>New Status</th>
                            <th>New Pickup Location</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($returningRentals as $rental): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rental['RentalID']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CustomerName']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarMake']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarType']); ?></td>
                                <td><?php echo htmlspecialchars($rental['CarModel']); ?></td>
                                <td><?php echo htmlspecialchars($rental['PickUpDateTime']); ?></td>
                                <td><?php echo htmlspecialchars($rental['ReturnDateTime']); ?></td>
                                <td><?php echo htmlspecialchars($rental['ReturnLocation']); ?></td>
                                <td>
                                    <select name="car_status">
                                        <option value="Available">Available</option>
                                        <option value="Damaged">Damaged</option>
                                        <option value="InRepair">In Repair</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="pickup_location" placeholder="New Pickup Location">
                                </td>
                                <td>
                                    <button type="submit" name="rental_id" value="<?php echo htmlspecialchars($rental['RentalID']); ?>">Complete Return</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </main>
        <?php endif?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
