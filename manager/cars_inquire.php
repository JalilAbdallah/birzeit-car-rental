<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars Inquire - Birzeit Car Rental Agency</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');

        $pdo = db_connect();
        $from_date = $_GET['from_date'] ?? '';
        $to_date = $_GET['to_date'] ?? '';
        $location = $_GET['location'] ?? '';
        $return_date = $_GET['return_date'] ?? '';
        $return_location = $_GET['return_location'] ?? '';
        $status = $_GET['status'] ?? '';

        $query = "SELECT c.CarID, c.CarType, c.CarModel, c.Description, c.FuelType, c.Status
                  FROM Car c
                  LEFT JOIN Rental r ON c.CarID = r.CarID
                  WHERE 1=1";
        
        if ($from_date && $to_date) {
            $query .= " AND c.Status = 'Available' AND (r.PickUpDateTime IS NULL OR r.ReturnDateTime < :from_date OR r.PickUpDateTime > :to_date)";
        }

        if ($location) {
            $query .= " AND (r.PickUpLocationID = (SELECT LocationID FROM Location WHERE Name = :location) OR r.PickUpLocationID IS NULL)";
        }

        if ($return_date) {
            $query .= " AND r.ReturnDateTime = :return_date";
        }

        if ($return_location) {
            $query .= " AND r.ReturnLocationID = (SELECT LocationID FROM Location WHERE Name = :return_location)";
        }

        if ($status) {
            $query .= " AND c.Status = :status";
        }

        $stmt = $pdo->prepare($query);

        if ($from_date && $to_date) {
            $stmt->bindParam(':from_date', $from_date);
            $stmt->bindParam(':to_date', $to_date);
        }

        if ($location) {
            $stmt->bindParam(':location', $location);
        }

        if ($return_date) {
            $stmt->bindParam(':return_date', $return_date);
        }

        if ($return_location) {
            $stmt->bindParam(':return_location', $return_location);
        }

        if ($status) {
            $stmt->bindParam(':status', $status);
        }

        $stmt->execute();
        $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);

        function findCarImage($carID) {
            $extensions = ['jpg', 'jpeg', 'png', 'gif'];
            foreach ($extensions as $ext) {
                $path = "carsImages/car{$carID}img1.{$ext}";
                if (file_exists(__DIR__ . '/../' . $path)) {
                    return $path;
                }
            }
            return 'carsImages/default.jpg';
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
            <h1>Cars Inquire</h1>
            <form method="GET" action="manager/cars_inquire.php" class="car-form">
                <div class="form-group">
                    <label for="from_date">From Date:</label>
                    <input type="date" id="from_date" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>">
                </div>
                <div class="form-group">
                    <label for="to_date">To Date:</label>
                    <input type="date" id="to_date" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>">
                </div>
                <div class="form-group">
                    <label for="location">Pick-up Location:</label>
                    <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>">
                </div>
                <div class="form-group">
                    <label for="return_date">Return Date:</label>
                    <input type="date" id="return_date" name="return_date" value="<?php echo htmlspecialchars($return_date); ?>">
                </div>
                <div class="form-group">
                    <label for="return_location">Return Location:</label>
                    <input type="text" id="return_location" name="return_location" value="<?php echo htmlspecialchars($return_location); ?>">
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status">
                        <option value="">Any</option>
                        <option value="Available" <?php if($status == 'Available') echo 'selected'; ?>>Available</option>
                        <option value="Rented" <?php if($status == 'Rented') echo 'selected'; ?>>Rented</option>
                        <option value="Returning" <?php if($status == 'Returning') echo 'selected'; ?>>Returning</option>
                        <option value="Damaged" <?php if($status == 'Damaged') echo 'selected'; ?>>Damaged</option>
                        <option value="InRepair" <?php if($status == 'InRepair') echo 'selected'; ?>>In Repair</option>
                    </select>
                </div>
                <button type="submit">Search</button>
            </form>
            
            <?php
                if (!empty($cars)) {
                    echo '<table class="search-results">';
                    echo '<thead>
                            <tr>
                                <th>Car ID</th>
                                <th>Car Type</th>
                                <th>Car Model</th>
                                <th>Description</th>
                                <th>Photo</th>
                                <th>Fuel Type</th>
                                <th>Status</th>
                            </tr>
                          </thead>
                          <tbody>';

                    foreach ($cars as $car) {
                        $imagePath = findCarImage($car['CarID']);
                        
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($car['CarID']) . '</td>';
                        echo '<td>' . htmlspecialchars($car['CarType']) . '</td>';
                        echo '<td>' . htmlspecialchars($car['CarModel']) . '</td>';
                        echo '<td>' . htmlspecialchars($car['Description']) . '</td>';
                        echo '<td><img src="' . htmlspecialchars($imagePath) . '" alt="' . htmlspecialchars($car['CarModel']) . '" width="50"></td>';
                        echo '<td>' . htmlspecialchars($car['FuelType']) . '</td>';
                        echo '<td>' . htmlspecialchars($car['Status']) . '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody></table>';
                } else {
                    echo '<p>No cars found matching your criteria.</p>';
                }
            ?>
        </main>
        <?php endif?>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
