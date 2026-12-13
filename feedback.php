<?php
session_start();
require_once "db_connect.php";

$userId = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : null;
$username = $_SESSION["username"] ?? null;
$fullName = $_SESSION["full_name"] ?? null;
$defaultReviewerName = $fullName ?: ($username ?: "");

$serverMessage = "";
$isSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reviewerName = trim($_POST["reviewerName"] ?? "");
    $rating = isset($_POST["rating"]) ? (int)$_POST["rating"] : 0;
    $comment = trim($_POST["comment"] ?? "");

    if ($reviewerName === "") {
        $serverMessage = "Please enter your name.";
    } elseif ($rating < 1 || $rating > 5) {
        $serverMessage = "Please select a rating between 1 and 5.";
    } elseif ($comment === "") {
        $serverMessage = "Please write a comment or feedback.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO feedback (user_id, reviewer_name, rating, comment)
             VALUES (?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("isis", $userId, $reviewerName, $rating, $comment);
            if ($stmt->execute()) {
                $isSuccess = true;
                $serverMessage = "Thank you! Your rating and feedback have been submitted.";
            } else {
                $serverMessage = "Error saving feedback: " . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        } else {
            $serverMessage = "Failed to prepare feedback insert statement.";
        }
    }
}

$feedbackList = [];
$stats = [
    "total_count" => 0,
    "avg_rating" => 0
];

$statsResult = $conn->query("SELECT COUNT(*) AS total_count, AVG(rating) AS avg_rating FROM feedback");
if ($statsResult && $row = $statsResult->fetch_assoc()) {
    $stats["total_count"] = (int)$row["total_count"];
    $stats["avg_rating"] = $row["avg_rating"] !== null ? round((float)$row["avg_rating"], 1) : 0;
}

$listResult = $conn->query("SELECT reviewer_name, rating, comment, created_at FROM feedback ORDER BY created_at DESC");
if ($listResult) {
    while ($item = $listResult->fetch_assoc()) {
        $feedbackList[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Ratings &amp; Feedback - Green Horizons</title>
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
                <a href="feedback.php" class="active">Feedback</a>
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
        <div class="page-header-banner">
            <div class="section-tag-line"><span>COMMUNITY VOICE</span></div>
            <h1 class="page-title-heading">
                Ratings &amp; <em class="light-accent-text">Feedback.</em>
            </h1>
            <p class="page-subtitle-text">
                Share your rating and thoughts on Green Horizons and explore feedback from our community.
            </p>
        </div>

        <section class="feedback-layout">
            <form id="feedbackForm" class="survey-form" method="post" action="feedback.php">
                <h3 style="font-size: 16px; color: #2d5a27; border-bottom: 1px solid var(--line); padding-bottom: 8px; margin-top: 0;">
                    Submit Your Rating
                </h3>

                <label style="display: block; margin-top: 14px; font-size: 13px; font-weight: bold;">
                    Your Name:
                    <input type="text" id="reviewerName" name="reviewerName" value="<?php echo htmlspecialchars($defaultReviewerName); ?>" placeholder="Enter your name" required style="width: 100%; margin-top: 6px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 10px; box-sizing: border-box;">
                </label>

                <label style="display: block; margin-top: 14px; font-size: 13px; font-weight: bold;">
                    Rating (1 to 5):
                    <select id="rating" name="rating" required style="width: 100%; margin-top: 6px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 10px; box-sizing: border-box;">
                        <option value="">Select rating</option>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Very Good</option>
                        <option value="3">3 - Good</option>
                        <option value="2">2 - Fair</option>
                        <option value="1">1 - Needs Improvement</option>
                    </select>
                </label>

                <label style="display: block; margin-top: 14px; font-size: 13px; font-weight: bold;">
                    Comment:
                    <textarea id="comment" name="comment" placeholder="Write your feedback or suggestion..." rows="4" required style="width: 100%; margin-top: 6px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 10px; box-sizing: border-box;"></textarea>
                </label>

                <div id="feedbackMessage">
                    <?php if ($serverMessage !== ""): ?>
                        <p class="<?php echo $isSuccess ? 'status-success' : 'status-error'; ?>">
                            <?php echo htmlspecialchars($serverMessage); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 20px; text-align: right;">
                    <button class="primary-button" type="submit">Post Feedback</button>
                </div>
            </form>

            <div class="feedback-list-box">
                <div class="rating-summary">
                    <div>
                        <span class="section-tag" style="margin: 0;">COMMUNITY REVIEWS</span>
                        <h3 style="margin: 4px 0 0; font-size: 20px; color: #2d5a27;">Recent Feedback</h3>
                    </div>
                    <div class="rating-badge">
                        ★ <?php echo $stats["avg_rating"]; ?> / 5 (<?php echo $stats["total_count"]; ?>)
                    </div>
                </div>

                <?php if (empty($feedbackList)): ?>
                    <p class="page-subtitle-text" style="margin: 0;">No feedback submitted yet. Be the first to share your thoughts.</p>
                <?php else: ?>
                    <?php foreach ($feedbackList as $entry): ?>
                        <article class="feedback-card">
                            <div class="feedback-card-header">
                                <strong><?php echo htmlspecialchars($entry["reviewer_name"]); ?></strong>
                                <span class="feedback-stars">
                                    <?php
                                    $stars = (int)$entry["rating"];
                                    echo str_repeat("★", $stars) . str_repeat("☆", max(0, 5 - $stars)) . " (" . $stars . "/5)";
                                    ?>
                                </span>
                            </div>
                            <p class="feedback-comment"><?php echo nl2br(htmlspecialchars($entry["comment"])); ?></p>
                            <small class="feedback-date"><?php echo htmlspecialchars($entry["created_at"]); ?></small>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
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