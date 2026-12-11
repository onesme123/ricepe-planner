<?php $pageTitle='Home'; require 'includes/header.php';
$stats = null;
if (is_logged_in()) {
  $uid = $_SESSION['user']['user_id'];
  $r = $pdo->prepare("SELECT COUNT(*) FROM recipes WHERE user_id=?"); $r->execute([$uid]);
  $p = $pdo->prepare("SELECT COUNT(*) FROM meal_plans WHERE user_id=?"); $p->execute([$uid]);
  $stats = ['recipes'=>$r->fetchColumn(), 'plans'=>$p->fetchColumn()];
} ?>
<div class="hero">
  <h1>Plan your week. Eat well.</h1>
  <p class="muted">Save your favourite recipes and organise them into weekly meal plans.</p>
  <?php if (!is_logged_in()): ?>
    <a class="btn" href="register.php">Get started</a> <a class="btn secondary" href="login.php">Login</a>
  <?php endif; ?>
</div>
<?php if ($stats): ?>
<div class="grid">
  <div class="card"><h2><?= $stats['recipes'] ?> recipes</h2><a class="btn" href="recipes.php">Manage recipes</a></div>
  <div class="card"><h2><?= $stats['plans'] ?> meal plans</h2><a class="btn" href="plans.php">Manage plans</a></div>
</div>
<?php endif; require 'includes/footer.php'; ?>
