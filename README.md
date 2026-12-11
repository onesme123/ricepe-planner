
# video-demo


https://github.com/user-attachments/assets/81f8bc56-dd8c-4a08-9810-3d1ce23968e6

# Online Recipe & Meal Planner
Student: 52. KWIZERA ONESME — 224006054
Stack: PHP 8+ (PDO), MySQL/MariaDB, plain CSS.

## Setup (XAMPP / WAMP)
1. Unzip into `htdocs/recipe-planner` (XAMPP) or `www/recipe-planner` (WAMP).
2. Start Apache + MySQL. Open phpMyAdmin -> Import -> `database/schema.sql`.
3. Check credentials in `includes/db.php` (default root / empty password).
4. Visit http://localhost/recipe-planner/ and register. The FIRST account becomes admin.

## Entities
users, recipes (FK user_id), meal_

plans (FK user_id), meal_plan_items (FK plan_id, recipe_id).
All SQL used is listed in `database/queries.sql`.

## Security
Prepared statements (PDO), password_hash/verify, CSRF tokens, output escaping, ownership checks, session ID regeneration.
