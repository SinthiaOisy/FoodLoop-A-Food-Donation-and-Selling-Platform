
<?php

// Check admin login
$allowed_role = "admin";
include("auth.php");

// Database connection
include("db.php");

// Accept POST only
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../admin/admin.php");
    exit();
}

// Get form data
$food_id = filter_input(INPUT_POST, "food_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

// Validate
if (!$food_id || $action != "remove") {
    header("Location: ../admin/admin.php");
    exit();
}

// Deactivate food listing
$sql = "UPDATE foods
        SET is_active = 0
        WHERE id = ?";

$stmt = mysqli_prepare($connection, $sql);
mysqli_stmt_bind_param($stmt, "i", $food_id);

if (mysqli_stmt_execute($stmt)) {
    $message = "Food listing removed successfully.";
} else {
    $message = "Could not remove food listing.";
}

// Return to dashboard
header("Location: ../admin/admin.php?message=" . urlencode($message));
exit();

?>
