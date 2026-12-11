# News Portal using CodeIgniter 4

Student — Dhruva R Mestha  
Registration number — 24UG00350  
Course — ECS303 Web Technologies


## Run on your computer

Requires PHP 8.2 or later with intl, mbstring and mysqli, Composer, and MySQL/MariaDB. XAMPP supplies PHP and MariaDB.

1. Start MySQL from the XAMPP Control Panel.
2. Create an empty database named `newsapp_ci4` in phpMyAdmin.
3. Open a terminal in this project folder and run `composer install`.
4. Copy `.env.example` to `.env`. Set your own database username and password if needed.
5. Run `php spark migrate` and `php spark db:seed NewsSeeder`.
6. Run `php spark serve --host localhost --port 8080`.
7. Open http://localhost:8080/ or http://localhost:8080/login.

Demo username is `dhruva` and password is `News@1234`. T

The public news pages are available to visitors. Register from the login page using a unique username and a password of at least 8 characters. Logging in displays the username, Publish News link and logout button. Any registered user can publish a story with a title, category, summary, content and one of four existing illustrations. Published stories appear immediately in their category and search results. The home page shows the four latest stories.

## Code organisation

`app/Controllers/News.php` handles home, categories, article details and search. `Auth.php` handles login and logout. Models access the `articles` and `users` tables. Views share `app/Views/layout.php`. Styling is in `public/css/style.css`. Migrations create the tables and the seeder adds the demo data.

