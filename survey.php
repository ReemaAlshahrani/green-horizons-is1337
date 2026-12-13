<?php
session_start();
require_once "db_connect.php";

$userId = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;
$username = $_SESSION["username"] ?? null;
$isLoggedIn = ($userId > 0);
$serverMessage = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$isLoggedIn) {
        $serverMessage = "Please sign in first before submitting the survey.";
    } else {
        $topicsArr = isset($_POST["topic"]) && is_array($_POST["topic"])
            ? array_map("trim", $_POST["topic"])
            : [];
        $practicesArr = isset($_POST["practice"]) && is_array($_POST["practice"])
            ? array_map("trim", $_POST["practice"])
            : [];
        $awarenessLevel = trim($_POST["awarenessLevel"] ?? "");
        $writtenFeedback = trim($_POST["writtenFeedback"] ?? "");

        if (empty($topicsArr) && empty($practicesArr)) {
            $serverMessage = "Please select at least one environmental topic or sustainable practice.";
        } elseif ($awarenessLevel === "") {
            $serverMessage = "Please select your sustainability awareness level.";
        } elseif ($writtenFeedback === "") {
            $serverMessage = "Please enter your written feedback.";
        } else {
            $topicsStr = !empty($topicsArr) ? implode(", ", $topicsArr) : "None selected";
            $practicesStr = !empty($practicesArr) ? implode(", ", $practicesArr) : "None selected";

            $stmt = $conn->prepare(
                "INSERT INTO surveys (user_id, topics, practices, awareness_level, written_feedback)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if ($stmt) {
                $stmt->bind_param("issss", $userId, $topicsStr, $practicesStr, $awarenessLevel, $writtenFeedback);
                if ($stmt->execute()) {
                    $isSuccess = true;
                    $serverMessage = "Thank you for completing the Green Horizons environmental awareness survey. Your responses have been saved.";
                } else {
                    $serverMessage = "Error saving survey: " . htmlspecialchars($stmt->error);
                }
                $stmt->close();
            } else {
                $serverMessage = "Failed to prepare survey insert statement.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Green Survey - Green Horizons</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/survey.js"></script>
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
                <a href="survey.php" class="active">Survey</a>
                <a href="ai_assistant.php">AI Assistant</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
            </nav>
            <div>
                <?php if ($username): ?>
                    <span style="color: #2d5a27; margin-right: 12px; font-weight: bold; font-size: 13px;">
                        @<?php echo htmlspecialchars($username); ?>
                    </span>
                <?php else: ?>
                    <a href="signin.html" style="color: #2d5a27; text-decoration: none; margin-right: 15px; font-weight: bold; font-size: 13px;">Sign in</a>
                <?php endif; ?>
                <a href="signup.html" class="primary-button">Join the initiative</a>
            </div>
        </div>
    </header>

    <main class="survey-page">

        <div class="page-header-banner" style="text-align: center; margin-bottom: 30px;">
            <div class="section-tag-line"><span>YOUR GREEN PLEDGE</span></div>
            <h1 class="page-title-heading" style="font-size: 52px;">
                Small habits.<br>
                <em class="light-accent-text">Remarkable impact.</em>
            </h1>
            <p class="page-subtitle-text" style="max-width: 550px; margin: 0 auto;">
                Tell us which sustainable practices are already part of your life—or which ones you're ready to begin.
            </p>
        </div>

        <?php if (!$isLoggedIn): ?>
            <div class="survey-form" style="text-align: center; margin-bottom: 20px;">
                <p class="status-error" style="margin-top: 0;">
                    You must be signed in to access and submit the survey.
                </p>
                <a href="signin.html" class="primary-button" style="display: inline-block; margin-top: 10px;">Go to Sign In</a>
            </div>
        <?php else: ?>
            <form id="surveyForm" class="survey-form" method="post" action="survey.php">
                <?php if ($username): ?>
                    <p style="font-size: 12px; color: #2d5a27; margin-top: 0;">
                        Submitting as: <strong><?php echo htmlspecialchars($username); ?></strong>
                    </p>
                <?php endif; ?>

                <h3 style="font-size: 15px; color: #2d5a27; border-bottom: 1px solid var(--line); padding-bottom: 5px; margin-top: 0;">Step 1: Environmental Topics</h3>
                <div class="practice-grid">
                    <label class="practice"><input type="checkbox" name="topic[]" value="climate"> Climate change</label>
                    <label class="practice"><input type="checkbox" name="topic[]" value="wildlife"> Wildlife protection</label>
                    <label class="practice"><input type="checkbox" name="topic[]" value="marine"> Marine life</label>
                    <label class="practice"><input type="checkbox" name="topic[]" value="renewable"> Renewable energy</label>
                </div>

                <h3 style="font-size: 15px; color: #2d5a27; border-bottom: 1px solid var(--line); padding-bottom: 5px; margin-top: 20px;">Step 2: Sustainable Practices</h3>
                <div class="practice-grid">
                    <label class="practice"><input type="checkbox" name="practice[]" value="water"> Conserve water</label>
                    <label class="practice"><input type="checkbox" name="practice[]" value="energy"> Save energy</label>
                    <label class="practice"><input type="checkbox" name="practice[]" value="recycle"> Sort &amp; recycle</label>
                    <label class="practice"><input type="checkbox" name="practice[]" value="trees"> Plant native trees</label>
                </div>

                <div id="selectionStatus"></div>

                <h3 style="font-size: 15px; color: #2d5a27; border-bottom: 1px solid var(--line); padding-bottom: 5px; margin-top: 20px;">Step 3: Awareness Level &amp; Written Feedback</h3>
                <label style="display: block; margin-top: 10px; font-size: 13px; font-weight: bold;">
                    Sustainability awareness level:
                    <select id="awarenessLevel" name="awarenessLevel" style="width: 100%; margin-top: 5px; box-sizing: border-box;">
                        <option value="">Select level</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </label>

                <label style="display: block; margin-top: 15px; font-size: 13px; font-weight: bold;">
                    Provide your written feedback:
                    <textarea id="writtenFeedback" name="writtenFeedback" placeholder="Write your thoughts here..." rows="4" style="width: 100%; margin-top: 5px; box-sizing: border-box;"></textarea>
                </label>

                <div id="surveyMessage">
                    <?php if ($serverMessage !== ""): ?>
                        <p class="<?php echo $isSuccess ? 'status-success' : 'status-error'; ?>">
                            <?php echo htmlspecialchars($serverMessage); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 20px; text-align: right;">
                    <button id="surveySubmitBtn" class="primary-button" type="submit">Submit My Green Pledge</button>
                </div>
            </form>
        <?php endif; ?>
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
                <b>CONNECT &amp; SOCIALS</b>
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
            <span>©️ 2026 Green Horizons Project · Imam Mohammad Ibn Saud Islamic University</span>
            <span>For our land. For our future.</span>
        </div>
    </footer>

</body>
</html>