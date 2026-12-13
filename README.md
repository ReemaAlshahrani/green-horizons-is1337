# Green Horizons

Green Horizons is a web application focused on environmental awareness and sustainable everyday habits, aligned with the Saudi Green Initiative and Saudi Vision 2030.

## Key Features
- **Informational Pages:** Educational sustainability content and initiative overview.
- **Authentication & Sessions:** User registration, sign-in, and session handling.
- **Green Survey:** Multi-step sustainability survey capturing environmental topics, sustainable practices, awareness level, and written feedback.
- **AI Assistant & Eco-Advisor:** Interactive sustainability Q&A and personalized recommendations.
- **Personal Dashboard:** User statistics, latest survey and feedback summaries, tailored recommendations, and an interests bar chart built with Chart.js.
- **Feedback Page:** User ratings and comments stored in the database.

## Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript, Chart.js
- **Backend:** PHP (MySQLi)
- **Database:** MySQL (`green_horizons_db`)

## How to Run Locally
1. Install and start a local server stack such as **XAMPP** or **Laragon**, and enable **Apache** and **MySQL**.
2. Place the project folder inside your server root directory (for example, `htdocs/green-horizons`).
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database named `green_horizons_db`, and import `database.sql`.
4. Verify database connection settings in `db_connect.php` (`host`: `localhost`, `user`: `root`, `password`: `""`, `database`: `green_horizons_db`).
5. Open the project in your browser via `http://localhost/<project-folder>/`.

## Project Structure
- `index.html`, `sustainable.html`, `signup.html` — Static/entry web pages
- `survey.php`, `ai_assistant.php`, `dashboard.php`, `feedback.php`, `about.php`, `signin.php` — Dynamic PHP pages
- `db_connect.php` — Database connection script
- `database.sql` — MySQL database export
- `css/`, `js/`, `images/`, `videos/` — Stylesheets, scripts, and media assets