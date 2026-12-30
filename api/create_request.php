
<?php

session_start();

include("db.php");

// Check customer login
if (!isset($_SESSION["userId"])) {
    header("Location: ../login/login1.php");
    exit();
}

if ($_SESSION["userRole"] != "customer") {
    header("Location: ../explore/explore.php");
    exit();
}

// Accept POST only
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../explore/explore.php");
    exit();
}

// Get form data
$food_id = filter_input(INPUT_POST, "food_id", FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);
$customer_id = $_SESSION["userId"];

// Validate input
if (!$food_id || !$quantity || $quantity < 1) {
    die("Invalid food or quantity.");
}

try {

    mysqli_begin_transaction($connection);

    // Get food details and lock the row
    $sql = "SELECT id, quantity, type, is_active, collect_by
            FROM foods
            WHERE id = ?
            FOR UPDATE";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $food_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $food = mysqli_fetch_assoc($result);

    if (!$food || $food["is_active"] != 1 ||
        $food["collect_by"] < date("Y-m-d")) {
        throw new Exception("This food is not available.");
    }

    // Calculate already requested quantity
    $sql = "SELECT COALESCE(SUM(quantity), 0) AS reserved
            FROM requests
            WHERE food_id = ?
            AND status = 'pending'";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $food_id);
    mysqli_stmt_execute($stmt);

    $reserved_result = mysqli_stmt_get_result($stmt);
    $reserved_data = mysqli_fetch_assoc($reserved_result);

    $available = $food["quantity"] - $reserved_data["reserved"];

    if ($quantity > $available) {
        throw new Exception("Not enough food quantity available.");
    }

    // Insert request
    $sql = "INSERT INTO requests
            (food_id, customer_id, quantity, status)
            VALUES (?, ?, ?, 'pending')";

    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "iii",
        $food_id,
        $customer_id,
        $quantity
    );

    mysqli_stmt_execute($stmt);

    mysqli_commit($connection);

    header("Location: ../customer/customer.php");
    exit();

} catch (Exception $e) {

    mysqli_rollback($connection);
    die($e->getMessage());

}

?>
