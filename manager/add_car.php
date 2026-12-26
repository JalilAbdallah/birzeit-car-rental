<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a Car - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc'); 

        $carAdded = false;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pdo = db_connect();

            $carModel = $_POST['car_model'];
            $carMake = $_POST['car_make'];
            $carType = $_POST['car_type'];
            $registrationYear = $_POST['registration_year'];
            $description = $_POST['description'];
            $pricePerDay = $_POST['price_per_day'];
            $capacityPeople = $_POST['capacity_people'];
            $capacitySuitcases = $_POST['capacity_suitcases'];
            $color = $_POST['color'];
            $fuelType = $_POST['fuel_type'];
            $averageConsumption = $_POST['average_consumption'];
            $horsepower = $_POST['horsepower'];
            $length = $_POST['length'];
            $width = $_POST['width'];
            $gearType = $_POST['gear_type'];
            $plateNumber = $_POST['plate_number'];
            $conditions = $_POST['conditions'];

            $images = $_FILES['images'];

            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            $numImages = count($images['name']);
            if ($numImages < 3) {
                echo '<p>You must upload at least 3 images.</p>';
                exit();
            }

            for ($i = 0; $i < $numImages; $i++) {
                if (!in_array($images['type'][$i], $allowedTypes)) {
                    echo '<p>Invalid image type. Only JPEG, PNG, and JPG are allowed.</p>';
                    exit();
                }
            }

            $carID;
            do {
                $carID = rand(1000000000, 9999999999);
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM Car WHERE CarID = :CarID');
                $stmt->execute([':CarID' => $carID]);
                $count = $stmt->fetchColumn();
            } while ($count > 0);


            $uploadDir = 'carsImages/';

            $imagePaths = [];
            for ($i = 0; $i < $numImages; $i++) {
                $extension = pathinfo($images['name'][$i], PATHINFO_EXTENSION);
                $imagePath = $uploadDir . 'car' . $carID . 'img' . ($i + 1) . '.' . $extension;
                move_uploaded_file($images['tmp_name'][$i], __DIR__ . '/../' . $imagePath);
                $imagePaths[] = $imagePath;
            }

            $stmt = $pdo->prepare('INSERT INTO Car (CarID, CarModel, CarMake, CarType, RegistrationYear, Description, PricePerDay, CapacityPeople, CapacitySuitcases, Color, FuelType, AverageConsumption, Horsepower, Length, Width, GearType, PlateNumber, Conditions) VALUES (:CarID, :CarModel, :CarMake, :CarType, :RegistrationYear, :Description, :PricePerDay, :CapacityPeople, :CapacitySuitcases, :Color, :FuelType, :AverageConsumption, :Horsepower, :Length, :Width, :GearType, :PlateNumber, :Conditions)');
            if ($stmt->execute([
                ':CarID' => $carID,
                ':CarModel' => $carModel,
                ':CarMake' => $carMake,
                ':CarType' => $carType,
                ':RegistrationYear' => $registrationYear,
                ':Description' => $description,
                ':PricePerDay' => $pricePerDay,
                ':CapacityPeople' => $capacityPeople,
                ':CapacitySuitcases' => $capacitySuitcases,
                ':Color' => $color,
                ':FuelType' => $fuelType,
                ':AverageConsumption' => $averageConsumption,
                ':Horsepower' => $horsepower,
                ':Length' => $length,
                ':Width' => $width,
                ':GearType' => $gearType,
                ':PlateNumber' => $plateNumber,
                ':Conditions' => $conditions
            ])) {
                $carAdded = true;
            } else {
                echo '<p>Failed to add the car. Please try again.</p>';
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
        <?php elseif ($carAdded): ?>
            <main class="main-content">
                <div class="about-container">
                    <h1>Adding Operation has Done Successfully.</h1>
                    <p>Car with ID number : <?php echo $carID?> has been added successfully!</p>
                </div>

                <div class="building-container">
                    <img src="assets/images/adding-done.png" alt="Agency Building">
                </div>
            </main>
        <?php else: ?>
            <main class="main-content-page">
                <h1>Add a New Car</h1>
                <form action="manager/add_car.php" method="post" enctype="multipart/form-data" class="car-form">
                    <!-- Form fields remain unchanged -->
                    <div class="form-group">
                        <label for="car_model">Car Model:</label>
                        <input type="text" id="car_model" name="car_model" required>
                    </div>

                    <div class="form-group">
                        <label for="car_make">Car Make:</label>
                        <select id="car_make" name="car_make" required>
                            <option value="BMW">BMW</option>
                            <option value="VW">VW</option>
                            <option value="Volvo">Volvo</option>
                            <option value="Toyota">Toyota</option>
                            <option value="Honda">Honda</option>
                            <option value="Ford">Ford</option>
                            <option value="Chevrolet">Chevrolet</option>
                            <option value="Nissan">Nissan</option>
                            <option value="Hyundai">Hyundai</option>
                            <option value="Mercedes">Mercedes</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="car_type">Car Type:</label>
                        <select id="car_type" name="car_type" required>
                            <option value="Van">Van</option>
                            <option value="Mini-Van">Mini-Van</option>
                            <option value="State">State</option>
                            <option value="Sedan">Sedan</option>
                            <option value="SUV">SUV</option>
                            <option value="Truck">Truck</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="registration_year">Registration Year:</label>
                        <input type="number" id="registration_year" name="registration_year" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="price_per_day">Price Per Day:</label>
                        <input type="number" step="0.01" id="price_per_day" name="price_per_day" required>
                    </div>

                    <div class="form-group">
                        <label for="capacity_people">Capacity (People):</label>
                        <input type="number" id="capacity_people" name="capacity_people" required>
                    </div>

                    <div class="form-group">
                        <label for="capacity_suitcases">Capacity (Suitcases):</label>
                        <input type="number" id="capacity_suitcases" name="capacity_suitcases" required>
                    </div>

                    <div class="form-group">
                        <label for="color">Color:</label>
                        <input type="text" id="color" name="color" required>
                    </div>

                    <div class="form-group">
                        <label for="fuel_type">Fuel Type:</label>
                        <select id="fuel_type" name="fuel_type" required>
                            <option value="Petrol">Petrol</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Electric">Electric</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="average_consumption">Average Consumption (per 100km):</label>
                        <input type="number" step="0.01" id="average_consumption" name="average_consumption" required>
                    </div>

                    <div class="form-group">
                        <label for="horsepower">Horsepower:</label>
                        <input type="number" id="horsepower" name="horsepower" required>
                    </div>

                    <div class="form-group">
                        <label for="length">Length:</label>
                        <input type="number" step="0.01" id="length" name="length" required>
                    </div>

                    <div class="form-group">
                        <label for="width">Width:</label>
                        <input type="number" step="0.01" id="width" name="width" required>
                    </div>

                    <div class="form-group">
                        <label for="gear_type">Gear Type:</label>
                        <select id="gear_type" name="gear_type" required>
                            <option value="Manual">Manual</option>
                            <option value="Automatic">Automatic</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="plate_number">Plate Number:</label>
                        <input type="text" id="plate_number" name="plate_number" required>
                    </div>

                    <div class="form-group">
                        <label for="images">Images (Minimum 3):</label>
                        <input type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/jpg" multiple required>
                    </div>

                    <div class="form-group full-width">
                        <label for="conditions">Conditions/Restrictions:</label>
                        <textarea id="conditions" name="conditions"></textarea>
                    </div>

                    <button type="submit">Add Car</button>
                </form>
            </main>
        <?php endif; ?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
