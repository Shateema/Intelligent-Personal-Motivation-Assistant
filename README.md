# Intelligent Personal Motivation Assistant

A web-based system that generates personalised motivational messages by combining a user's stored long-term goal with their current mood.

## Quick Setup (XAMPP)

1. Clone or download this repository into your XAMPP `htdocs` folder:
   ```
   htdocs/intelligent-motivation-assistant/
   ```

2. Start Apache and MySQL in the XAMPP Control Panel.

3. Open phpMyAdmin at `http://localhost/phpmyadmin`

4. Click **Import**, select `sql/motivation_db.sql`, and click **Go**.
   - This creates the `motivation_db` database and seeds all 6 mood templates.

5. Open your browser and navigate to:
   ```
   http://localhost/intelligent-motivation-assistant/
   ```

6. Register an account, enter your goal, select a mood, and receive your first message.

## Production Deployment

- Upload all files to your web host's `public_html` (or `www`) directory.
- Create the database via your host's phpMyAdmin and import `motivation_db.sql`.
- Update `db_connect.php` with your production database credentials.
- Ensure PHP 8.0+ and MySQL 8.0+ are available on the server.

## Tech Stack
- **Frontend:** HTML5 · CSS3 · Bootstrap 5 · Vanilla JavaScript (Fetch API)
- **Backend:** PHP 8
- **Database:** MySQL 8.0
- **Dev Environment:** XAMPP

## Tech Features
- **Personalised Intelligence:** Injects user name and primary goal into mood-specific templates.
- **AJAX-Powered:** Instant message generation without page reloads.
- **Secure Authentication:** Password hashing via BCrypt and session protection.
- **Favourites System:** Save and manage messages that resonate with you.
- **Responsive Design:** Mobile-first layout using Bootstrap 5.
