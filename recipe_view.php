<?php $pageTitle='Recipe'; require 'includes/header.php'; require_login();
$s=$pdo->prepare("SELECT r.*,u.username FROM recipes r JOIN users u ON u.user_id=r.user_id WHERE r.recipe_id=? AND (r.user_id=? OR ?)");
$s->execute([(int)($_GET['id']??0),$_SESSION['user']['user_id'],is_admin()?1:0]); $r=$s->fetch();
if(!$r){ flash('Recipe not found.','error'); redirect('recipes.php'); } ?>
<div class="card"><h1><?= e($r['title']) ?></h1><p class="muted">By <?= e($r['username']) ?></p>
<h2>Ingredients</h2><p class="pre"><?= e($r['ingredients']) ?></p>
<h2>Instructions</h2><p class="pre"><?= e($r['instructions']) ?></p>
<div class="actions"><a class="btn secondary" href="recipes.php">Back</a><a class="btn" href="recipe_form.php?id=<?= $r['recipe_id'] ?>">Edit</a></div></div>
<?php require 'includes/footer.php'; ?>
