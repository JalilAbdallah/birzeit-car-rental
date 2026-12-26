<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <base href="../">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Search</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php
        include(__DIR__ . '/../includes/header.php');
        include(__DIR__ . '/../includes/dp.php.inc');
        $pdo = db_connect();

        $sort_column = isset($_COOKIE['sort']) ? $_COOKIE['sort'] : 'PricePerDay';
        $sort_order = isset($_COOKIE['order']) ? $_COOKIE['order'] : 'ASC';

        if ($_SERVER['REQUEST_METHOD'] == 'GET') {
            if (!isset($_SESSION['search_params']) || isset($_GET['search'])) {
                $_SESSION['search_params'] = [
                    'from_date' => $_GET['from_date'] ?? date('Y-m-d'),
                    'to_date' => $_GET['to_date'] ?? date('Y-m-d', strtotime('+3 days')),
                    'car_type' => $_GET['car_type'] ?? 'Sedan',
                    'location' => $_GET['location'] ?? 'Birzeit',
                    'min_price' => $_GET['min_price'] ?? 200,
                    'max_price' => $_GET['max_price'] ?? 1000,
                    'sort' => $_GET['sort'] ?? $sort_column,
                    'order' => $_GET['order'] ?? $sort_order
                ];
            } elseif (isset($_GET['sort'])) {
                $_SESSION['search_params']['sort'] = $_GET['sort'];
                $_SESSION['search_params']['order'] = isset($_GET['order']) ? $_GET['order'] : 'ASC';

                setcookie('sort', $_GET['sort'], time() + (86400 * 30));
                setcookie('order', $_GET['order'] ?? 'ASC', time() + (86400 * 30));
            }
        }

        $from_date = $_SESSION['search_params']['from_date'];
        $to_date = $_SESSION['search_params']['to_date'];
        $car_type = $_SESSION['search_params']['car_type'];
        $location = $_SESSION['search_params']['location'];
        $min_price = $_SESSION['search_params']['min_price'];
        $max_price = $_SESSION['search_params']['max_price'];
        $sort_column = $_SESSION['search_params']['sort'];
        $sort_order = $_SESSION['search_params']['order'];

        $sql = "SELECT * FROM Car 
                WHERE PricePerDay BETWEEN :min_price AND :max_price 
                AND CarType = :car_type 
                AND Status = 'Available'
                ORDER BY $sort_column $sort_order";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':min_price', $min_price);
        $stmt->bindValue(':max_price', $max_price);
        $stmt->bindValue(':car_type', $car_type);
        $stmt->execute();
        $cars = $stmt->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['filter'])) {
            if (isset($_POST['shortlist']) && !empty($_POST['shortlist'])) {
                $shortlist = $_POST['shortlist'];
                $inClause = '';
                foreach ($shortlist as $key => $car_id) {
                    if ($inClause != '') {
                        $inClause .= ', ';
                    }
                    $inClause .= ":car_id_$key";
                }
                        
                $sql = "SELECT * FROM Car WHERE CarID IN ($inClause)";
                $stmt = $pdo->prepare($sql);
        
                foreach ($shortlist as $key => $car_id) {
                    $stmt->bindValue(":car_id_$key", $car_id);
                }
        
                $stmt->execute();
                $cars = $stmt->fetchAll();
            } else {
                $cars = [];
            }
        }
    ?>

    <div class="wrapper">
        <?php include(__DIR__ . '/../includes/nav.html'); ?>

        <main class="main-content-page">
            <h1>Car Search</h1>
            <form method="GET" action="cars/search.php" class="car-form">
                <input type="hidden" name="search" value="1">
                <div class="form-group">
                    <label for="from_date">From Date:</label>
                    <input type="date" id="from_date" name="from_date" value="<?php echo $from_date; ?>">
                </div>
                <div class="form-group">
                    <label for="to_date">To Date:</label>
                    <input type="date" id="to_date" name="to_date" value="<?php echo $to_date; ?>">
                </div>
                <div class="form-group">
                    <label for="car_type">Car Type:</label>
                    <select id="car_type" name="car_type">
                        <option value="Sedan" <?php if($car_type == 'Sedan') echo 'selected'; ?>>Sedan</option>
                        <option value="Van" <?php if($car_type == 'Van') echo 'selected'; ?>>Van</option>
                        <option value="Mini-Van" <?php if($car_type == 'Mini-Van') echo 'selected'; ?>>Mini-Van</option>
                        <option value="State" <?php if($car_type == 'State') echo 'selected'; ?>>State</option>
                        <option value="SUV" <?php if($car_type == 'SUV') echo 'selected'; ?>>SUV</option>
                        <option value="Truck" <?php if($car_type == 'Truck') echo 'selected'; ?>>Truck</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="location">Pick-up Location:</label>
                    <input type="text" id="location" name="location" value="<?php echo $location; ?>">
                </div>
                <div class="form-group">
                    <label for="min_price">Min Price:</label>
                    <input type="number" id="min_price" name="min_price" value="<?php echo $min_price; ?>">
                </div>
                <div class="form-group">
                    <label for="max_price">Max Price:</label>
                    <input type="number" id="max_price" name="max_price" value="<?php echo $max_price; ?>">
                </div>
                <button type="submit">Search</button>
            </form>
            
            <?php
                if (!empty($cars)) {
                    echo '<form method="POST" action="cars/search.php" class="search-results">';
                    echo '<table>';
                    echo '<tr>
                            <th><button type="submit" name="filter">Show Checked</button></th>
                            <th><a href="cars/search.php?sort=PricePerDay&order=' . ($sort_order == 'ASC' ? 'DESC' : 'ASC') . '">Price Per Day</a></th>
                            <th><a href="cars/search.php?sort=CarType&order=' . ($sort_order == 'ASC' ? 'DESC' : 'ASC') . '">Car Type</a></th>
                            <th><a href="cars/search.php?sort=FuelType&order=' . ($sort_order == 'ASC' ? 'DESC' : 'ASC') . '">Fuel Type</a></th>
                            <th>Car Photo</th>
                            <th>Action</th>
                          </tr>';

                    foreach ($cars as $car) {
                        $found = glob(__DIR__ . '/../carsImages/car' . $car['CarID'] . 'img1.*');
                        $imagePath = $found ? 'carsImages/' . basename($found[0]) : 'no-image.png';
                        echo '<tr class="' . strtolower($car['FuelType']) . '">';
                        echo '<td><input type="checkbox" name="shortlist[]" value="' . $car['CarID'] . '"></td>';
                        echo '<td>' . $car['PricePerDay'] . '</td>';
                        echo '<td>' . $car['CarType'] . '</td>';
                        echo '<td>' . $car['FuelType'] . '</td>';
                        echo '<td><img src="' . $imagePath . '" alt="' . $car['CarModel'] . '" width="50"></td>';
                        echo '<td><a href="cars/car_details.php?car_id=' . $car['CarID'] . '" class="rent-button">Rent</a></td>';
                        echo '</tr>';
                    }

                    echo '</table>';
                    echo '</form>';
                } else {
                    echo '<p>No cars found matching your criteria.</p>';
                }
            ?>
        </main>
    </div>
    <?php include(__DIR__ . '/../includes/footer.html'); ?>
</body>
</html>
