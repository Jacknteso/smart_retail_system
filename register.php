<?php
require 'config.php';
session_start();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $fullname = trim($_POST['fullname']??'');
    $email = trim($_POST['email']??'');
    $password = $_POST['password']??'';
    if(!$fullname || !$email || !$password) $errors[]='All fields required.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Invalid email.';
    if(empty($errors)){
        $db = db_connect();
        $stmt = $db->prepare('SELECT id FROM users WHERE email=?');
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows>0){ $errors[]='Email exists.'; }
        else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $db->prepare('INSERT INTO users (fullname,email,password) VALUES (?,?,?)');
            $ins->bind_param('sss',$fullname,$email,$hash);
            $ins->execute();
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Register</h2>
<?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
<form method="post" action="">
  <label>Full name<input name="fullname" required></label><br>
  <label>Email<input name="email" type="email" required></label><br>
  <label>Password<input name="password" type="password" required></label><br>
  <button type="submit">Register</button>
</form>
<p><a href="login.php">Login</a></p>
</body></html>
