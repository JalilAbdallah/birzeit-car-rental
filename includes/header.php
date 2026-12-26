<header>
    <div class="header-content">
        <a href="index.php">
        <img src="assets/images/icons/rent.png" alt="Agency Logo" class="logo">
        </a>
        <h1>Birzeit Car Rental Agency</h1>
        <nav class="header-nav">
            <ul class="navigation">
                <li><a href="about-us.php" class="header-nav-link"><img src="assets/images/icons/info.png" alt="" class="nav-icon"> About Us</a></li>
                <li><a href="rentals/view_rented_cars.php" class="header-nav-link"><img src="assets/images/icons/shopping-basket.png" alt="" class="nav-icon"> Shopping Basket</a></li>
                <?php if (isset($_SESSION['username'])): ?>
                    <li>
                        <a href="account/profile.php" class="header-nav-link">
                            <img src="assets/images/icons/user.png" alt="" class="nav-icon">
                            <div class="user-info">
                                <span class="username-name"><?php echo $_SESSION['username']; ?></span>
                                <span class="username-name"><?php echo $_SESSION['name']; ?></span>
                            </div>
                        </a>
                    </li>
                    <li><a href="account/logout.php" class="header-nav-link"><img src="assets/images/icons/exit.png" alt="" class="nav-icon"> Logout</a></li>
                <?php else: ?>
                    <li><a href="account/login.php" class="header-nav-link"><img src="assets/images/icons/log-in.png" alt="" class="nav-icon"> Login</a></li>
                    <li><a href="account/register.php" class="header-nav-link"><img src="assets/images/icons/register.png" alt="" class="nav-icon"> Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
