<?php $pageTitle='Users'; require 'includes/header.php'; require_admin();
$me=$_SESSION['user']['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check(); $uid=(int)$_POST['user_id'];
  if($uid!==$me){
    if($_POST['action']==='role' && in_array($_POST['role'],['user','admin'],true))
      $pdo->prepare("UPDATE users SET role=? WHERE user_id=?")->execute([$_POST['role'],$uid]);
    if($_POST['action']==='delete') $pdo->prepare("DELETE FROM users WHERE user_id=?")->execute([$uid]);
    flash('User updated.');
  } else flash('You cannot modify your own account here.','error');
  redirect('admin_users.php');
}
$users=$pdo->query("SELECT u.user_id,u.username,u.email,u.role,u.created_at,COUNT(r.recipe_id) AS recipes
  FROM users u LEFT JOIN recipes r ON r.user_id=u.user_id GROUP BY u.user_id ORDER BY u.created_at DESC")->fetchAll();
$top=$pdo->query("SELECT r.title,COUNT(*) AS times_planned FROM meal_plan_items i JOIN recipes r ON r.recipe_id=i.recipe_id
  GROUP BY r.recipe_id ORDER BY times_planned DESC LIMIT 5")->fetchAll(); ?>
<h1>User management</h1>
<table><tr><th>Username</th><th>Email</th><th>Role</th><th>Recipes</th><th>Joined</th><th></th></tr>
<?php foreach($users as $u): ?><tr>
<td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><span class="badge"><?= e($u['role']) ?></span></td>
<td><?= $u['recipes'] ?></td><td><?= e($u['created_at']) ?></td>
<td><?php if($u['user_id']!=$me): ?><div class="actions" style="margin:0">
  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
    <input type="hidden" name="role" value="<?= $u['role']==='admin'?'user':'admin' ?>"><button class="secondary"><?= $u['role']==='admin'?'Make user':'Make admin' ?></button></form>
  <form method="post" onsubmit="return confirm('Delete user and all their data?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="user_id" value="<?= $u['user_id'] ?>"><button class="danger">Delete</button></form>
</div><?php endif; ?></td></tr><?php endforeach; ?></table>
<h2 style="margin-top:28px">Most planned recipes</h2>
<table><tr><th>Recipe</th><th>Times planned</th></tr>
<?php foreach($top as $t) echo "<tr><td>".e($t['title'])."</td><td>{$t['times_planned']}</td></tr>"; ?></table>
<?php require 'includes/footer.php'; ?>
