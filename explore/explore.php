
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
include("../api/db.php");

// Check login status
$is_logged_in = isset($_SESSION["userId"]);

$user_role = $is_logged_in ? $_SESSION["userRole"] : "";


// Get available foods from database
$sql = "SELECT * FROM foods
        WHERE is_active = 1
        AND quantity > 0
        AND collect_by >= CURDATE()
        ORDER BY id DESC";

$result = mysqli_query($connection, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style3.css">

    <title>Explore Food</title>

</head>

<body>

    <!-- Header -->

    <header>

        <nav id="nav">

            <b>
                <a class="logo" href="../Home/home1.php">
                    FoodLoop
                </a>
            </b>

            <b>
                <a class="ex1" href="explore.php">
                    Explore Food
                </a>
            </b>


            <?php if (!$is_logged_in) { ?>

                <!-- Guest Links -->

                <b id="guestLinks">

                    <a class="ex1" href="../login/login1.php">
                        Log in
                    </a>

                    <a class="regbtn" href="../registration/registration.php">
                        Registration
                    </a>

                </b>

            <?php } else { ?>

                <!-- Dashboard Link -->

                <b id="dashLink">

                    <?php if ($user_role == "customer") { ?>

                        <a class="ex1" href="../customer/customer.php">
                            My Activity
                        </a>

                    <?php } elseif ($user_role == "provider") { ?>

                        <a class="ex1" href="../provider/provider.php">
                            My Dashboard
                        </a>

                    <?php } elseif ($user_role == "admin") { ?>

                        <a class="ex1" href="../admin/admin.php">
                            My Dashboard
                        </a>

                    <?php } ?>

                </b>


                <!-- User Menu -->

                <div id="userMenu">

                    <button type="button"
                            id="userIcon"
                            class="user-icon"
                            aria-label="Account menu">

                        <svg viewBox="0 0 24 24">

                            <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10zm0 2c-4.4 0-8 2.2-8 5v3h16v-3c0-2.8-3.6-5-8-5z"/>

                        </svg>

                    </button>


                    <div id="userDropdown" class="user-dropdown">

                        <p class="user-name">

                            <?php echo htmlspecialchars($_SESSION["userName"]); ?>

                        </p>

                        <?php if ($user_role == "customer") { ?>

                            <a href="../customer/customer.php">
                                My Activity
                            </a>

                        <?php } elseif ($user_role == "provider") { ?>

                            <a href="../provider/provider.php">
                                My Dashboard
                            </a>

                        <?php } elseif ($user_role == "admin") { ?>

                            <a href="../admin/admin.php">
                                My Dashboard
                            </a>

                        <?php } ?>

                        <a href="../api/logout.php">
                            Log out
                        </a>

                    </div>

                </div>

            <?php } ?>

        </nav>

    </header>


    <!-- Main Content -->

    <main class="section">

        <h1>Explore food</h1>

        <p class="muted">
            Find free and discounted surplus food near you. Pickup only.
        </p>


        <!-- Search and Filters -->

        <div class="filter-bar">

            <input type="search"
                   id="search"
                   placeholder="Search by food name..."
                   aria-label="Search food">


            <select id="category" aria-label="Category">

                <option value="">All categories</option>

                <option>Bakery</option>

                <option>Meals</option>

                <option>Fruits</option>

                <option>Snacks</option>

                <option>Drinks</option>

                <option>Other</option>

            </select>


            <select id="type" aria-label="Free or sale">

                <option value="">Free and sale</option>

                <option value="free">Free only</option>

                <option value="sale">For sale only</option>

            </select>


            <button type="button"
                    class="btn btn-outline"
                    id="clear">

                Clear

            </button>

        </div>


        <p class="muted" id="count"></p>


        <!-- Food Cards -->

        <div class="food-grid" id="foodGrid">

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($food = mysqli_fetch_assoc($result)) { ?>

                    <article class="food-card"

                        data-name="<?php echo htmlspecialchars($food["name"], ENT_QUOTES); ?>"

                        data-location="<?php echo htmlspecialchars($food["location"], ENT_QUOTES); ?>"

                        data-category="<?php echo htmlspecialchars($food["category"], ENT_QUOTES); ?>"

                        data-type="<?php echo htmlspecialchars($food["type"], ENT_QUOTES); ?>">

                        <div class="food-pic <?php echo $food["type"] == "sale" ? "sale" : ""; ?>">

                            <?php echo htmlspecialchars($food["emoji"]); ?>

                        </div>


                        <div class="food-body">

                            <span class="tag <?php echo $food["type"] == "sale" ? "tag-sale" : "tag-free"; ?>">

                                <?php echo $food["type"] == "sale" ? "FOR SALE" : "FREE"; ?>

                            </span>


                            <h3>
                                <?php echo htmlspecialchars($food["name"]); ?>
                            </h3>


                            <p class="muted">

                                <?php echo htmlspecialchars($food["location"]); ?>

                            </p>


                            <p class="price">

                                <strong>

                                    <?php

                                    if ($food["type"] == "free") {

                                        echo "Free";

                                    } else {

                                        echo "৳" . number_format($food["price"], 2);

                                    }

                                    ?>

                                </strong>

                            </p>


                            <p class="muted">

                                <?php echo $food["quantity"]; ?> left

                                · Collect by

                                <?php echo htmlspecialchars($food["collect_by"]); ?>

                            </p>


                            <?php if ($is_logged_in && $user_role == "customer") { ?>

                                <!-- Customer Request Form -->

                                <form action="../api/create_request.php"
                                      method="POST">

                                    <label>Quantity</label>

                                    <input type="number"
                                           name="quantity"
                                           min="1"
                                           max="<?php echo $food["quantity"]; ?>"
                                           value="1"
                                           required>


                                    <input type="hidden"
                                           name="food_id"
                                           value="<?php echo $food["id"]; ?>">


                                    <button type="submit" class="btn btn-small">

                                        <?php echo $food["type"] == "sale" ? "Order now" : "Request food"; ?>

                                    </button>

                                </form>

                            <?php } elseif (!$is_logged_in) { ?>

                                <a href="../login/login1.php"
                                   class="btn btn-small">

                                    Log in to request

                                </a>

                            <?php } else { ?>

                                <p class="muted">
                                    Only customer accounts can request food.
                                </p>

                            <?php } ?>

                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p class="empty">
                    No food available right now.
                </p>

            <?php } ?>

        </div>


        <p id="empty" class="empty" hidden>
            No food matches your search. Try clearing a filter.
        </p>

    </main>


    <!-- Footer -->

    <footer class="site-footer">

        <div class="footer-grid">

            <div class="footer">

                <h3>🌿 FoodLoop</h3>

                <p>
                    Reducing food waste and helping people in need
                    across Bangladesh, one meal at a time.
                </p>

            </div>


            <div class="footer">

                <h4>Quick links</h4>

                <ul>

                    <li>
                        <a href="../Home/home1.php">Home</a>
                    </li>

                    <li>
                        <a href="explore.php">Explore food</a>
                    </li>

                    <li>
                        <a href="../registration/registration.php">
                            Become a provider
                        </a>
                    </li>

                    <li>
                        <a href="../Home/home1.php#how-it-works">
                            How it works
                        </a>
                    </li>

                </ul>

            </div>


            <div class="footer">

                <h4>Help</h4>

                <ul>

                    <li><a href="#">About us</a></li>

                    <li><a href="#">Food safety guidelines</a></li>

                    <li><a href="#">Privacy policy</a></li>

                    <li><a href="#">Terms of use</a></li>

                </ul>

            </div>


            <div class="footer">

                <h4>Contact</h4>

                <p>
                    📍 Dhaka, Bangladesh<br>
                    ✉️ hello@foodloop.com<br>
                    📞 +880 1XXX-XXXXXX
                </p>

            </div>

        </div>


        <p class="footer-bottom">
            © 2026 FoodLoop. Share food, reduce waste.
        </p>

    </footer>


    <script src="exploreJS.js"></script>
    <script src="userJS.js"></script>

</body>

</html>
