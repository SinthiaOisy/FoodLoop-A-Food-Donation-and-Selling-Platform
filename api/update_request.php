
<?php

session_start();
include("db.php");

// Check provider login
if (!isset($_SESSION["userId"]) || $_SESSION["userRole"] != "provider") {
    header("Location: ../login/login1.php");
    exit();
}

// Accept POST only
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../provider/provider.php");
    exit();
}

// Get form data
$request_id = filter_input(INPUT_POST, "request_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";

if (!$request_id || !in_array($status, ["accepted", "rejected"])) {
    die("Invalid request information!");
}

$provider_id = $_SESSION["userId"];

try {

    mysqli_begin_transaction($connection);

    // Get request and food information
    $sql = "SELECT 
                r.id,
                r.quantity AS requested_quantity,
                r.status,
                f.id AS food_id,
                f.quantity AS available_quantity
            FROM requests r
            INNER JOIN foods f ON r.food_id = f.id
            WHERE r.id = ?
            AND f.provider_id = ?
            FOR UPDATE";

    $stmt = mysqli_prepare($connection, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $request_id, $provider_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $request = mysqli_fetch_assoc($result);

    if (!$request || $request["status"] != "pending") {
        throw new Exception("Request not found or already processed.");
    }

    // If provider accepts the request
    if ($status == "accepted") {

        $requested_quantity = $request["requested_quantity"];
        $food_id = $request["food_id"];

        if ($requested_quantity > $request["available_quantity"]) {
            throw new Exception("Not enough food quantity available.");
        }

        // Reduce food quantity
        $sql = "UPDATE foods
                SET quantity = quantity - ?
                WHERE id = ? AND quantity >= ?";

        $stmt = mysqli_prepare($connection, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iii",
            $requested_quantity,
            $food_id,
            $requested_quantity
        );

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) != 1) {
            throw new Exception("Could not update food quantity.");
        }
    }

    // Update request status
    $sql = "UPDATE requests
            SET status = ?
            WHERE id = ? AND status = 'pending'";

    $stmt = mysqli_prepare($connection, $sql);

    mysqli_stmt_bind_param($stmt, "si", $status, $request_id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) != 1) {
        throw new Exception("Could not update request status.");
    }

    mysqli_commit($connection);

    header("Location: ../provider/provider.php");
    exit();

} catch (Exception $e) {

    mysqli_rollback($connection);
    die($e->getMessage());

}

?>
