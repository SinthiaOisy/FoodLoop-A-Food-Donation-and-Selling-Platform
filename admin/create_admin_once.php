
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    include("db.php");

    $name = "FoodLoop Admin";
    $email = "admin@foodloop.com";
    $password = password_hash("Admin@123", PASSWORD_DEFAULT);
    $role = "admin";

    $sql = "INSERT INTO users (name, email, password, role, status)
            VALUES (?, ?, ?, ?, 'active')";

    $stmt = mysqli_prepare($connection, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $name,
        $email,
        $password,
        $role
    );

    mysqli_stmt_execute($stmt);

    echo "Admin account created successfully!";

} catch (Throwable $e) {

    echo "ERROR: " . htmlspecialchars($e->getMessage());

}

