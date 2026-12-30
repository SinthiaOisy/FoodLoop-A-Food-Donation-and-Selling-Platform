
<?php

// Connect to database
include("db.php");

// Check whether form is submitted
if(isset($_POST["register"])){

    // Get form data
    $name = $_POST["name"];
    $email = $_POST["email"];
    $role = $_POST["role"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    // Check password
    if($password != $confirmPassword){
        die("Passwords do not match!");
    }

    // Check existing email
    $check_email = "SELECT * FROM users WHERE email = '$email'";

    $result = mysqli_query($connection, $check_email);

    if(mysqli_num_rows($result) > 0){
        die("Email already exists!");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user information
    $sql = "INSERT INTO users
            (name, email, password, role)
            VALUES
            ('$name', '$email', '$hashed_password', '$role')";

    if(mysqli_query($connection, $sql)){

        header("Location: ../login/login1.php");
        exit();

    }
    else{
        echo "Registration failed!";
    }

}

?>
