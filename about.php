<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>About Us - Green Horizons</title>
    <meta name="description" content="Meet the student developers behind Green Horizons and explore their profiles and academic background.">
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
            <a href="about.php" class="active">About Us</a>
            <a href="feedback.php">Feedback</a>
        </nav>
        <div>
            <?php
            if (isset($_SESSION["username"])) {
                print("<span class='session-user'>@" . htmlspecialchars($_SESSION["username"]) . "</span>");
            } else {
                print("<a href='signin.php' class='signin-link'>Sign in</a>");
            }
            ?>
            <a href="signup.html" class="primary-button">Join the initiative</a>
        </div>
    </div>
    </header>

    <main class="survey-page">
        <div class="page-header-banner">
            <div class="section-tag-line"><span>OUR TEAM</span></div>
            <h1 class="page-title-heading">
                About <em class="light-accent-text">Green Horizons.</em>
            </h1>
            <p class="page-subtitle-text">
                Developed by CCIS students at Imam Mohammad Ibn Saud Islamic University to promote environmental awareness and Saudi Vision 2030.
            </p>
        </div>

        <section class="about-section">
            <span class="section-tag">DEVELOPER PROFILES</span>
            <h2 style="font-family: 'DM Serif Display', serif; font-size: 34px; font-weight: 400; margin: 6px 0 0;">
                Meet the <em>developers</em>
            </h2>

            <div class="slideshow-container">
                <div class="cv-slide fade-slide">
                    <h3>Developer 1: Wejdan</h3>
                    <ul>
                        <li><strong>Degree / Major:</strong> B.Sc. in Computer Information Systems (CCIS, IMSIU)</li>
                        <li><strong>Interests:</strong> UI consistency, authentication workflows, relational databases</li>
                        <li><strong>Role:</strong> Unified layout, documentation, and Sign-up &amp; Sign-in system</li>
                    </ul>
                </div>

                <div class="cv-slide fade-slide">
                    <h3>Developer 2: Munira</h3>
                    <ul>
                        <li><strong>Degree / Major:</strong> B.Sc. in Computer Information Systems (CCIS, IMSIU)</li>
                        <li><strong>Interests:</strong> Interactive web forms, PHP/MySQL backend, user feedback systems</li>
                        <li><strong>Role:</strong> About Us page, Survey persistence, and Ratings &amp; Feedback</li>
                    </ul>
                </div>

                <div class="cv-slide fade-slide">
                    <h3>Developer 3: Reema</h3>
                    <ul>
                        <li><strong>Degree / Major:</strong> B.Sc. in Computer Information Systems (CCIS, IMSIU)</li>
                        <li><strong>Interests:</strong> AI assistants, data visualization, personalized dashboards</li>
                        <li><strong>Role:</strong> AI feature and Smart Personalized Dashboard</li>
                    </ul>
                </div>

                <a class="prev-btn" onclick="plusSlides(-1)" title="Previous">&#10094;</a>
                <a class="next-btn" onclick="plusSlides(1)" title="Next">&#10095;</a>
            </div>

            <div class="dots-container">
                <span class="slide-dot" onclick="currentSlide(1)"></span>
                <span class="slide-dot" onclick="currentSlide(2)"></span>
                <span class="slide-dot" onclick="currentSlide(3)"></span>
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
                <a href="about.php">About Us</a>
                <a href="feedback.php">Feedback</a>
                <a href="ai_assistant.php">AI Assistant</a>
                <a href="dashboard.php">Dashboard</a>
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

    <script>
        var slideIndex = 1;
        showSlides(slideIndex);

        function plusSlides(n) {
            showSlides(slideIndex += n);
        }

        function currentSlide(n) {
            showSlides(slideIndex = n);
        }

        function showSlides(n) {
            var slides = document.getElementsByClassName("cv-slide");
            var dots = document.getElementsByClassName("slide-dot");
            var i;

            if (slides.length === 0) {
                return;
            }
            if (n > slides.length) {
                slideIndex = 1;
            }
            if (n < 1) {
                slideIndex = slides.length;
            }

            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" active-dot", "");
            }

            slides[slideIndex - 1].style.display = "block";
            if (dots.length >= slideIndex) {
                dots[slideIndex - 1].className += " active-dot";
            }
        }
    </script>
</body>
</html>