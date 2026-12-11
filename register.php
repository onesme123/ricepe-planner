<?php $pageTitle='Register'; require 'includes/header.php';
$errors=[]; $username=$email='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check();
  $username=trim($_POST['username']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  if (strlen($username)<3) $errors[]='Username must be at least 3 characters.';
  if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email.';
  if (strlen($pass)<6) $errors[]='Password must be at least 6 characters.';
  if (!$errors) {
    $s=$pdo->prepare("SELECT 1 FROM users WHERE username=? OR email=?"); $s->execute([$username,$email]);
    if ($s->fetch()) $errors[]='Username or email already in use.';
  }
  if (!$errors) {
    $role = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn()==0 ? 'admin' : 'user'; // first user = admin
    $pdo->prepare("INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)")
        ->execute([$username,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);
    flash('Account created. Please log in.'); redirect('login.php');
  }
} ?>
<div class="card form-narrow"><h1>Create account</h1>
<?php foreach($errors as $er) echo "<div class='alert error'>".e($er)."</div>"; ?>
<form method="post"><?= csrf_field() ?>
  <label>Username</label><input name="username" value="<?= e($username) ?>" required>
  <label>Email</label><input type="email" name="email" value="<?= e($email) ?>" required>
  <label>Password</label><input type="password" name="password" required>
  <div class="actions"><button>Register</button></div>
</form></div>
<?php require 'includes/footer.php'; ?>
