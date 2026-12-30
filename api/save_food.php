
<?php

session_start();

include("db.php");

// Check whether provider is logged in
if (!isset($_SESSION["userId"]) || $_SESSION["userRole"] != "provider") {
    header("Location: ../login/login1.php");
    exit();
}

// Check whether form was submitted
if (isset($_POST["name"])) {

    // Get form information
    $name = trim($_POST["name"]);
    $category = $_POST["category"];
    $type = $_POST["type"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $location = trim($_POST["location"]);
    $collect_by = $_POST["collect_by"];

    // Get logged-in provider ID
    $provider_id = $_SESSION["userId"];

    // Free food will have zero price
    if ($type == "free") {
        $price = 0;
    }

    // Select emoji based on category
    if ($category == "Bakery") {
        $emoji = "🥐";
    }
    elseif ($category == "Meals") {
        $emoji = "🍛";
    }
    elseif ($category == "Fruits") {
        $emoji = "🍎";
    }
    elseif ($category == "Snacks") {
        $emoji = "🍪";
    }
    elseif ($category == "Drinks") {
        $emoji = "🥤";
    }
    else {
        $emoji = "🍱";
    }

    // Insert food information into database
    $sql = "INSERT INTO foods
            (provider_id, name, category, type, price, location, quantity, emoji, collect_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($connection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssdsiss",
        $provider_id,
        $name,
        $category,
        $type,
        $price,
        $location,
        $quantity,
        $emoji,
        $collect_by
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../provider/provider.php");
        exit();

    }
    else {
        die("Food could not be saved!");
    }

}
else {
    header("Location: ../provider/provider.php");
    exit();
}

?>
