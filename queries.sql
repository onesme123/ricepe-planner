-- ===== Main SQL queries used by the application (? = prepared-statement placeholder) =====

-- USERS
INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?);          -- register
SELECT * FROM users WHERE username = ? OR email = ?;                              -- login / duplicate check
SELECT COUNT(*) FROM users;                                                       -- first user becomes admin
SELECT user_id,username,email,role,created_at FROM users ORDER BY created_at DESC;-- admin list
UPDATE users SET role = ? WHERE user_id = ?;                                      -- admin changes role
DELETE FROM users WHERE user_id = ?;                                              -- cascades to recipes/plans

-- RECIPES
INSERT INTO recipes (user_id,title,ingredients,instructions) VALUES (?,?,?,?);
SELECT * FROM recipes WHERE user_id = ? AND title LIKE ? ORDER BY title;          -- list + search
SELECT r.*, u.username FROM recipes r JOIN users u ON u.user_id=r.user_id WHERE r.recipe_id = ?;
UPDATE recipes SET title=?, ingredients=?, instructions=? WHERE recipe_id=? AND user_id=?;
DELETE FROM recipes WHERE recipe_id=? AND user_id=?;

-- MEAL PLANS
INSERT INTO meal_plans (user_id,week_start,notes) VALUES (?,?,?);
SELECT p.*, COUNT(i.item_id) AS total_meals
  FROM meal_plans p LEFT JOIN meal_plan_items i ON i.plan_id=p.plan_id
 WHERE p.user_id=? GROUP BY p.plan_id ORDER BY p.week_start DESC;                 -- list with counts
UPDATE meal_plans SET week_start=?, notes=? WHERE plan_id=? AND user_id=?;
DELETE FROM meal_plans WHERE plan_id=? AND user_id=?;

-- MEAL PLAN ITEMS
INSERT INTO meal_plan_items (plan_id,recipe_id,day_of_week,meal_type) VALUES (?,?,?,?);
SELECT i.item_id,i.day_of_week,i.meal_type,r.recipe_id,r.title
  FROM meal_plan_items i JOIN recipes r ON r.recipe_id=i.recipe_id
 WHERE i.plan_id=?
 ORDER BY FIELD(i.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),
          FIELD(i.meal_type,'Breakfast','Lunch','Dinner','Snack');                -- weekly view
DELETE FROM meal_plan_items WHERE item_id=? AND plan_id=?;

-- REPORTS
SELECT u.username, COUNT(r.recipe_id) AS recipes FROM users u
  LEFT JOIN recipes r ON r.user_id=u.user_id GROUP BY u.user_id ORDER BY recipes DESC;   -- recipes per user
SELECT r.title, COUNT(*) AS times_planned FROM meal_plan_items i
  JOIN recipes r ON r.recipe_id=i.recipe_id GROUP BY r.recipe_id ORDER BY times_planned DESC LIMIT 5; -- top recipes
