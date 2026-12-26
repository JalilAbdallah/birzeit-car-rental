<?php
session_start();
include(__DIR__ . '/../includes/dp.php.inc');


function saveUserData($customerInfo, $eAccount) {
    $pdo = db_connect();

    do {
        $userId = rand(1000000000, 9999999999);
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM User WHERE UserID = :userId');
        $stmt->execute([':userId' => $userId]);
        $count = $stmt->fetchColumn();
    } while ($count > 0);

    $stmt = $pdo->prepare("INSERT INTO User (UserID, Name, Address, DateOfBirth, IDNumber, Email, Telephone, CreditCardNumber, CreditCardExpiry, CreditCardName, CreditCardBank, Username, Password) VALUES (:userId, :name, :address, :dob, :id_number, :email, :telephone, :credit_card_number, :credit_card_expiry, :credit_card_name, :credit_card_bank, :username, :password)");

    try {
        $stmt->execute([
            ':userId' => $userId,
            ':name' => $customerInfo['name'],
            ':address' => $customerInfo['address'],
            ':dob' => $customerInfo['dob'],
            ':id_number' => $customerInfo['id_number'],
            ':email' => $customerInfo['email'],
            ':telephone' => $customerInfo['telephone'],
            ':credit_card_number' => $customerInfo['credit_card']['number'],
            ':credit_card_expiry' => $customerInfo['credit_card']['expiry'],
            ':credit_card_name' => $customerInfo['credit_card']['name'],
            ':credit_card_bank' => $customerInfo['credit_card']['bank'],
            ':username' => $eAccount['username'],
            ':password' => $eAccount['password']
        ]);

        return $userId;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <title>Register - Step 3</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST'):
        $userId = saveUserData($_SESSION['customer_info'], $_SESSION['e_account']);



        echo '<main class="main-content">';

        echo '<div class="about-container">
        <h1>Registration successful!</h1>
        <p>Your user ID is '. $userId .'</p>
        <br><a href="account/login.php">Go to Login</a>
        </div>

        <div class="building-container">
        <img src="assets/images/done-succ.png" alt="Agency Building">
        </div>';
        echo '</main>';




        session_destroy();
        
        ?>





        <?php else: ?>
        <main class="main-content">
            <div class="register-container">
                <h1>Confirm Your Information</h1>
                <p>Name: <?php echo $_SESSION['customer_info']['name']; ?></p>
                <p>Address: <?php echo $_SESSION['customer_info']['address']; ?></p>
                <p>Date of Birth: <?php echo $_SESSION['customer_info']['dob']; ?></p>
                <p>ID Number: <?php echo $_SESSION['customer_info']['id_number']; ?></p>
                <p>Email: <?php echo $_SESSION['customer_info']['email']; ?></p>
                <p>Telephone: <?php echo $_SESSION['customer_info']['telephone']; ?></p>
                <p>Credit Card Number: <?php echo $_SESSION['customer_info']['credit_card']['number']; ?></p>
                <p>Credit Card Expiry: <?php echo $_SESSION['customer_info']['credit_card']['expiry']; ?></p>
                <p>Credit Card Name: <?php echo $_SESSION['customer_info']['credit_card']['name']; ?></p>
                <p>Credit Card Bank: <?php echo $_SESSION['customer_info']['credit_card']['bank']; ?></p>
                <p>Username: <?php echo $_SESSION['e_account']['username']; ?></p>
                <form action="account/register_step3.php" method="POST">
                    <button type="submit">Confirm</button>
                </form>
            </div>
        </main>
        <?php endif ?>
    </div>

    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
