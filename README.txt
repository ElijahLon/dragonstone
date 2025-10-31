
DragonStone PHP + MySQL Demo
===========================

What you get:
- A responsive PHP e-commerce demo with a Superbalist-like layout and theme (black, white, beige, green).
- Includes: header/footer fragments, product listing, category pages, product detail, cart, checkout, user auth (register/login), admin panel with role-based reports, and animations.
- MySQL scripts for schema and dummy data (sql/schema.sql, sql/data.sql).

Requirements:
- PHP 8+ with mysqli extension
- MySQL 5.7+ / MariaDB
- A web host that serves the `public/` directory as document root

Quick setup:
1. Create a MySQL database (e.g., dragonstone).
2. Import SQL files:
   mysql -u root -p dragonstone < sql/schema.sql
   mysql -u root -p dragonstone < sql/data.sql
3. Upload the `public/` folder to your web host (ensure includes are reachable).
4. Edit `public/inc/db.php` and set DB_HOST, DB_USER, DB_PASS, DB_NAME.
5. Access the site: https://your-host/ -> Home
   Admin area: https://your-host/admin/ (login as admin@dragonstone.local / password: adminpass)

Notes:
- This is a demo for learning and prototyping. Before production: secure sessions, add CSRF tokens, validate inputs, use prepared statements everywhere, and integrate a payment gateway.
- If you'd like, I can produce a Docker Compose file to run the app and MySQL locally or on a cloud provider.
