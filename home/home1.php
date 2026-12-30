
<?php
session_start();

include("../api/db.php");

// Login information
$is_logged_in = isset($_SESSION["userId"]);
$user_role = $_SESSION["userRole"] ?? "";
$user_name = $_SESSION["userName"] ?? "";

// Dashboard link according to role
$dashboard_link = "";

if ($user_role == "customer") {
    $dashboard_link = "../customer/customer.php";
}
elseif ($user_role == "provider") {
    $dashboard_link = "../provider/provider.php";
}
elseif ($user_role == "admin") {
    $dashboard_link = "../admin/admin.php";
}

// Get free foods
$free_sql = "SELECT * FROM foods
             WHERE type = 'free'
             AND is_active = 1
             AND quantity > 0
             AND collect_by >= CURDATE()
             ORDER BY id DESC
             LIMIT 3";

$free_result = mysqli_query($connection, $free_sql);

// Get discounted foods
$sale_sql = "SELECT * FROM foods
             WHERE type = 'sale'
             AND is_active = 1
             AND quantity > 0
             AND collect_by >= CURDATE()
             ORDER BY id DESC
             LIMIT 3";

$sale_result = mysqli_query($connection, $sale_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <title>FoodLoop</title>
</head>

<body>

<header>
    <nav id="nav">

        <b><a class="logo" href="home1.php">FoodLoop</a></b>

        <b><a class="ex1" href="../explore/explore.php">Explore Food</a></b>

        <?php if ($is_logged_in) { ?>

            <b><a class="ex1" href="<?php echo $dashboard_link; ?>">
                Dashboard
            </a></b>

            <b><a class="ex1" href="../api/logout.php">
                Log out
            </a></b>

        <?php } else { ?>

            <b><a class="ex1" href="../login/login1.php">Log in</a></b>

            <b><a class="regbtn" href="../registration/registration.php">
                Registration
            </a></b>

        <?php } ?>

    </nav>
</header>

<main>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-text">

            <h1>Good food shouldn't go to waste.</h1>

            <p>
                FoodLoop connects restaurants, bakeries and homes in
                Bangladesh with people who can use their surplus food,
                free or at a lower price.
            </p>

            <div class="hero-buttons">

                <a href="../explore/explore.php" class="btn">
                    Find food
                </a>

                <?php if ($user_role == "provider") { ?>

                    <a href="../provider/provider.php" class="btn btn-outline">
                        Share surplus food
                    </a>

                <?php } else { ?>

                    <a href="../login/login1.php" class="btn btn-outline">
                        Share surplus food
                    </a>

                <?php } ?>

            </div>

        </div>

        <div class="hero-emoji" aria-hidden="true">
            <span>🥐</span>
            <span>🍛</span>
            <span>🍎</span>
            <span>🍪</span>
            <span>🥤</span>
            <span>🍱</span>
        </div>

    </section>


    <!-- Free Food Section -->
    <section class="section">

        <div class="section-head">

            <h2>Free food</h2>

            <a href="../explore/explore.php?type=free">
                See all →
            </a>

        </div>

        <div class="food-grid" id="free-food">

            <?php if ($free_result && mysqli_num_rows($free_result) > 0) { ?>

                <?php while ($food = mysqli_fetch_assoc($free_result)) { ?>

                    <article class="food-card">

                        <div class="food-pic">
                            <?php echo htmlspecialchars($food["emoji"]); ?>
                        </div>

                        <div class="food-body">

                            <span class="tag tag-free">FREE</span>

                            <h3>
                                <?php echo htmlspecialchars($food["name"]); ?>
                            </h3>

                            <p class="muted">
                                <?php echo htmlspecialchars($food["location"]); ?>
                            </p>

                            <p class="muted">
                                <?php echo (int)$food["quantity"]; ?> left
                                · Collect by
                                <?php echo htmlspecialchars($food["collect_by"]); ?>
                            </p>

                            <a href="../explore/explore.php?type=free"
                               class="btn btn-small">
                                Explore food
                            </a>

                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>No free food available right now.</p>

            <?php } ?>

        </div>

    </section>


    <!-- Discounted Food Section -->
    <section class="section">

        <div class="section-head">

            <h2>Discounted food</h2>

            <a href="../explore/explore.php?type=sale">
                See all →
            </a>

        </div>

        <div class="food-grid" id="sale-food">

            <?php if ($sale_result && mysqli_num_rows($sale_result) > 0) { ?>

                <?php while ($food = mysqli_fetch_assoc($sale_result)) { ?>

                    <article class="food-card">

                        <div class="food-pic sale">
                            <?php echo htmlspecialchars($food["emoji"]); ?>
                        </div>

                        <div class="food-body">

                            <span class="tag tag-sale">FOR SALE</span>

                            <h3>
                                <?php echo htmlspecialchars($food["name"]); ?>
                            </h3>

                            <p class="muted">
                                <?php echo htmlspecialchars($food["location"]); ?>
                            </p>

                            <p class="price">
                                <strong>
                                    ৳<?php echo number_format((float)$food["price"], 2); ?>
                                </strong>
                            </p>

                            <p class="muted">
                                <?php echo (int)$food["quantity"]; ?> left
                                · Collect by
                                <?php echo htmlspecialchars($food["collect_by"]); ?>
                            </p>

                            <a href="../explore/explore.php?type=sale"
                               class="btn btn-small">
                                Explore food
                            </a>

                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>No discounted food available right now.</p>

            <?php } ?>

        </div>

    </section>


    <!-- How it Works -->
    <section class="section" id="how-it-works">

        <h2>How it works</h2>

        <div class="steps">

            <div class="step">
                <strong>1. Providers list</strong>
                <p>Add surplus food as a free donation or a discounted sale.</p>
            </div>

            <div class="step">
                <strong>2. You browse</strong>
                <p>Search by name, category, or free vs. sale.</p>
            </div>

            <div class="step">
                <strong>3. Request or order</strong>
                <p>The provider accepts or rejects your request.</p>
            </div>

            <div class="step">
                <strong>4. Pick up</strong>
                <p>Collect the food from the pickup location before the deadline.</p>
            </div>

        </div>

    </section>


    <!-- Call to Action -->
    <section class="cta">

        <h2>Have extra food today?</h2>

        <p>List it in under a minute and help someone nearby.</p>

        <?php if ($user_role == "provider") { ?>

            <a href="../provider/provider.php" class="btn">
                Go to Provider Dashboard
            </a>

        <?php } else { ?>

            <a href="../registration/registration.php" class="btn">
                Join as a provider
            </a>

        <?php } ?>

    </section>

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
                <li><a href="home1.php">Home</a></li>
                <li><a href="../explore/explore.php">Explore food</a></li>
                <li><a href="../registration/registration.php">Become a provider</a></li>
                <li><a href="home1.php#how-it-works">How it works</a></li>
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

</body>
</html>
