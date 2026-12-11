# News Portal using CodeIgniter 4

Student — Dhruva R Mestha  
Registration number — 24UG00350  
Course — ECS303 Web Technologies

A basic news website using CodeIgniter 4, PHP and MySQL/MariaDB. The pages use plain HTML and a small blue-and-white CSS stylesheet.

## Features

- Home page with four sample stories and photographs.
- Sports, Entertainment and Across the World category pages.
- Full article pages and keyword search.
- Registration, login and logout using hashed passwords and sessions.
- CSRF-protected forms, escaped output and database queries through CodeIgniter models.

## Run on your computer

Requires PHP 8.2 or later with intl, mbstring and mysqli, Composer, and MySQL/MariaDB. XAMPP supplies PHP and MariaDB.

1. Start MySQL from the XAMPP Control Panel.
2. Create an empty database named `newsapp_ci4` in phpMyAdmin.
3. Open a terminal in this project folder and run `composer install`.
4. Copy `.env.example` to `.env`. Set your own database username and password if needed.
5. Run `php spark migrate` and `php spark db:seed NewsSeeder`.
6. Run `php spark serve --host localhost --port 8080`.
7. Open http://localhost:8080/ or http://localhost:8080/login.

Demo username is `dhruva` and password is `News@1234`. These are local demonstration credentials. Set a private password before hosting publicly. Running the seeder again preserves existing users and avoids duplicate sample stories.

The public news pages are available to visitors. Register from the login page using a unique username and a password of at least 8 characters. Logging in displays the username, Publish News link and logout button. Any registered user can publish a story with a title, category, summary, content and one of four existing illustrations. Published stories appear immediately in their category and search results. The home page shows the four latest stories.

## Code organisation

`app/Controllers/News.php` handles home, categories, article details and search. `Auth.php` handles login and logout. Models access the `articles` and `users` tables. Views share `app/Views/layout.php`. Styling is in `public/css/style.css`. Migrations create the tables and the seeder adds the demo data.

## Scope

This is the basic version requested for the project. The broader course rubric also includes admin CRUD, four roles, publishing, moderated comments, a REST API, a jQuery client and deployment evidence. Those features are pending.

The four articles are fictional demonstration content. Photos are illustrative.

## References

- W3Schools HTML tutorial — https://www.w3schools.com/html/
- W3Schools CSS navigation — https://www.w3schools.com/css/css_navbar_horizontal.asp
- CodeIgniter 4 guide — https://codeigniter.com/user_guide/
- Photo sources are listed in `public/images/SOURCES.md`.

