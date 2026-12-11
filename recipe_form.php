<?php $pageTitle='Recipe'; require 'includes/header.php'; require_login();
$uid=$_SESSION['user']['user_id']; $id=(int)($_GET['id']??0);
$recipe=['title'=>'','ingredients'=>'','instructions'=>''];
if ($id) {
  $s=$pdo->prepare("SELECT * FROM recipes WHERE recipe_id=? AND user_id=?"); $s->execute([$id,$uid]);
  $recipe=$s->fetch(); if(!$recipe){ flash('Recipe not found.','error'); redirect('recipes.php'); }
}
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $recipe=['title'=>trim($_POST['title']??''),'ingredients'=>trim($_POST['ingredients']??''),'instructions'=>trim($_POST['instructions']??'')];
  foreach(['title','ingredients','instructions'] as $f) if($recipe[$f]==='') $errors[]=ucfirst($f).' is required.';
  if(!$errors){
    if($id) $pdo->prepare("UPDATE recipes SET title=?,ingredients=?,instructions=? WHERE recipe_id=? AND user_id=?")
                ->execute([$recipe['title'],$recipe['ingredients'],$recipe['instructions'],$id,$uid]);
    else    $pdo->prepare("INSERT INTO recipes (user_id,title,ingredients,instructions) VALUES (?,?,?,?)")
                ->execute([$uid,$recipe['title'],$recipe['ingredients'],$recipe['instructions']]);
    flash($id?'Recipe updated.':'Recipe saved.'); redirect('recipes.php');
  }
} ?>
<div class="card"><h1><?= $id?'Edit':'New' ?> recipe</h1>
<?php foreach($errors as $er) echo "<div class='alert error'>".e($er)."</div>"; ?>
<form method="post"><?= csrf_field() ?>
  <label>Title</label><input name="title" value="<?= e($recipe['title']) ?>" required>
  <label>Ingredients (one per line)</label><textarea name="ingredients" required><?= e($recipe['ingredients']) ?></textarea>
  <label>Instructions</label><textarea name="instructions" required><?= e($recipe['instructions']) ?></textarea>
  <div class="actions"><button>Save</button><a class="btn secondary" href="recipes.php">Cancel</a></div>
</form></div>
<?php require 'includes/footer.php'; ?>
