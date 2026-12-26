<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['e_account'] = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];
    header('Location: register_step3.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Step 2</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content">
            <div class="register-container">
                <h1>Register - Step 2</h1>
                <p>Create your account by providing a username and password</p>
                <?php if (!empty($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="account/register_step2.php" method="POST" class="register-form">
                    <div class="input-container">
                        <label for="username">
                            <input type="text" id="username" name="username" placeholder="Username" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="password">
                            <input type="password" id="password" name="password" placeholder="Password" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="confirm_password">
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <button type="submit">Next</button>
                    </div>

                </form>
            </div>
            <div class="animation-container">
                <img src="assets/images/register-photo.png" alt="Register Photo"> <!-- Add your animated content here -->
            </div>
        </main>
    </div>

    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
