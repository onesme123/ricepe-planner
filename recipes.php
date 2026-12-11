<?php $pageTitle='My Recipes'; require 'includes/header.php'; require_login();
$q=trim($_GET['q']??''); $uid=$_SESSION['user']['user_id'];
$s=$pdo->prepare("SELECT * FROM recipes WHERE user_id=? AND title LIKE ? ORDER BY title");
$s->execute([$uid,"%$q%"]); $rows=$s->fetchAll(); ?>
<div class="toolbar"><h1>My Recipes</h1><a class="btn" href="recipe_form.php">+ New recipe</a></div>
<form method="get" class="toolbar"><input name="q" value="<?= e($q) ?>" placeholder="Search by title..." style="max-width:320px"><button>Search</button></form>
<?php if(!$rows): ?><div class="card muted">No recipes found.</div><?php endif; ?>
<div class="grid">
<?php foreach($rows as $r): ?>
  <div class="card"><h2><?= e($r['title']) ?></h2>
    <p class="muted"><?= e(mb_strimwidth($r['ingredients'],0,90,'…')) ?></p>
    <div class="actions">
      <a class="btn small" href="recipe_view.php?id=<?= $r['recipe_id'] ?>">View</a>
      <a class="btn small" href="recipe_form.php?id=<?= $r['recipe_id'] ?>">Edit</a>
      <form method="post" action="recipe_delete.php" onsubmit="return confirm('Delete this recipe?')">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['recipe_id'] ?>"><button class="danger">Delete</button></form>
    </div></div>
<?php endforeach; ?></div>
<?php require 'includes/footer.php'; ?>
