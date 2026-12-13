<!DOCTYPE html>
<?php
session_start();
?>
<html>
<head>
    <meta charset = "utf-8">
    <title>Green Horizons - AI Assistant</title>
    <link rel = "stylesheet" type = "text/css" href = "css/style.css">
    <script type = "text/javascript" src = "js/ai_assistant.js"></script>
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
                <a href="ai_assistant.php" class="active">AI Assistant</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
            </nav>
            <div>
                <?php
                if (isset($_SESSION["username"]) && $_SESSION["username"] != "") {
                    print("<span class='session-user'>@" . htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") . "</span>");
                } else {
                    print("<a href='signin.php' class='signin-link'>Sign in</a>");
                }
                ?>
                <a href="signup.html" class="primary-button">Join the initiative</a>
            </div>
        </div>
    </header>

    <main class = "survey-page">
        <div class = "page-header-banner">
            <div class = "section-tag-line"><span>SMART SUSTAINABILITY GUIDE</span></div>
            <h1 class = "page-title-heading">
                AI Eco-<em class = "light-accent-text">Assistant.</em>
            </h1>
            <p class = "page-subtitle-text">
                Ask our AI sustainability guide about Saudi Vision 2030, the Saudi Green Initiative, or generate personalized eco-recommendations.
            </p>
        </div>

        <section class = "ai-page-box">
            <div class = "ai-panel">
                <h2>Interactive AI Chatbot</h2>
                <p>Ask about Saudi Vision 2030, the Saudi Green Initiative, tree planting, or daily sustainability.</p>

                <div class = "quick-list">
                    <button type = "button" id = "q1Btn" class = "quick-btn">Saudi Green Initiative</button>
                    <button type = "button" id = "q2Btn" class = "quick-btn">10 Billion Trees</button>
                    <button type = "button" id = "q3Btn" class = "quick-btn">Daily Eco Habits</button>
                    <button type = "button" id = "q4Btn" class = "quick-btn">Eco Destinations</button>
                </div>

                <div id = "chatArea" class = "chat-area">
                    <div class = "msg-bot">
                        <strong>GREEN HORIZONS AI:</strong><br>
                        <?php
                        if (isset($_SESSION["full_name"]) && $_SESSION["full_name"] != "") {
                            print("Welcome back, <strong>" . $_SESSION["full_name"] .
                                  "</strong>! Ask me about Saudi Vision 2030, renewable energy, tree planting, or sustainable habits.");
                        } else {
                            print("Hello! I am the Green Horizons AI Assistant. Ask me about Saudi Vision 2030, the Saudi Green Initiative, or everyday sustainability.");
                        }
                        ?>
                    </div>
                </div>

                <form id = "aiChatForm" method = "post" action = "#">
                    <input id = "aiQuestionInput" class = "ai-input" type = "text" maxlength = "250" placeholder = "Type your sustainability question...">
                    <button id = "aiAskBtn" class = "primary-button" type = "submit">Ask AI</button>
                    <div id = "aiChatError" class = "status-error"></div>
                </form>
            </div>

            <div class = "ai-panel">
                <h2>Smart Eco-Advisor</h2>
                <p>Choose your interest area and awareness level to get a tailored recommendation.</p>

                <form id = "aiAdvisorForm" method = "post" action = "#">
                    <label for = "interestSelect"><strong>Primary Interest Area:</strong></label>
                    <select id = "interestSelect" name = "interestSelect" class = "ai-select">
                        <option value = "">-- Choose an interest --</option>
                        <option value = "culture">Culture &amp; Heritage</option>
                        <option value = "nature">Nature &amp; Adventure</option>
                        <option value = "renewable">Renewable Energy &amp; Smart Cities</option>
                        <option value = "conservation">Water &amp; Recycling Conservation</option>
                    </select>

                    <label for = "levelSelect"><strong>Awareness Level:</strong></label>
                    <select id = "levelSelect" name = "levelSelect" class = "ai-select">
                        <option value = "">-- Choose your level --</option>
                        <option value = "Beginner">Beginner</option>
                        <option value = "Intermediate">Intermediate</option>
                        <option value = "Advanced">Advanced</option>
                    </select>

                    <button id = "advisorBtn" class = "primary-button" type = "submit">Generate Recommendation</button>
                    <div id = "advisorError" class = "status-error"></div>
                </form>

                <div id = "advisorResult" class = "rec-output">
                    <strong>AI Tip:</strong> Select your interest and level above, or complete the <a href = "survey.php">Green Survey</a> to see your profile analytics.
                </div>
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