<?php require_once __DIR__ . '/db.php'; ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Recipe & Meal Planner') ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header class="topbar"><div class="container nav">
  <a class="brand" href="index.php">🍲 MealPlanner</a>
  <nav>
  <?php if (is_logged_in()): ?>
    <a href="recipes.php">My Recipes</a>
    <a href="plans.php">Meal Plans</a>
    <?php if (is_admin()): ?><a href="admin_users.php">Users</a><?php endif; ?>
    <span class="user">👤 <?= e($_SESSION['user']['username']) ?></span>
    <a class="btn small" href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a><a class="btn small" href="register.php">Register</a>
  <?php endif; ?>
  </nav>
</div></header>
<main class="container">
<?= flash() ?>
