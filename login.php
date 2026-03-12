<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email=$_POST['email']; $pass=$_POST['password'];
    $stmt = $mysqli->prepare('SELECT user_id, password FROM users WHERE email = ?');
    $stmt->bind_param('s',$email);
    $stmt->execute(); $stmt->bind_result($uid,$hash);
    if ($stmt->fetch() && password_verify($pass,$hash)) {
        $_SESSION['user_id']=$uid;
        header('Location: index.php'); exit;
    } else {
        $err='Invalid credentials';
    }
}
$registered = isset($_GET['registered']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h2>Login</h2>
<?php if($registered) echo '<p class="success">Registered successfully. Please login.</p>'; ?>
<?php if(isset($err)) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
<label>Email</label><input name="email" type="email" required>
<label>Password</label><input name="password" type="password" required>
<button type="submit">Login</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
</div></body></html>
