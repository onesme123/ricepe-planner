<?php $pageTitle='Plan'; require 'includes/header.php'; require_login();
$uid=$_SESSION['user']['user_id']; $id=(int)($_GET['id']??0);
$s=$pdo->prepare("SELECT * FROM meal_plans WHERE plan_id=? AND user_id=?"); $s->execute([$id,$uid]); $plan=$s->fetch();
if(!$plan){ flash('Plan not found.','error'); redirect('plans.php'); }

if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  if(($_POST['action']??'')==='add'){
    $rid=(int)$_POST['recipe_id']; $day=$_POST['day_of_week']??''; $meal=$_POST['meal_type']??'';
    $own=$pdo->prepare("SELECT 1 FROM recipes WHERE recipe_id=? AND user_id=?"); $own->execute([$rid,$uid]);
    if($own->fetch() && in_array($day,DAYS,true) && in_array($meal,MEALS,true)){
      $pdo->prepare("INSERT INTO meal_plan_items (plan_id,recipe_id,day_of_week,meal_type) VALUES (?,?,?,?)")->execute([$id,$rid,$day,$meal]);
      flash('Meal added.');
    } else flash('Invalid meal selection.','error');
  } elseif(($_POST['action']??'')==='remove'){
    $pdo->prepare("DELETE FROM meal_plan_items WHERE item_id=? AND plan_id=?")->execute([(int)$_POST['item_id'],$id]);
    flash('Meal removed.');
  }
  redirect("plan_view.php?id=$id");
}
$items=$pdo->prepare("SELECT i.item_id,i.day_of_week,i.meal_type,r.recipe_id,r.title FROM meal_plan_items i
  JOIN recipes r ON r.recipe_id=i.recipe_id WHERE i.plan_id=?
  ORDER BY FIELD(i.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),
           FIELD(i.meal_type,'Breakfast','Lunch','Dinner','Snack')");
$items->execute([$id]); $byDay=[]; foreach($items->fetchAll() as $it) $byDay[$it['day_of_week']][]=$it;
$rec=$pdo->prepare("SELECT recipe_id,title FROM recipes WHERE user_id=? ORDER BY title"); $rec->execute([$uid]); $recipes=$rec->fetchAll(); ?>
<div class="toolbar"><h1>Week of <?= e($plan['week_start']) ?></h1><a class="btn secondary" href="plans.php">← All plans</a></div>
<?php if($plan['notes']): ?><p class="muted pre"><?= e($plan['notes']) ?></p><?php endif; ?>

<div class="card"><h2>Add a meal</h2>
<?php if(!$recipes): ?><p class="muted">You need a recipe first. <a href="recipe_form.php">Create one</a>.</p>
<?php else: ?>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add">
  <div class="grid">
    <div><label>Recipe</label><select name="recipe_id"><?php foreach($recipes as $r) echo "<option value='{$r['recipe_id']}'>".e($r['title'])."</option>"; ?></select></div>
    <div><label>Day</label><select name="day_of_week"><?php foreach(DAYS as $d) echo "<option>$d</option>"; ?></select></div>
    <div><label>Meal</label><select name="meal_type"><?php foreach(MEALS as $m) echo "<option>$m</option>"; ?></select></div>
  </div><div class="actions"><button>Add to plan</button></div>
</form><?php endif; ?></div>

<table><tr><th style="width:140px">Day</th><th>Meals</th></tr>
<?php foreach(DAYS as $d): ?><tr><td><strong><?= $d ?></strong></td><td>
  <?php if(empty($byDay[$d])) echo "<span class='muted'>—</span>"; else foreach($byDay[$d] as $it): ?>
    <div class="actions" style="margin:0 0 6px;align-items:center">
      <span class="badge"><?= e($it['meal_type']) ?></span>
      <a href="recipe_view.php?id=<?= $it['recipe_id'] ?>"><?= e($it['title']) ?></a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="item_id" value="<?= $it['item_id'] ?>">
        <button class="danger" style="padding:2px 8px">✕</button></form>
    </div>
  <?php endforeach; ?></td></tr><?php endforeach; ?></table>
<?php require 'includes/footer.php'; ?>
