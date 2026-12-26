<?php
session_start();
include(__DIR__ . '/../includes/dp.php.inc');

function validateUser($username, $password) {
    $pdo = db_connect();

    $stmt = $pdo->prepare("SELECT UserID, Password, Name, IsManager FROM User WHERE Username = :username");
    $stmt->bindValue(':username', $username);
    $stmt->execute();

    $user = $stmt->fetch();

    if ($user && $password == $user['Password']) {
        return [
            'id' => $user['UserID'],
            'name' => $user['Name'],
            'isManager' => $user['IsManager']
        ];
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = validateUser($username, $password);
    if ($user) {
        $_SESSION['userid'] = $user['id'];
        $_SESSION['username'] = $username;
        $_SESSION['name'] = $user['name'];
        $_SESSION['isManager'] = $user['isManager'] == 1;
        header('Location: ../index.php'); 
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php include(__DIR__ . '/../includes/header.php'); ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content">
            <div class="login-container">
                <h1>LOGIN</h1>
                <?php if (!empty($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="account/login.php" method="POST" class="login-form">
                    <div class="input-container">
                        <label for="username">
                            <img src="assets/images/icons/man.png" alt="User Icon"> <!-- Replace with actual icon path -->
                            <input type="text" id="username" name="username" placeholder="Username" required>
                        </label>
                    </div>
                    <div class="input-container">
                        <label for="password">
                            <img src="assets/images/icons/password.png" alt="Lock Icon"> <!-- Replace with actual icon path -->
                            <input type="password" id="password" name="password" placeholder="Password" required>
                        </label>
                    </div>
                    <button type="submit">Login Now</button>
                </form>
            </div>
            <div class="animation-container">
                <img src="assets/images/car.png" alt="Car Image"> <!-- Add your animated content here -->
            </div>
        </main>
    </div>

    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
