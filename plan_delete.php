<?php require 'includes/db.php'; require_login(); csrf_check();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $pdo->prepare("DELETE FROM meal_plans WHERE plan_id=? AND user_id=?")->execute([(int)$_POST['id'],$_SESSION['user']['user_id']]);
  flash('Plan deleted.');
}
redirect('plans.php');
