<?php
session_start();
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rentalDetails = $_SESSION['rental_details'];


    $invoiceID;
    do {
        $invoiceID = rand(1000000000, 9999999999);
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM Rental WHERE RentalID = :RentalID');
        $stmt->execute([':RentalID' => $invoiceID]);
        $count = $stmt->fetchColumn();
    } while ($count > 0);


    $currentDate = new DateTime();
    $pickupDate = new DateTime($rentalDetails['pickup_datetime']);
    $returnDate = new DateTime($rentalDetails['return_datetime']);
    
    if ($pickupDate > $currentDate) {
        $rentalStatus = 'Future';
    } elseif ($returnDate < $currentDate) {
        $rentalStatus = 'Past';
    } else {
        $rentalStatus = 'Current';
    }

    $stmt = $pdo->prepare('INSERT INTO Rental (RentalID, UserID, CarID, PickUpDateTime, ReturnDateTime, PickUpLocationID, ReturnLocationID, Insurance, BabySeat, TotalAmount, PaymentStatus, RentalStatus) VALUES (:RentalID, :UserID, :CarID, :PickUpDateTime, :ReturnDateTime, :PickUpLocationID, :ReturnLocationID, :Insurance, :BabySeat, :TotalAmount, :PaymentStatus, :RentalStatus)');
    $stmt->execute([
        ':RentalID' => $invoiceID,
        ':UserID' => $user['UserID'],
        ':CarID' => $rentalDetails['car_id'],
        ':PickUpDateTime' => $rentalDetails['pickup_datetime'],
        ':ReturnDateTime' => $rentalDetails['return_datetime'],
        ':PickUpLocationID' => $rentalDetails['pickup_location'],
        ':ReturnLocationID' => $rentalDetails['return_location'],
        ':Insurance' => $rentalDetails['insurance'],
        ':BabySeat' => $rentalDetails['baby_seat'],
        ':TotalAmount' => $rentalDetails['total_amount'],
        ':PaymentStatus' => 'Completed',
        ':RentalStatus' => $rentalStatus
    ]);

    $stmt = $pdo->prepare('UPDATE Car SET Status = :Status WHERE CarID = :CarID');
    $stmt->execute([':Status' => 'Rented', ':CarID' => $rentalDetails['car_id']]);

    $confirmationMessage = "Thank you! Your car has been successfully rented. Your Rental ID is " . $invoiceID . ".";
    unset($_SESSION['rental_details']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Confirmation - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content">
            <h1>Rental Confirmation</h1>
            <p><?php echo $confirmationMessage; ?></p>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
