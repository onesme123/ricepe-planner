<?php $pageTitle='Login'; require 'includes/header.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $id=trim($_POST['identity']??''); $pass=$_POST['password']??'';
  $s=$pdo->prepare("SELECT * FROM users WHERE username=? OR email=?"); $s->execute([$id,$id]); $u=$s->fetch();
  if ($u && password_verify($pass,$u['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user']=['user_id'=>$u['user_id'],'username'=>$u['username'],'role'=>$u['role']];
    redirect('index.php');
  }
  $error='Invalid username/email or password.';
} ?>
<div class="card form-narrow"><h1>Login</h1>
<?php if($error) echo "<div class='alert error'>".e($error)."</div>"; ?>
<form method="post"><?= csrf_field() ?>
  <label>Username or email</label><input name="identity" required>
  <label>Password</label><input type="password" name="password" required>
  <div class="actions"><button>Login</button></div>
</form></div>
<?php require 'includes/footer.php'; ?>
