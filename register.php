<?php
require 'config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){$error='Enter a name, valid email and password of at least 10 characters.';}
 else{try{$s=$pdo->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);$_SESSION['user_id']=(int)$pdo->lastInsertId();$_SESSION['user_name']=$name;$_SESSION['role']='user';header('Location: movies.php');exit;}catch(PDOException $e){$error='That email address is already registered.';}}
}
$pageTitle='Join';require 'includes/header.php';
?>
<div class="auth-wrap"><form class="form-card" method="post"><p class="eyebrow">BECOME PART OF THE COMMUNITY</p><h1>Create account</h1><?php if($error): ?><p class="alert error"><?= e($error) ?></p><?php endif; ?><label>Full name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password (minimum 10 characters)</label><input type="password" name="password" minlength="10" required><button class="btn btn-gold full">Create account</button><p class="muted center">Already a member? <a class="text-link" href="login.php">Sign in</a></p></form></div>
<?php require 'includes/footer.php'; ?>
