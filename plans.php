<?php $pageTitle='Meal Plans'; require 'includes/header.php'; require_login();
$s=$pdo->prepare("SELECT p.*,COUNT(i.item_id) AS total_meals FROM meal_plans p
  LEFT JOIN meal_plan_items i ON i.plan_id=p.plan_id WHERE p.user_id=? GROUP BY p.plan_id ORDER BY p.week_start DESC");
$s->execute([$_SESSION['user']['user_id']]); $rows=$s->fetchAll(); ?>
<div class="toolbar"><h1>Weekly Meal Plans</h1><a class="btn" href="plan_form.php">+ New plan</a></div>
<?php if(!$rows): ?><div class="card muted">No meal plans yet.</div><?php endif; ?>
<?php if($rows): ?><table><tr><th>Week starting</th><th>Notes</th><th>Meals</th><th></th></tr>
<?php foreach($rows as $p): ?>
<tr><td><?= e($p['week_start']) ?></td><td><?= e($p['notes']) ?></td><td><span class="badge"><?= $p['total_meals'] ?></span></td>
<td><div class="actions" style="margin:0">
  <a class="btn small" href="plan_view.php?id=<?= $p['plan_id'] ?>">Open</a>
  <a class="btn small" href="plan_form.php?id=<?= $p['plan_id'] ?>">Edit</a>
  <form method="post" action="plan_delete.php" onsubmit="return confirm('Delete this plan?')"><?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $p['plan_id'] ?>"><button class="danger">Delete</button></form>
</div></td></tr>
<?php endforeach; ?></table><?php endif; ?>
<?php require 'includes/footer.php'; ?>
