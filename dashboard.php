<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit();
}
$userId   = (int)$_SESSION["user_id"];
$username = $_SESSION["username"];
$fullName = $_SESSION["full_name"];

function getRows($conn, $sql, $userId) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

$surveys = getRows($conn, "SELECT topics, practices, awareness_level, written_feedback, submitted_at
    FROM surveys WHERE user_id = ? ORDER BY submitted_at DESC, id DESC", $userId);
$totalSurveys = count($surveys);

$rating = getRows($conn, "SELECT AVG(rating) AS average FROM feedback WHERE user_id = ?", $userId);
$average = $rating[0]["average"];

$user = getRows($conn, "SELECT interests FROM users WHERE id = ?", $userId);

$latest = $totalSurveys > 0 ? $surveys[0] : null;

$places = array(
    "climate"   => "Climate change: visit the Green Riyadh parks in Riyadh.",
    "wildlife"  => "Wildlife: visit the nature reserves of AlUla.",
    "marine"    => "Marine life: visit the Red Sea coral reefs.",
    "renewable" => "Renewable energy: discover the clean energy plans of NEOM.",
    "water"     => "Water conservation: visit Al-Ahsa Oasis.",
    "energy"    => "Saving energy: explore the smart city projects in Riyadh.",
    "recycle"   => "Recycling: join a clean-up on the Jeddah waterfront.",
    "trees"     => "Native trees: visit the green mountains of Abha."
);

$answers = $user[0]["interests"];
if ($latest) {
    $answers .= ", " . $latest["topics"] . ", " . $latest["practices"];
}
$answers = str_replace("recycling", "recycle", $answers);
$chosen = explode(", ", $answers);

$recommendations = array();
foreach ($places as $key => $text) {
    if (in_array($key, $chosen)) {
        $recommendations[] = $text;
    }
}

$counts = array("climate" => 0, "wildlife" => 0, "marine" => 0, "renewable" => 0,
                "water" => 0, "energy" => 0, "recycle" => 0, "trees" => 0);
foreach ($surveys as $survey) {
    $items = explode(", ", $survey["topics"] . ", " . $survey["practices"]);
    foreach ($items as $item) {
        if (isset($counts[$item])) {
            $counts[$item]++;
        }
    }
}

$myFeedback = getRows($conn, "SELECT rating, comment FROM feedback
    WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT 1", $userId);

function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Dashboard - Green Horizons</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
            </nav>
            <div>
                <?php if ($username): ?>
                    <span style="color: #2d5a27; margin-right: 12px; font-weight: bold; font-size: 13px;">
                        @<?php echo htmlspecialchars($username); ?>
                    </span>
                <?php else: ?>
                    <a href="signin.php" style="color: #2d5a27; text-decoration: none; margin-right: 15px; font-weight: bold; font-size: 13px;">Sign in</a>
                <?php endif; ?>
                <a href="signup.html" class="primary-button">Join the initiative</a>
            </div>
        </div>
    </header>

    <main class="survey-page">
        <div class="page-header-banner">
            <div class="section-tag-line"><span>MY DASHBOARD</span></div>
            <h1 class="page-title-heading">Welcome, <em class="light-accent-text"><?php echo clean($fullName); ?></em></h1>
        </div>

        <div class="survey-form">
            <h3>My Statistics</h3>
            <p>Surveys submitted: <strong><?php echo $totalSurveys; ?></strong></p>
            <p>Average rating: <strong><?php echo $average === null ? "No ratings yet" : number_format($average, 1) . " / 5"; ?></strong></p>
        </div>
        <br>
        <div class="survey-form">
            <h3>Latest Survey</h3>
            <?php if ($latest) { ?>
                <p><strong>Topics:</strong> <?php echo clean($latest["topics"]); ?></p>
                <p><strong>Practices:</strong> <?php echo clean($latest["practices"]); ?></p>
                <p><strong>Awareness level:</strong> <?php echo clean($latest["awareness_level"]); ?></p>
                <p><strong>Feedback:</strong> <?php echo clean($latest["written_feedback"]); ?></p>
                <p><strong>Date:</strong> <?php echo clean($latest["submitted_at"]); ?></p>
            <?php } else { ?>
                <p>No survey yet. <a href="survey.php">Take the survey</a></p>
            <?php } ?>
        </div>
        <br>
        <div class="survey-form">
            <h3>My Latest Feedback</h3>
            <?php if (count($myFeedback) > 0) { ?>
                <p><strong>Rating:</strong> <?php echo $myFeedback[0]["rating"]; ?> / 5</p>
                <p><strong>Comment:</strong> <?php echo clean($myFeedback[0]["comment"]); ?></p>
            <?php } else { ?>
                <p>No feedback yet. <a href="feedback.php">Add one</a></p>
            <?php } ?>
        </div>
        <br>
        <div class="survey-form">
            <h3>Recommended For You</h3>
            <ul>
                <?php foreach ($recommendations as $text) { ?>
                    <li><?php echo $text; ?></li>
                <?php } ?>
            </ul>
            <?php if (count($recommendations) == 0) { ?>
                <p>Complete the survey to get recommendations.</p>
            <?php } ?>
        </div>
        <br>
        <div class="survey-form">
            <h3>My Interests Chart</h3>
            <canvas id="interestChart"></canvas>
        </div>
    </main>

    <script>
        var labels = <?php echo json_encode(array_keys($counts)); ?>;
        var values = <?php echo json_encode(array_values($counts)); ?>;

        new Chart(document.getElementById("interestChart"), {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{ label: "Times selected", data: values, backgroundColor: "#2d5a27" }]
            },
            options: {
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    </script>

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