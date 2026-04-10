<?php
require 'config.php';
session_start();
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email']??'';
    $password = $_POST['password']??'';
    $db = db_connect();
    $stmt = $db->prepare('SELECT id,fullname,email,password FROM users WHERE email=?');
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if($row = $res->fetch_assoc()){
        if(password_verify($password, $row['password'])){
            unset($row['password']);
            $_SESSION['user']=$row;
            header('Location: products.php');
            exit;
        } else $errors[]='Invalid credentials.';
    } else $errors[]='Invalid credentials.';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Login</h2>
<?php if(isset($_GET['registered'])) echo '<div class="success">Registration successful. Please login.</div>'; ?>
<?php if($errors) echo '<div class="errors">'.implode('<br>',$errors).'</div>'; ?>
<form method="post">
  <label>Email<input name="email" type="email" required></label><br>
  <label>Password<input name="password" type="password" required></label><br>
  <button type="submit">Login</button>
</form>
</body></html>
