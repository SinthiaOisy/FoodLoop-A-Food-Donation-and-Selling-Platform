
<?php

// Check admin login
$allowed_role = "admin";
include("../api/auth.php");

// Database connection
include("../api/db.php");

// Get statistics
$user_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total FROM users WHERE role != 'admin'"
))["total"];

$provider_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'provider'"
))["total"];

$customer_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'"
))["total"];

$listing_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total FROM foods WHERE is_active = 1"
))["total"];

$donation_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total
     FROM requests
     INNER JOIN foods ON requests.food_id = foods.id
     WHERE requests.status = 'completed'
     AND foods.type = 'free'"
))["total"];

$sales_count = mysqli_fetch_assoc(mysqli_query(
    $connection,
    "SELECT COUNT(*) AS total
     FROM requests
     INNER JOIN foods ON requests.food_id = foods.id
     WHERE requests.status = 'completed'
     AND foods.type = 'sale'"
))["total"];

// Get all users except admin
$users = mysqli_query(
    $connection,
    "SELECT * FROM users
     WHERE role != 'admin'
     ORDER BY id DESC"
);

// Get all food listings
$foods = mysqli_query(
    $connection,
    "SELECT foods.*, users.name AS provider_name
     FROM foods
     INNER JOIN users ON foods.provider_id = users.id
     WHERE foods.is_active = 1
     ORDER BY foods.id DESC"
);

// Get all requests
$requests = mysqli_query(
    $connection,
    "SELECT requests.*,
            foods.name AS food_name,
            foods.type,
            foods.price,
            customers.name AS customer_name,
            providers.name AS provider_name
     FROM requests
     INNER JOIN foods ON requests.food_id = foods.id
     INNER JOIN users AS customers
        ON requests.customer_id = customers.id
     INNER JOIN users AS providers
        ON foods.provider_id = providers.id
     ORDER BY requests.id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>FoodLoop - Admin</title>
</head>

<body>

<header>
    <nav id="nav">
        <b><a class="logo" href="../Home/home1.php">FoodLoop</a></b>

        <b>
            <a class="ex1" href="../explore/explore.php">
                Explore Food
            </a>
        </b>

        <b>
            <a class="ex1" href="../api/logout.php">
                Log out
            </a>
        </b>
    </nav>
</header>

<main>

<div class="container">

    <h1>Admin Dashboard</h1>

    <?php if (isset($_GET["message"])) { ?>
        <p class="notice">
            <?php echo htmlspecialchars($_GET["message"]); ?>
        </p>
    <?php } ?>

    <!-- Statistics -->

    <div class="stats">

        <div class="stat-card">
            <b><?php echo $user_count; ?></b>
            Total users
        </div>

        <div class="stat-card">
            <b><?php echo $provider_count; ?></b>
            Providers
        </div>

        <div class="stat-card">
            <b><?php echo $customer_count; ?></b>
            Customers
        </div>

        <div class="stat-card">
            <b><?php echo $listing_count; ?></b>
            Food listings
        </div>

        <div class="stat-card">
            <b><?php echo $donation_count; ?></b>
            Donations completed
        </div>

        <div class="stat-card">
            <b><?php echo $sales_count; ?></b>
            Sales completed
        </div>

    </div>


    <!-- Users -->

    <h2>Users</h2>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($users) > 0) { ?>

                <?php while ($user = mysqli_fetch_assoc($users)) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($user["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user["role"]); ?>
                        </td>

                        <td>
                            <span class="status <?php echo $user["status"]; ?>">
                                <?php echo htmlspecialchars($user["status"]); ?>
                            </span>
                        </td>

                        <td>
                            <form action="../api/admin_user_action.php" method="POST">

                                <input type="hidden" name="user_id"
                                       value="<?php echo $user["id"]; ?>">

                                <input type="hidden" name="action"
                                       value="<?php echo $user["status"] == "active" ? "block" : "unblock"; ?>">

                                <button type="submit"
                                        class="mini <?php echo $user["status"] == "active" ? "red" : ""; ?>">

                                    <?php echo $user["status"] == "active" ? "Block" : "Unblock"; ?>

                                </button>

                            </form>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5" class="empty">No users yet.</td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>


    <!-- Food Listings -->

    <h2>All food listings</h2>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>Food</th>
                    <th>Provider</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Qty left</th>
                    <th>Collect by</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($foods) > 0) { ?>

                <?php while ($food = mysqli_fetch_assoc($foods)) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($food["emoji"] . " " . $food["name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($food["provider_name"]); ?>
                        </td>

                        <td>
                            <span class="tag <?php echo $food["type"] == "sale" ? "tag-sale" : "tag-free"; ?>">
                                <?php echo $food["type"] == "sale" ? "FOR SALE" : "FREE"; ?>
                            </span>
                        </td>

                        <td>
                            <?php echo $food["type"] == "sale"
                                ? "৳" . number_format($food["price"], 2)
                                : "Free"; ?>
                        </td>

                        <td>
                            <?php echo $food["quantity"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($food["collect_by"]); ?>
                        </td>

                        <td>

                            <form action="../api/admin_food_action.php" method="POST">

                                <input type="hidden" name="food_id"
                                       value="<?php echo $food["id"]; ?>">

                                <button type="submit" name="action"
                                        value="remove" class="mini red">

                                    Remove

                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty">No food listings.</td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>


    <!-- Requests -->

    <h2>All requests and orders</h2>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>Food</th>
                    <th>Customer</th>
                    <th>Provider</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($requests) > 0) { ?>

                <?php while ($request = mysqli_fetch_assoc($requests)) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($request["food_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($request["customer_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($request["provider_name"]); ?>
                        </td>

                        <td>
                            <?php echo $request["quantity"]; ?>
                        </td>

                        <td>
                            <?php echo $request["type"] == "sale"
                                ? "৳" . number_format($request["price"] * $request["quantity"], 2)
                                : "Free"; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($request["request_date"]); ?>
                        </td>

                        <td>
                            <span class="status <?php echo $request["status"]; ?>">
                                <?php echo htmlspecialchars($request["status"]); ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7" class="empty">No requests yet.</td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</main>

<footer class="site-footer">
    <p>© 2026 FoodLoop. Share food, reduce waste.</p>
</footer>

</body>
</html>
