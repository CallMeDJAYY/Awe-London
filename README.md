# Awe London — PHP & MySQL Nail Studio Web Application

## Folder Structure
- `index.php` — Login & registration gate redirects authenticated users to `home.php`)
- `home.php` — Main landing page, GBP treatment menu, and live estimator
- `lookbook.php` — Filterable editorial nail gallery with lightbox modal
- `booking.php` — Full CRUD appointment booking and management (Create, Read, Update, Delete)
- `contact.php` — Studio contact form stored in MySQL
- `logout.php` — Session termination
- `database.sql` — MySQL schema for `users`, `bookings`, and `contact_messages`
- `includes/db.php` — PDO MySQL connection with prepared statements
- `includes/auth.php` — Session guard and HTML escaping helper
- `includes/header.php` & `includes/footer.php` — Shared responsive navigation, footer, and estimator drawer
- `css/style.css` — Responsive styles, transitions, and CSS tooltips
- `js/app.js` — Interactive menu filtering, localStorage estimator sync, gallery lightbox, and image fallbacks

## Setup (XAMPP / Localhost)
1. Copy the `awe-london` folder into `htdocs/`.
2. Open **phpMyAdmin** and import `database.sql`.
3. Update `includes/db.php` if your MySQL username/password differs from `root` / `""`.
4. Open `https://awe-london.onrender.com/home.php`, register an account, and sign in.
