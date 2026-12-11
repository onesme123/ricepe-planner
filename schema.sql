-- Online Recipe & Meal Planner  |  52. KWIZERA ONESME — 224006054
CREATE DATABASE IF NOT EXISTS recipe_planner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipe_planner;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE recipes (
  recipe_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  title        VARCHAR(150) NOT NULL,
  ingredients  TEXT NOT NULL,
  instructions TEXT NOT NULL,
  CONSTRAINT fk_recipes_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  INDEX idx_recipes_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE meal_plans (
  plan_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  week_start DATE NOT NULL,
  notes      TEXT NULL,
  CONSTRAINT fk_plans_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  INDEX idx_plans_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE meal_plan_items (
  item_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan_id     INT UNSIGNED NOT NULL,
  recipe_id   INT UNSIGNED NOT NULL,
  day_of_week ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  meal_type   ENUM('Breakfast','Lunch','Dinner','Snack') NOT NULL,
  CONSTRAINT fk_items_plan   FOREIGN KEY (plan_id)   REFERENCES meal_plans(plan_id) ON DELETE CASCADE,
  CONSTRAINT fk_items_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id)  ON DELETE CASCADE,
  INDEX idx_items_plan (plan_id)
) ENGINE=InnoDB;
