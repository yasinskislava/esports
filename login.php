<?php
// Star Streams login page

$username = "";
$message = "";
$messageType = "";

// Check whether the login form has been submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($username) || empty($password)) {

        $message = "Please enter your username and password.";
        $messageType = "error";

    } else {

        // Authentication will be added when the database is connected
        $message = "Demo login submitted. Authentication is not connected yet.";
        $messageType = "success";

    }
}

// Safely display text entered by the user
function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Log in | Star Streams</title>

    <!-- Google Fonts -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Navigation bar -->
    <header>

        <nav class="navbar">

            <a href="index.php" class="logo">
                <span class="logo-star">★</span>
                Star <span class="logo-text">Streams</span>
            </a>

            <div class="nav-right">

                <input
                    type="search"
                    class="search"
                    placeholder="Search teams, players, tournaments..."
                    aria-label="Search"
                >

                <!-- Light and dark mode -->
                <button
                    type="button"
                    class="theme-toggle"
                    id="themeToggle"
                    aria-label="Switch to light mode"
                    aria-pressed="false"
                >
                    <span class="toggle-icon">☾</span>
                </button>

                <a href="login.php" class="nav-login">
                    Log in
                </a>

                <a href="signup.php" class="nav-signup">
                    Sign up
                </a>

                <a href="profile.php"
                   class="profile-icon"
                   aria-label="Profile">
                </a>

            </div>

        </nav>


        <!-- Navigation links -->
        <div class="nav-links">

            <a href="index.php">Home</a>

            <a href="tournaments.php">Tournaments</a>

            <a href="teams.php">Teams and players</a>

            <a href="live.php">Live hub</a>

            <a href="marketplace.php">Marketplace</a>

            <a href="about.php">About and contact</a>

        </div>

    </header>


    <!-- Main login section -->
    <main>

        <div class="login-container">

            <!-- Welcome section -->
            <section class="welcome">

                <div class="big-star">★</div>

                <h1>Welcome back</h1>

                <p class="welcome-text">
                    Log in to continue watching.
                </p>

                <ul class="benefits">

                    <li>
                        <span>✓</span>
                        Catch up on any match with Gemini
                    </li>

                    <li>
                        <span>✓</span>
                        Follow your favourite teams and players
                    </li>

                    <li>
                        <span>✓</span>
                        Shop jerseys and tickets in your currency
                    </li>

                </ul>

            </section>


            <!-- Login form -->
            <section class="login-panel">

                <h2>Log in</h2>

                <form action="login.php" method="POST" id="loginForm">

                    <!-- Username -->
                    <label for="username">
                        Email or username *
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="kira_77"
                        value="<?php echo clean($username); ?>"
                        autocomplete="username"
                        required
                    >


                    <!-- Password -->
                    <label for="password">
                        Password *
                    </label>

                    <div class="password-box">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button type="button" id="showPassword">
                            Show
                        </button>

                    </div>


                    <!-- Remember me and forgot password -->
                    <div class="form-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                id="rememberMe"
                                name="rememberMe"
                                checked
                            >

                            Remember me

                        </label>

                        <a href="forgot.php">
                            Forgot password?
                        </a>

                    </div>


                    <!-- Login button -->
                    <button type="submit" class="login-button">
                        Log in
                    </button>


                    <!-- Google login -->
                    <button
                        type="button"
                        class="google-button"
                        id="googleLogin"
                    >
                        Continue with Google
                    </button>


                    <!-- Sign up -->
                    <p class="signup-text">
                        New to Star Streams?
                        <a href="signup.php">Sign up</a>
                    </p>


                    <!-- PHP login messages -->
                    <?php if (!empty($message)): ?>

                        <p class="login-message <?php echo clean($messageType); ?>"
                           id="loginMessage"
                           role="status">

                            <?php echo clean($message); ?>

                        </p>

                    <?php else: ?>

                        <p class="login-message"
                           id="loginMessage"
                           role="status"></p>

                    <?php endif; ?>

                </form>

            </section>

        </div>

    </main>


    <!-- Footer -->
    <footer class="site-footer">

        <div class="footer-container">

            <div class="footer-grid">

                <!-- Star Streams information -->
                <div class="footer-about">

                    <div class="footer-logo">

                        <span class="footer-star">★</span>

                        Star <span>Streams</span>

                    </div>

                    <p>
                        The National eSports League's digital home,
                        built with Google Gemini.
                    </p>

                    <div class="social-links">

                        <a href="#" aria-label="X">X</a>

                        <a href="#" aria-label="YouTube">YT</a>

                        <a href="#" aria-label="Discord">DC</a>

                        <a href="#" aria-label="Twitch">TW</a>

                        <a href="#" aria-label="Instagram">IG</a>

                    </div>

                </div>


                <!-- Watch -->
                <div class="footer-column">

                    <h3>Watch</h3>

                    <a href="live.php">Live hub</a>

                    <a href="tournaments.php">Tournaments</a>

                    <a href="live.php">Highlights</a>

                </div>


                <!-- Shop -->
                <div class="footer-column">

                    <h3>Shop</h3>

                    <a href="marketplace.php">Merchandise</a>

                    <a href="marketplace.php">Tickets</a>

                    <a href="marketplace.php">VIP passes</a>

                </div>


                <!-- Company -->
                <div class="footer-column">

                    <h3>Company</h3>

                    <a href="about.php">About</a>

                    <a href="privacy.php">Privacy and GDPR</a>

                    <a href="about.php">Contact</a>

                </div>

            </div>


            <!-- Copyright -->
            <div class="footer-bottom">

                <p>
                    © 2026 Star Streams.
                    A design concept, not a real product.
                </p>

                <p>
                    <span class="gemini-star">✦</span>
                    Powered by Google Gemini
                </p>

            </div>

        </div>

    </footer>


    <!-- JavaScript -->
    <script>

        // Light and dark mode
        const themeToggle = document.getElementById("themeToggle");
        const toggleIcon = document.querySelector(".toggle-icon");

        themeToggle.addEventListener("click", function () {

            const isLight = document.body.classList.toggle("light-mode");

            toggleIcon.textContent = isLight ? "☀" : "☾";

            themeToggle.setAttribute("aria-pressed", String(isLight));

            themeToggle.setAttribute(
                "aria-label",
                isLight ? "Switch to dark mode" : "Switch to light mode"
            );

        });


        // Show and hide password
        const password = document.getElementById("password");
        const showPassword = document.getElementById("showPassword");

        showPassword.addEventListener("click", function () {

            if (password.type === "password") {

                password.type = "text";
                showPassword.textContent = "Hide";

            } else {

                password.type = "password";
                showPassword.textContent = "Show";

            }

        });


        // Google login demo
        const googleLogin = document.getElementById("googleLogin");
        const loginMessage = document.getElementById("loginMessage");

        googleLogin.addEventListener("click", function () {

            loginMessage.textContent =
                "Google login is not connected yet.";

        });

    </script>

</body>
</html>
