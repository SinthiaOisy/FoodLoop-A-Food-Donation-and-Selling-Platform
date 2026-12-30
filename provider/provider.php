
<?php

// Check login and provider role
$allowed_role = "provider";
include("../api/auth.php");

// Database connection
include("../api/db.php");

// Get logged-in provider ID
$provider_id = $_SESSION["userId"];

// Get foods added by this provider
$sql = "SELECT * FROM foods
        WHERE provider_id = ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, "i", $provider_id);
mysqli_stmt_execute($stmt);

$food_result = mysqli_stmt_get_result($stmt);

// Count total listings
$listing_count = mysqli_num_rows($food_result);


// Get requests for this provider's foods
$request_sql = "SELECT
                    requests.id AS request_id,
                    requests.quantity AS requested_quantity,
                    requests.status,
                    requests.request_date,
                    foods.name AS food_name,
                    foods.type,
                    foods.price,
                    users.name AS customer_name
                FROM requests
                INNER JOIN foods
                ON requests.food_id = foods.id
                INNER JOIN users
                ON requests.customer_id = users.id
                WHERE foods.provider_id = ?
                ORDER BY requests.id DESC";

$request_stmt = mysqli_prepare($connection, $request_sql);
mysqli_stmt_bind_param($request_stmt, "i", $provider_id);
mysqli_stmt_execute($request_stmt);

$request_result = mysqli_stmt_get_result($request_stmt);


// Count pending requests
$pending_sql = "SELECT COUNT(*) AS total
                FROM requests
                INNER JOIN foods
                ON requests.food_id = foods.id
                WHERE foods.provider_id = ?
                AND requests.status = 'pending'";

$pending_stmt = mysqli_prepare($connection, $pending_sql);
mysqli_stmt_bind_param($pending_stmt, "i", $provider_id);
mysqli_stmt_execute($pending_stmt);

$pending_result = mysqli_stmt_get_result($pending_stmt);
$pending_data = mysqli_fetch_assoc($pending_result);

