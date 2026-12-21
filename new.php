<?php

session_start();
require_once __DIR__ . '/config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    require 'db.php'; 
    
    $x = $pdo->prepare("SELECT * FROM `users` WHERE email = ?");
    $x->execute([$email]);
    $u = $x->fetch();
    
    if ($u && password_verify($pass, $u['password_hash'])) {
       
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];
        $_SESSION['user_role'] = $u['role']; 
        
        header("Location: index.php");
        exit(); 
    } else {
        echo 'البيانات غير صحيحة';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    
<form action="" method="post">
    <input type="email" name="email" placeholder="البريد الإلكتروني" required> <br> <br>
    <input type="password" name="password" placeholder="كلمة المرور" required> <br> <br>
    <button type="submit" name="login">login</button>
</form>

</body>
</html>