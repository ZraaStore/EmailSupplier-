<?php
session_start();
if(isset($_SESSION['login'])){
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<style>
body{font-family:Arial;background:#f2f2f2;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:white;padding:30px;border-radius:10px;width:300px;}
input{width:100%;padding:8px;margin:8px 0;}
button{width:100%;padding:8px;background:#4e73df;color:white;border:none;}
</style>
</head>
<body>

<div class="box">
<h3>Login Admin</h3>
<form method="POST">
<input type="text" name="user" placeholder="Username" required>
<input type="password" name="pass" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
    if($_POST['user']=="admin" && $_POST['pass']=="12345"){
        $_SESSION['login']=true;
        header("Location: dashboard.php");
    }else{
        echo "Login gagal!";
    }
}
?>
</div>

</body>
</html>
