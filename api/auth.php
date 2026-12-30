
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login
if (!isset($_SESSION["userId"])) {
    header("Location: ../login/login1.php");
    exit();
}

// Database connection
include_once(__DIR__ . "/db.php");

// Check user status
$user_id = $_SESSION["userId"];

$sql = "SELECT status FROM users WHERE id = ?";
$stmt = mysqli_prepare($connection, $sql);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Logout blocked or deleted user
if (!$user || $user["status"] != "active") {

    $_SESSION = array();
    session_destroy();

    header("Location: ../login/login1.php");
    exit();
}

// Check user role
if (isset($allowed_role) &&
    $_SESSION["userRole"] != $allowed_role) {

    if ($_SESSION["userRole"] == "customer") {
        header("Location: ../customer/customer.php");
    }
    elseif ($_SESSION["userRole"] == "provider") {
        header("Location: ../provider/provider.php");
    }
    elseif ($_SESSION["userRole"] == "admin") {
        header("Location: ../admin/admin.php");
    }

    exit();
}

?>
