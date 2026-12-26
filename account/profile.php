<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View/Update Profile - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc'); 

        if (!isset($_SESSION['username'])) {
            header('Location: login.php');
            exit();
        }

        $pdo = db_connect();
        $username = $_SESSION['username'];
        $profileUpdated = false;

        $stmt = $pdo->prepare('SELECT * FROM User WHERE Username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $address = $_POST['address'];
            $dateOfBirth = $_POST['date_of_birth'];
            $idNumber = $_POST['id_number'];
            $email = $_POST['email'];
            $telephone = $_POST['telephone'];
            $creditCardNumber = $_POST['credit_card_number'];
            $creditCardExpiry = $_POST['credit_card_expiry'];
            $creditCardName = $_POST['credit_card_name'];
            $creditCardBank = $_POST['credit_card_bank'];

            $stmt = $pdo->prepare('UPDATE User SET Name = :name, Address = :address, DateOfBirth = :dateOfBirth, IDNumber = :idNumber, Email = :email, Telephone = :telephone, CreditCardNumber = :creditCardNumber, CreditCardExpiry = :creditCardExpiry, CreditCardName = :creditCardName, CreditCardBank = :creditCardBank WHERE Username = :username');
            $stmt->execute([
                ':name' => $name,
                ':address' => $address,
                ':dateOfBirth' => $dateOfBirth,
                ':idNumber' => $idNumber,
                ':email' => $email,
                ':telephone' => $telephone,
                ':creditCardNumber' => $creditCardNumber,
                ':creditCardExpiry' => $creditCardExpiry,
                ':creditCardName' => $creditCardName,
                ':creditCardBank' => $creditCardBank,
                ':username' => $username
            ]);
                $profileUpdated = true;

                $stmt = $pdo->prepare('SELECT * FROM User WHERE Username = :username');
                $stmt->execute([':username' => $username]);
                $user = $stmt->fetch();
        
            }
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <h1>View/Update Profile</h1>
            <?php if ($profileUpdated): ?>
                <p class="success">Profile updated successfully!</p>
            <?php endif; ?>
            <form action="account/profile.php" method="post" class="car-form">
                <div class="form-group">
                    <label for="user_id">User ID:</label>
                    <input type="text" id="user_id" name="user_id" value="<?php echo $user['UserID']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo $user['Username']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo $user['Name']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="<?php echo $user['Address']; ?>">
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth:</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo $user['DateOfBirth']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="id_number">ID Number:</label>
                    <input type="text" id="id_number" name="id_number" value="<?php echo $user['IDNumber']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo $user['Email']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="telephone">Telephone:</label>
                    <input type="text" id="telephone" name="telephone" value="<?php echo $user['Telephone']; ?>">
                </div>

                <div class="form-group">
                    <label for="credit_card_number">Credit Card Number:</label>
                    <input type="text" id="credit_card_number" name="credit_card_number" value="<?php echo $user['CreditCardNumber']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="credit_card_expiry">Credit Card Expiry Date:</label>
                    <input type="date" id="credit_card_expiry" name="credit_card_expiry" value="<?php echo $user['CreditCardExpiry']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="credit_card_name">Credit Card Holder Name:</label>
                    <input type="text" id="credit_card_name" name="credit_card_name" value="<?php echo $user['CreditCardName']; ?>" required>
                </div>

                <div class="form-group">
                    <label for="credit_card_bank">Credit Card Bank:</label>
                    <input type="text" id="credit_card_bank" name="credit_card_bank" value="<?php echo $user['CreditCardBank']; ?>" required>
                </div>

                <button type="submit">Update Profile</button>
            </form>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
