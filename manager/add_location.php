<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a New Location - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');  

        $locationAdded = false;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pdo = db_connect();

            $name = $_POST['name'];
            $addressPropertyNumber = $_POST['address_property_number'];
            $addressStreetName = $_POST['address_street_name'];
            $city = $_POST['city'];
            $postalCode = $_POST['postal_code'];
            $country = $_POST['country'];
            $telephone = $_POST['telephone'];

            $stmt = $pdo->prepare('INSERT INTO Location (Name, AddressPropertyNumber, AddressStreetName, City, PostalCode, Country, Telephone) VALUES (:Name, :AddressPropertyNumber, :AddressStreetName, :City, :PostalCode, :Country, :Telephone)');
            if ($stmt->execute([
                ':Name' => $name,
                ':AddressPropertyNumber' => $addressPropertyNumber,
                ':AddressStreetName' => $addressStreetName,
                ':City' => $city,
                ':PostalCode' => $postalCode,
                ':Country' => $country,
                ':Telephone' => $telephone
            ])) {
                $locationAdded = true;
                $locationID = $pdo->lastInsertId();
            } else {
                echo '<p>Failed to add the location. Please try again.</p>';
            }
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
        <?php elseif ($locationAdded): ?>
            <main class="main-content">
                <div class="about-container">
                    <h1>Location Added Successfully</h1>
                    <p>Location ID: <?php echo $locationID; ?> has been added successfully!</p>
                </div>
            </main>
        <?php else: ?>
            <main class="main-content-page">
                <h1>Add a New Location</h1>
                <form action="manager/add_location.php" method="post" class="car-form">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="address_property_number">Property Number:</label>
                        <input type="text" id="address_property_number" name="address_property_number" required>
                    </div>

                    <div class="form-group">
                        <label for="address_street_name">Street Name:</label>
                        <input type="text" id="address_street_name" name="address_street_name" required>
                    </div>

                    <div class="form-group">
                        <label for="city">City:</label>
                        <input type="text" id="city" name="city" required>
                    </div>

                    <div class="form-group">
                        <label for="postal_code">Postal Code:</label>
                        <input type="text" id="postal_code" name="postal_code" required>
                    </div>

                    <div class="form-group">
                        <label for="country">Country:</label>
                        <input type="text" id="country" name="country" required>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Telephone:</label>
                        <input type="text" id="telephone" name="telephone" required>
                    </div>

                    <button type="submit">Add Location</button>
                </form>
            </main>
        <?php endif; ?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
