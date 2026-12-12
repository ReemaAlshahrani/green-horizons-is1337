<?php
session_start();
require_once "db_connect.php";

$message = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName      = trim($_POST["fullName"] ?? "");
    $dob           = trim($_POST["dob"] ?? "");
    $gender        = trim($_POST["gender"] ?? "");
    $academicLevel = trim($_POST["academicLevel"] ?? "");
    $college       = trim($_POST["college"] ?? "");
    $homeCity      = trim($_POST["homeCity"] ?? "");
    $username      = trim($_POST["username"] ?? "");
    $password      = $_POST["password"] ?? "";
    $interestsArr  = isset($_POST["interest"]) && is_array($_POST["interest"])
        ? array_map("trim", $_POST["interest"])
        : [];
    $interestsStr  = !empty($interestsArr) ? implode(", ", $interestsArr) : null;

    if (
        $fullName === "" || $dob === "" || $gender === "" ||
        $academicLevel === "" || $college === "" || $homeCity === "" ||
        $username === "" || strlen($password) < 8
    ) {
        $message = "Please fill in all mandatory fields with a valid password (at least 8 characters).";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $message = "Username already exists. Please choose another username or sign in.";
            $checkStmt->close();
        } else {
            $checkStmt->close();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare(
                "INSERT INTO users (full_name, dob, gender, academic_level, college, home_city, username, password_hash, interests)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if ($insertStmt) {
                $insertStmt->bind_param(
                    "sssssssss",
                    $fullName, $dob, $gender, $academicLevel,
                    $college, $homeCity, $username, $passwordHash, $interestsStr
                );

                if ($insertStmt->execute()) {
                    $_SESSION["user_id"]   = $insertStmt->insert_id;
                    $_SESSION["username"]  = $username;
                    $_SESSION["full_name"] = $fullName;
                    $isSuccess = true;
                    $message = "Account created successfully! Welcome, " . htmlspecialchars($fullName) . ". Redirecting to survey...";
                    header("Refresh: 1.5; url=survey.php");
                } else {
                    $message = "Error creating account: " . htmlspecialchars($insertStmt->error);
                }
                $insertStmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Registration Status - Green Horizons</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="survey-page">
        <div class="auth-container">
            <h2 style="color: #173f24; margin-top: 0;">Registration Status</h2>
            <p class="<?php echo $isSuccess ? 'status-success' : 'status-error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </p>
            <div style="margin-top: 20px; display: flex; gap: 12px;">
                <a href="survey.php" class="primary-button">Go to Survey</a>
                <a href="signup.html" class="inline-link" style="align-self: center;">Back to Sign Up</a>
            </div>
        </div>
    </main>
</body>
</html>