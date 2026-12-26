<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['customer_info'] = [
        'name' => $_POST['name'],
        'address' => $_POST['address'],
        'dob' => $_POST['dob'],
        'id_number' => $_POST['id_number'],
        'email' => $_POST['email'],
        'telephone' => $_POST['telephone'],
        'credit_card' => [
            'number' => $_POST['cc_number'],
            'expiry' => $_POST['cc_expiry'],
            'name' => $_POST['cc_name'],
            'bank' => $_POST['cc_bank']
        ]
    ];
    header('Location: register_step2.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Step 1</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content">
            <div class="register-container">
                <h1>Register - Step 1</h1>
                <p>Fill in your details to create your account</p>
                <?php if (!empty($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="account/register.php" method="POST" class="register-form">
                    <div class="input-container">
                        <label for="name">
                            <input type="text" id="name" name="name" placeholder="Name" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="id_number">
                            <input type="text" id="id_number" name="id_number" placeholder="ID Number" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="dob">
                            <input type="date" id="dob" name="dob" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="telephone">
                            <input type="tel" id="telephone" name="telephone" placeholder="Telephone" required>
                        </label>
                    </div>
                    <div class="input-container full-width">
                        <label for="email">
                            <input type="email" id="email" name="email" placeholder="Email" required>
                        </label>
                    </div>
                    <div class="input-container full-width">
                        <label for="address">
                            <input type="text" id="address" name="address" placeholder="Address" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="cc_expiry">
                            <input type="text" id="cc_expiry" name="cc_expiry" placeholder="Credit Card Expiry" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="cc_number">
                            <input type="text" id="cc_number" name="cc_number" placeholder="Credit Card Number" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="cc_name">
                            <input type="text" id="cc_name" name="cc_name" placeholder="Credit Card Name" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="cc_bank">
                            <input type="text" id="cc_bank" name="cc_bank" placeholder="Credit Card Bank" required>
                        </label>
                    </div>
                    <button type="submit" class="full-width">Next</button>
                </form>
            </div>
            <div class="animation-container">
                <img src="assets/images/register-photo.png" alt="Register Photo">
            </div>
        </main>
    </div>

    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
