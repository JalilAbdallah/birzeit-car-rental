<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Rented Cars - Birzeit Car Rental Agency</title>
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

        $currentDateTime = new DateTime();

        $stmt = $pdo->prepare('SELECT r.RentalID, r.PickUpDateTime, r.ReturnDateTime, r.RentalStatus, c.CarType, c.CarModel, l1.Name AS PickUpLocation, l2.Name AS ReturnLocation
                               FROM Rental r
                               JOIN Car c ON r.CarID = c.CarID
                               JOIN Location l1 ON r.PickUpLocationID = l1.LocationID
                               JOIN Location l2 ON r.ReturnLocationID = l2.LocationID
                               WHERE r.UserID = :userID
                               ORDER BY r.PickUpDateTime DESC');
        $stmt->execute([':userID' => $userID]);
        $rentedCars = $stmt->fetchAll();

        foreach ($rentedCars as &$rental) {
            $pickUpDateTime = new DateTime($rental['PickUpDateTime']);
            $returnDateTime = new DateTime($rental['ReturnDateTime']);

            if ($currentDateTime < $pickUpDateTime) {
                $newStatus = 'Future';
            } elseif ($currentDateTime > $returnDateTime) {
                $newStatus = 'Past';
            } else {
                $newStatus = 'Current';
            }

            if ($rental['RentalStatus'] !== $newStatus) {
                $updateStmt = $pdo->prepare('UPDATE Rental SET RentalStatus = :newStatus WHERE RentalID = :rentalID');
                $updateStmt->execute([':newStatus' => $newStatus, ':rentalID' => $rental['RentalID']]);
                $rental['RentalStatus'] = $newStatus;
            }
        }
        unset($rental);

    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <h1>View Rented Cars</h1>
            <table class="rented-cars">
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Invoice Date</th>
                        <th>Car Type</th>
                        <th>Car Model</th>
                        <th>Pick-Up Date</th>
                        <th>Pick-Up Location</th>
                        <th>Return Date</th>
                        <th>Return Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rentedCars as $rental): ?>
                        <?php
                            $statusClass = '';
                            if ($rental['RentalStatus'] === 'Future') {
                                $statusClass = 'future';
                            } elseif ($rental['RentalStatus'] === 'Current') {
                                $statusClass = 'current';
                            } elseif ($rental['RentalStatus'] === 'Past') {
                                $statusClass = 'past';
                            }
                        ?>
                        <tr class="<?php echo $statusClass; ?>">
                            <td><?php echo $rental['RentalID']; ?></td>
                            <td><?php echo $rental['PickUpDateTime']; ?></td>
                            <td><?php echo $rental['CarType']; ?></td>
                            <td><?php echo $rental['CarModel']; ?></td>
                            <td><?php echo $rental['PickUpDateTime']; ?></td>
                            <td><?php echo $rental['PickUpLocation']; ?></td>
                            <td><?php echo $rental['ReturnDateTime']; ?></td>
                            <td><?php echo $rental['ReturnLocation']; ?></td>
                            <td><?php echo $rental['RentalStatus']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
