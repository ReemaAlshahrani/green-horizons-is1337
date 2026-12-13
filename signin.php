<?php
session_start();
require_once "db_connect.php";

$errorMessage = "";
$welcomeMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $errorMessage = "Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, username, password_hash FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["username"] = $row["username"];
                $_SESSION["full_name"] = $row["full_name"];

                $stmt->close();
                header("Location: survey.php");
                exit();
            } else {
                $errorMessage = "Invalid username or password.";
            }
        } else {
            $errorMessage = "Invalid username or password.";
                $displayName = htmlspecialchars($row["full_name"] ?: $row["username"], ENT_QUOTES, "UTF-8");
                $welcomeMessage = "Welcome, " . $displayName . "! Redirecting you to the survey...";
                echo "<!DOCTYPE html><html lang=\"en\"><head><meta charset=\"utf-8\"><title>Signing In...</title><meta http-equiv=\"refresh\" content=\"1;url=survey.php\"><link rel=\"stylesheet\" href=\"css/style.css\"></head><body><main class=\"survey-page\"><div class=\"auth-container\"><p style=\"color: #1e6b34; font-weight: bold; font-size: 15px;\">" . $welcomeMessage . "</p><p style=\"font-size: 13px;\"><a href=\"survey.php\" style=\"color: #2d5a27; font-weight: bold;\">Click here if you are not redirected automatically</a></p></div></main></body></html>";
                exit();
            } else {
                $errorMessage = "Invalid username or password. If you don't have an account yet, please sign up first.";
            }
        } else {
            $errorMessage = "Account not found or invalid credentials. Please create a profile if you are not registered.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sign In - Green Horizons</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="js/signin.js"></script>
</head>
<body>
    <header class="header">
        <div class="nav-shell">
            <a href="index.html" class="brand">
                <div class="brand-logos">
                    <img src="images/imamu.png" alt="Imam University Logo">
                    <img src="images/Vision_2030.webp" alt="Saudi Vision 2030 Logo">
                </div>
                <span>GREEN HORIZONS</span>
            </a>
            <nav class="nav-links">
                <a href="index.html">Welcome</a>
                <a href="sustainable.html">Sustainable Life</a>
                <a href="survey.php">Survey</a>
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
            </nav>
            <div>
                <a href="signin.php" style="color: #2d5a27; text-decoration: none; margin-right: 15px; font-weight: bold;">Sign in</a>
                <a href="signup.html" class="primary-button">Sign up</a>
            </div>
        </div>
    </header>

    <main class="survey-page">
        <div class="auth-container">
            <h2 style="color: #173f24; margin-top: 0;">Sign In</h2>
            <p style="font-size: 13px; color: #555;">Log in with your username and password to access the survey.</p>

            <?php if ($errorMessage !== ""): ?>
                <p style="color: #b02a2a; font-weight: bold; font-size: 13px;">
                    <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>

            <form id="signinForm" class="account-form" method="post" action="signin.php">
                <label>Username
                    <input id="signinUsername" name="username" type="text" placeholder="Your username" required>
                </label>

                <label>Password
                    <input id="signinPassword" name="password" type="password" placeholder="Your password" required>
                </label>

            <?php if ($welcomeMessage !== ""): ?>
                <p style="color: #1e6b34; font-weight: bold; font-size: 13px;">
                    <?php echo htmlspecialchars($welcomeMessage, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>

            <?php if ($errorMessage !== ""): ?>
                <p style="color: #b02a2a; font-weight: bold; font-size: 13px;">
                    <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?>
                    <a href="signup.html" style="color: #2d5a27; text-decoration: underline; margin-left: 6px;">Sign up here</a>
                </p>
            <?php endif; ?>

            <form id="signinForm" class="account-form" method="post" action="signin.php" novalidate>
                <label>Username
                    <input id="signinUsername" name="username" type="text" placeholder="Your username">
                </label>

                <label>Password
                    <input id="signinPassword" name="password" type="password" placeholder="Your password">
                </label>

                <div id="signinMessage"></div>

                <input id="signinBtn" class="primary-button full" type="submit" value="Sign In" style="margin-top: 10px;">

                <p style="text-align: center; margin-top: 10px; font-size: 12px;">
                    New here? <a href="signup.html" style="color: #2d5a27; font-weight: bold;">Create a profile</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>