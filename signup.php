<?php
session_start();
require_once "db_connect.php";

$message = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName        = trim($_POST["full_name"] ?? "");
    $dob             = trim($_POST["dob"] ?? "");
    $gender          = trim($_POST["gender"] ?? "");
    $academicLevel   = trim($_POST["academic_level"] ?? "");
    $college         = trim($_POST["college"] ?? "");
    $homeCity        = trim($_POST["home_city"] ?? "");
    $username        = trim($_POST["username"] ?? "");
    $password        = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    $interestsArray  = $_POST["interests"] ?? [];
    if (!is_array($interestsArray)) {
        $interestsArray = [];
    }
    $interestsClean = array_map(function ($item) {
        return htmlspecialchars(trim((string)$item), ENT_QUOTES, "UTF-8");
    }, $interestsArray);
    $interests = implode(", ", array_filter($interestsClean));

    if (
        $fullName === "" || $dob === "" || $gender === "" ||
        $academicLevel === "" || $college === "" || $homeCity === "" ||
        $username === "" || $password === ""
    ) {
        $message = "Please fill in all required fields.";
    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $message = "Password must include at least one uppercase letter.";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $message = "Password must include at least one number.";
    } else {
        // Check if username already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $message = "This username is already taken. Please choose another one.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare(
                "INSERT INTO users
                (full_name, dob, gender, academic_level, college, home_city, username, password_hash, interests)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $insertStmt->bind_param(
                "sssssssss",
                $fullName,
                $dob,
                $gender,
                $academicLevel,
                $college,
                $homeCity,
                $username,
                $passwordHash,
                $interests
            );

            if ($insertStmt->execute()) {
                $isSuccess = true;
                $_SESSION["user_id"] = $insertStmt->insert_id;
                $_SESSION["username"] = $username;
                $_SESSION["full_name"] = $fullName;
                $message = "Profile created successfully! You can now sign in or continue exploring.";
            } else {
                $message = "Error creating account. Please try again.";
            }
            $insertStmt->close();
        }
        $checkStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sign Up - Green Horizons</title>
    <link rel="stylesheet" href="css/style.css">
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
                <a href="ai_assistant.php">AI Assistant</a>
                <a href="dashboard.php">Dashboard</a>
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
            <h2 style="color: #173f24; margin-top: 0;">Registration Result</h2>
            <?php if ($message !== ""): ?>
                <p style="font-size: 14px; font-weight: bold; color: <?php echo $isSuccess ? '#1e6b34' : '#b3261e'; ?>;">
                    <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
                </p>
            <?php endif; ?>

            <div style="margin-top: 16px;">
                <?php if ($isSuccess): ?>
                    <a href="signin.php" class="primary-button">Go to Sign In</a>
                    <a href="index.html" style="margin-left: 12px; color: #2d5a27; font-weight: bold;">Back to Welcome</a>
                <?php else: ?>
                    <a href="signup.html" class="primary-button">Back to Sign Up Form</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <footer>
        <div class="footer-main">
            <div>
                <div class="brand" style="color: white; margin-bottom: 12px;">
                    <div class="brand-logos">
                        <img src="images/imamu.png" alt="Imam University Logo" style="height: 38px;">
                    </div>
                    <span>GREEN HORIZONS</span>
                </div>
                <p style="color: rgba(255,255,255,0.7); font-size: 13px; max-width: 280px; line-height: 1.5;">
                    A student environmental awareness initiative by CCIS students at Imam Mohammad Ibn Saud Islamic University, aligned with the Saudi Green Initiative.
                </p>
            </div>

            <div>
                <b>EXPLORE</b>
                <a href="index.html">Welcome</a>
                <a href="sustainable.html">Sustainable Life</a>
                <a href="survey.php">Green Survey</a>
                <a href="ai_assistant.php">AI Assistant</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
            </div>

            <div>
                <b>CONNECT & SOCIALS</b>
                <span style="margin-bottom: 10px;">greenhorizons@imamu.edu.sa</span>

                <b style="margin-top: 15px; margin-bottom: 8px; font-size: 10px; color: #a3c293;">SAUDI GREEN INITIATIVE</b>
                <div class="social-links-list">
                    <a href="https://x.com/SgiSaudi" target="_blank" rel="noopener">X / Twitter (SGI)</a>
                    <a href="https://www.linkedin.com/company/sgisaudi" target="_blank" rel="noopener">LinkedIn (SGI)</a>
                    <a href="https://www.youtube.com/@SGISaudi" target="_blank" rel="noopener">YouTube (SGI)</a>
                </div>

                <b style="margin-top: 12px; margin-bottom: 8px; font-size: 10px; color: #a3c293;">IMSIU UNIVERSITY</b>
                <div class="social-links-list">
                    <a href="https://x.com/IMSIU_edu_sa?lang=ar" target="_blank" rel="noopener">X / Twitter (IMSIU)</a>
                    <a href="https://www.linkedin.com/company/imsiu/?originalSubdomain=sa" target="_blank" rel="noopener">LinkedIn (IMSIU)</a>
                </div>
            </div>

            <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; justify-content: flex-start;">
                <img src="images/Vision_2030.webp" alt="Saudi Vision 2030 Logo" style="height: 55px; width: auto; filter: brightness(0) invert(1); opacity: 0.9; margin-bottom: 8px;">
                <span style="font-size: 9px; letter-spacing: 1.5px; color: rgba(255,255,255,0.6); text-transform: uppercase;">
                    SAUDI VISION 2030<br>KINGDOM OF SAUDI ARABIA
                </span>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© 2026 Green Horizons Project · Imam Mohammad Ibn Saud Islamic University</span>
            <span>For our land. For our future.</span>
        </div>
    </footer>
</body>
</html>