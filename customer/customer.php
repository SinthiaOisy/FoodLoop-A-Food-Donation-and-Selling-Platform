
<?php

// Check login and customer role
$allowed_role = "customer";
include("../api/auth.php");

// Database connection
include("../api/db.php");

// Get logged-in customer ID
$customer_id = $_SESSION["userId"];

// Get customer's food requests
$sql = "SELECT
            requests.quantity AS requested_quantity,
            requests.status,
            requests.request_date,
            foods.name AS food_name,
            foods.location,
            foods.type,
            foods.price

        FROM requests

        INNER JOIN foods
        ON requests.food_id = foods.id

        WHERE requests.customer_id = ?

        ORDER BY requests.id DESC";

$stmt = mysqli_prepare($connection, $sql);

mysqli_stmt_bind_param($stmt, "i", $customer_id);

mysqli_stmt_execute($stmt);

$request_result = mysqli_stmt_get_result($stmt);

// Count total food requests
$request_count = mysqli_num_rows($request_result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="customer.css">

    <title>My Activity (Customer)</title>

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
                <a class="ex1" href="../explore/explore.php">
                    Explore Food
                </a>
            </b>

            <b>
                <a class="regbtn" id="logoutLink" href="../api/logout.php">
                    Log out
                </a>
            </b>

        </nav>

    </header>


    <!-- Main Content -->

    <main>

        <div class="container">

            <h1 id="greeting">

                Hi <?php echo htmlspecialchars($_SESSION["userName"]); ?>

            </h1>


            <!-- Dashboard Statistics -->

            <div class="stats">

                <div class="stat-card">

                    <b id="requestCount">
                        <?php echo $request_count; ?>
                    </b>

                    Food requests

                </div>

            </div>


            <!-- My Requests -->

            <h2>My requests</h2>

            <div class="table-box">

                <table>

                    <thead>

                        <tr>

                            <th>Food</th>

                            <th>Pickup</th>

                            <th>Qty</th>

                            <th>Total</th>

                            <th>Date</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody id="requestList">

                        <?php if ($request_count > 0) { ?>

                            <?php while ($request = mysqli_fetch_assoc($request_result)) { ?>

                                <tr>

                                    <!-- Food Name -->

                                    <td>

                                        <?php echo htmlspecialchars($request["food_name"]); ?>

                                    </td>


                                    <!-- Pickup Location -->

                                    <td>

                                        <?php echo htmlspecialchars($request["location"]); ?>

                                    </td>


                                    <!-- Quantity -->

                                    <td>

                                        <?php echo $request["requested_quantity"]; ?>

                                    </td>


                                    <!-- Total Price -->

                                    <td>

                                        <?php

                                        if ($request["type"] == "free") {

                                            echo "Free";

                                        }

                                        else {

                                            $total = $request["price"] * $request["requested_quantity"];

                                            echo "৳" . number_format($total, 2);

                                        }

                                        ?>

                                    </td>


                                    <!-- Request Date -->

                                    <td>

                                        <?php echo htmlspecialchars($request["request_date"]); ?>

                                    </td>


                                    <!-- Request Status -->

                                    <td>

                                        <?php echo htmlspecialchars($request["status"]); ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="6" class="empty">

                                    Nothing here yet.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>


            <!-- Find More Food -->

            <a class="btn" href="../explore/explore.php">

                Find more food

            </a>

        </div>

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
                        <a href="../explore/explore.php">Explore food</a>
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

</body>

</html>
