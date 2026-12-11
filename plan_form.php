<?php $pageTitle='Meal Plan'; require 'includes/header.php'; require_login();
$uid=$_SESSION['user']['user_id']; $id=(int)($_GET['id']??0);
$plan=['week_start'=>date('Y-m-d',strtotime('monday this week')),'notes'=>''];
if($id){ $s=$pdo->prepare("SELECT * FROM meal_plans WHERE plan_id=? AND user_id=?"); $s->execute([$id,$uid]); $plan=$s->fetch();
  if(!$plan){ flash('Plan not found.','error'); redirect('plans.php'); } }
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $plan=['week_start'=>$_POST['week_start']??'','notes'=>trim($_POST['notes']??'')];
  $d=DateTime::createFromFormat('Y-m-d',$plan['week_start']);
  if(!$d || $d->format('Y-m-d')!==$plan['week_start']) $errors[]='Enter a valid date.';
  if(!$errors){
    if($id){ $pdo->prepare("UPDATE meal_plans SET week_start=?,notes=? WHERE plan_id=? AND user_id=?")->execute([$plan['week_start'],$plan['notes'],$id,$uid]); redirect("plan_view.php?id=$id"); }
    $pdo->prepare("INSERT INTO meal_plans (user_id,week_start,notes) VALUES (?,?,?)")->execute([$uid,$plan['week_start'],$plan['notes']]);
    flash('Plan created. Now add meals.'); redirect('plan_view.php?id='.$pdo->lastInsertId());
  }
} ?>
<div class="card form-narrow"><h1><?= $id?'Edit':'New' ?> meal plan</h1>
<?php foreach($errors as $er) echo "<div class='alert error'>".e($er)."</div>"; ?>
<form method="post"><?= csrf_field() ?>
  <label>Week start (Monday)</label><input type="date" name="week_start" value="<?= e($plan['week_start']) ?>" required>
  <label>Notes</label><textarea name="notes"><?= e($plan['notes']) ?></textarea>
  <div class="actions"><button>Save</button><a class="btn secondary" href="plans.php">Cancel</a></div>
</form></div>
<?php require 'includes/footer.php'; ?>
