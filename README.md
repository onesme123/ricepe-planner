
# video-demo


https://github.com/user-attachments/assets/81f8bc56-dd8c-4a08-9810-3d1ce23968e6



https://github.com/user-attachments/assets/370a0af3-b83b-43d7-8f57-3d0a5ef3e73d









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

https://github.com/user-attachments/assets/54cc62fc-a2cb-49b5-a587-6fdd1ffeb84c



https://github.com/user-attachments/assets/d0f29603-85f8-40e9-a1bc-74c97a3d362b

plans (FK user_id), meal_plan_items (FK plan_id, recipe_id).
All SQL used is listed in `database/queries.sql`.

## Security
Prepared statements (PDO), password_hash/verify, CSRF tokens, output escaping, ownership checks, session ID regeneration.
