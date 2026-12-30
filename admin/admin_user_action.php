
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
$user_id = filter_input(INPUT_POST, "user_id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

// Validate data
if (!$user_id || !in_array($action, ["block", "unblock"])) {
    header("Location: ../admin/admin.php");
    exit();
}

// Set user status
$status = ($action == "block") ? "blocked" : "active";

// Update user
$sql = "UPDATE users
        SET status = ?
        WHERE id = ?
        AND role != 'admin'";

$stmt = mysqli_prepare($connection, $sql);

mysqli_stmt_bind_param($stmt, "si", $status, $user_id);

if (mysqli_stmt_execute($stmt)) {

    $message = ($action == "block")
        ? "User blocked successfully."
        : "User unblocked successfully.";

} else {

    $message = "Could not update user status.";

}

// Redirect to dashboard
header("Location: ../admin/admin.php?message=" . urlencode($message));
exit();

?>
