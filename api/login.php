
<?php

// Start session
session_start();

// Connect to database
include("db.php");

// Check whether login form is submitted
if(isset($_POST["login"])){

    // Get form data
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Find user by email
    $sql = "SELECT * FROM users WHERE email = '$email'";

    $result = mysqli_query($connection, $sql);

    // Check whether user exists
    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $user["password"])){

            // Check blocked account
            if($user["status"] == "blocked"){
                die("Your account has been blocked by admin!");
            }

            // Create session
            $_SESSION["userId"] = $user["id"];
            $_SESSION["userName"] = $user["name"];
            $_SESSION["userEmail"] = $user["email"];
            $_SESSION["userRole"] = $user["role"];

            // Remember me
            if(isset($_POST["remember"])){
                setcookie("rememberedEmail", $email, time() + (30 * 24 * 60 * 60), "/");
            }
            else{
                setcookie("rememberedEmail", "", time() - 3600, "/");
            }

            // Redirect according to role
            if($user["role"] == "customer"){
                header("Location: ../customer/customer.php");
                exit();
            }
            elseif($user["role"] == "provider"){
                header("Location: ../provider/provider.php");
                exit();
            }
            elseif($user["role"] == "admin"){
                header("Location: ../admin/admin.php");
                exit();
            }

        }
        else{
            die("Wrong password!");
        }

    }
    else{
        die("Email not found!");
    }

}

?>
