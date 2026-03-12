<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ⭐ NEW — Backend validation: phone must be digits only
    if (!preg_match('/^[0-9]+$/', $phone)) {
        $err = "Phone number must contain digits only.";
    } else {

        $stmt = $mysqli->prepare('INSERT INTO users (name,address,phone,email,password) VALUES (?,?,?,?,?)');
        $stmt->bind_param('sssss', $name, $address, $phone, $email, $pass);

        if ($stmt->execute()) {
            header('Location: login.php?registered=1');
            exit;
        } else {
            $err = 'Registration failed: ' . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Register</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<h2>Register</h2>
<?php if(isset($err)) echo '<p class="error">'.htmlspecialchars($err).'</p>'; ?>

<form method="post">
<label>Name</label>
<input name="name" required>

<label>Email</label>
<input name="email" type="email" required>

<label>Phone</label>
<!-- ⭐ NEW — Frontend validation -->
<input name="phone" type="text" pattern="[0-9]+" title="Numbers only" required>

<label>Address</label>
<input name="address">

<label>Password</label>
<input name="password" type="password" required>

<button type="submit">Register</button>
</form>

<p>Already have account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
