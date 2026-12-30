
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style1.css">
    <title>Login</title>
</head>
<body>

    <header>
      <nav id="nav">
        <b><a class="logo" href="../Home/home1.php">FoodLoop</a></b>
        <b><a class="ex1" href="../explore/explore.php">Explore Food</a></b>
        <b><a class="ex1" href="login1.php">Log in</a></b>
        <b><a class="regbtn" href="../registration/registration.php">Registration</a></b>
      </nav>
    </header>

    <main id="main">
        <div class="form">

            <form id="formlog"
                  action="../api/login.php"
                  method="POST"
                  onsubmit="return validateForm(event)">

                <h2>Welcome Foodies</h2>

                <label for="email">Email
                    <input type="email" id="email" name="email" required>
                </label>

                <label for="pass">Password
                    <input type="password" id="pass" name="password" required>
                </label>

                <div id="mem">
                    <label for="radio">
                        <input type="checkbox" id="radio" name="remember" value="yes">
                        Remember me
                    </label>

                    <a href="#">Forget Password?</a>
                </div>

                <button type="submit" id="loginbtn" name="login">
                    Log in
                </button>

                <br>

                <p class="end">New here?
                    <a href="../registration/registration.php">Register</a>
                </p>

            </form>

        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-grid">

            <div class="footer">
                <h3>🌿 FoodLoop</h3>
                <p>Reducing food waste and helping people in need across Bangladesh, one meal at a time.</p>
            </div>

            <div class="footer">
                <h4>Quick links</h4>
                <ul>
                    <li><a href="../Home/home1.php">Home</a></li>
                    <li><a href="../explore/explore.php">Explore food</a></li>
                    <li><a href="../registration/registration.php">Become a provider</a></li>
                    <li><a href="../Home/home1.php#how-it-works">How it works</a></li>
                </ul>
            </div>

            <div class="footer">
                <h4>Help</h4>
                <ul>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Food safety guidelines</a></li>
                    <li><a href="#">Privacy policy</a></li>
                    <li><a href="#">Terms of use</a></li>
                </ul>
            </div>

            <div class="footer">
                <h4>Contact</h4>
                <p>
                    📍 Dhaka, Bangladesh<br>
                    ✉️ hello@foodloop.com<br>
                    📞 +880 1XXX-XXXXXX
                </p>
            </div>

        </div>

        <p class="footer-bottom">
            © 2026 FoodLoop. Share food, reduce waste.
        </p>
    </footer>

    <script src="loginJS.js"></script>

</body>
</html>
