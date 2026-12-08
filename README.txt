# StyleMate - Dress Suggestion Website

## Technologies
HTML, CSS, JavaScript, PHP and MySQL. (JavaScript is used in the browser; PHP handles server-side requests.)

## Features
- No registration or login.
- Filter by gender, occasion, season and style.
- Outfit suggestions are fetched from MySQL using PHP.
- Responsive layout for mobile and desktop.

## Run using XAMPP
1. Install and start Apache and MySQL in XAMPP.
2. Copy the `dress_suggestion_website` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` using the Import tab.
5. If your MySQL username/password is different, update `db.php`.
6. Open `http://localhost/dress_suggestion_website/`.

## Three-tier architecture
1. Presentation tier: `index.php`, `style.css`, `script.js` (user interface).
2. Application tier: `suggestions.php`, `db.php` (validation, filtering and database connection).
3. Data tier: MySQL database `dress_suggestion`, table `outfits`.

Note: The project uses JavaScript (not Java) for browser-side interactions, alongside PHP for backend logic.