$pending_count = $pending_data["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="provider.css">

    <title>FoodLoop - Provider Dashboard</title>
</head>

<body>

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
            <a class="ex1" href="provider.php">
                My Dashboard
            </a>
        </b>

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

                <a href="provider.php">My Dashboard</a>

                <a href="../api/logout.php">Log out</a>

            </div>

        </div>

    </nav>

</header>


<main>

    <div class="container">

        <h1>
            Hi <?php echo htmlspecialchars($_SESSION["userName"]); ?>
        </h1>

        <p id="notice" class="notice"></p>


        <!-- Dashboard Statistics -->

        <div class="stats">

            <div class="stat-card">

                <b id="listingCount">
                    <?php echo $listing_count; ?>
                </b>

                My listings

            </div>


            <div class="stat-card">

                <b id="pendingCount">
                    <?php echo $pending_count; ?>
                </b>

                Pending requests

            </div>

        </div>


        <!-- Requests and Orders -->

        <h2>Requests and orders</h2>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>Food</th>
                        <th>Customer</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>


                <tbody id="requestList">

                    <?php if (mysqli_num_rows($request_result) > 0) { ?>

                        <?php while ($request = mysqli_fetch_assoc($request_result)) { ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($request["food_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($request["customer_name"]); ?>
                                </td>

                                <td>
                                    <?php echo $request["requested_quantity"]; ?>
                                </td>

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

                                <td>
                                    <?php echo htmlspecialchars($request["request_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($request["status"]); ?>
                                </td>

                                <td>

                                    <?php if ($request["status"] == "pending") { ?>

                                        <form action="../api/update_request.php" method="POST">

                                            <input type="hidden"
                                                   name="request_id"
                                                   value="<?php echo $request["request_id"]; ?>">

                                            <button type="submit"
                                                    name="status"
                                                    value="accepted">
                                                Accept
                                            </button>

                                            <button type="submit"
                                                    name="status"
                                                    value="rejected">
                                                Reject
                                            </button>

                                        </form>

                                    <?php } else { ?>

                                        <span>No action</span>

                                    <?php } ?>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="empty">
                                No requests yet.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>


        <!-- My Listings -->

        <h2>My listings</h2>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>Food</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Qty left</th>
                        <th>Collect by</th>
                    </tr>
                </thead>


                <tbody id="foodList">

                    <?php if ($listing_count > 0) { ?>

                        <?php while ($food = mysqli_fetch_assoc($food_result)) { ?>

                            <tr>

                                <td>
                                    <?php
                                    echo htmlspecialchars($food["emoji"]) . " ";
                                    echo htmlspecialchars($food["name"]);
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if ($food["type"] == "free") {
                                        echo "Free donation";
                                    }
                                    else {
                                        echo "Discounted sale";
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php
                                    if ($food["type"] == "free") {
                                        echo "Free";
                                    }
                                    else {
                                        echo "৳" . number_format($food["price"], 2);
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php echo $food["quantity"]; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($food["collect_by"]); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="empty">
                                You have not added any food yet.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>


        <!-- Add New Food -->

        <h2>Add new food</h2>

        <div class="form-box">

            <form id="foodForm"
                  action="../api/save_food.php"
                  method="POST">

                <label for="fName">Food name</label>

                <input type="text"
                       id="fName"
                       name="name"
                       placeholder="e.g. Chicken Biryani Box"
                       required>


                <div class="two">

                    <div>

                        <label for="fCategory">Category</label>

                        <select id="fCategory" name="category" required>
                            <option>Bakery</option>
                            <option>Meals</option>
                            <option>Fruits</option>
                            <option>Snacks</option>
                            <option>Drinks</option>
                            <option>Other</option>
                        </select>

                    </div>


                    <div>

                        <label for="fType">Type</label>

                        <select id="fType" name="type" required>
                            <option value="free">Free donation</option>
                            <option value="sale">Discounted sale</option>
                        </select>

                    </div>

                </div>


                <div class="two">

                    <div id="priceGroup">

                        <label for="fPrice">
                            Sale price (৳ per portion)
                        </label>

                        <input type="number"
                               id="fPrice"
                               name="price"
                               min="0"
                               value="0">

                    </div>


                    <div>

                        <label for="fQty">Quantity</label>

                        <input type="number"
                               id="fQty"
                               name="quantity"
                               min="1"
                               value="5"
                               required>

                    </div>

                </div>


                <label for="fLocation">Pickup location</label>

                <input type="text"
                       id="fLocation"
                       name="location"
                       placeholder="Area, city (e.g. Gulshan 1, Dhaka)"
                       required>


                <label for="fDate">Collect by (date)</label>

                <input type="date"
                       id="fDate"
                       name="collect_by"
                       required>


                <p id="formMsg" class="form-msg"></p>


                <button type="submit" class="btn" id="saveBtn">
                    Publish food
                </button>

            </form>

        </div>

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
                <li><a href="../Home/home1.php">Home</a></li>
                <li><a href="../explore/explore.php">Explore food</a></li>
                <li><a href="../registration/registration.php">Become a provider</a></li>
                <li><a href="../Home/home1.php#how-it-works">How it works</a></li>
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

<script>
const userIcon = document.getElementById("userIcon");
const userDropdown = document.getElementById("userDropdown");

if (userIcon && userDropdown) {

    userIcon.addEventListener("click", function(event) {
        event.stopPropagation();
        userDropdown.classList.toggle("open");
    });

    document.addEventListener("click", function() {
        userDropdown.classList.remove("open");
    });

}
</script>

<script>
const foodType = document.getElementById("fType");
const foodPrice = document.getElementById("fPrice");

function updatePrice() {
    if (foodType.value === "free") {
        foodPrice.value = 0;
        foodPrice.min = 0;
        foodPrice.readOnly = true;
    } else {
        foodPrice.value = 50;
        foodPrice.min = 1;
        foodPrice.readOnly = false;
    }
}

foodType.addEventListener("change", updatePrice);

updatePrice();
</script>


</body>
</html>
