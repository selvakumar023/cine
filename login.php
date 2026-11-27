<?php
require 'config.php';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){$s=$pdo->prepare("SELECT * FROM users WHERE email=?");$s->execute([trim($_POST['email']??'')]);$u=$s->fetch();if($u&&password_verify($_POST['password']??'',$u['password_hash'])){$_SESSION['user_id']=(int)$u['id'];$_SESSION['user_name']=$u['name'];$_SESSION['role']=$u['role'];header('Location: '.($u['role']==='admin'?'admin.php':'movies.php'));exit;}else{$error='Email or password is incorrect.';}}
$pageTitle='Sign in';require 'includes/header.php';
?>
<div class="auth-wrap"><form class="form-card" method="post"><p class="eyebrow">WELCOME BACK</p><h1>Sign in</h1><?php if($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn btn-gold full">Sign in</button><p class="muted center">New to CineScope? <a class="text-link" href="register.php">Create an account</a></p></form></div>
<?php require 'includes/footer.php'; ?>
