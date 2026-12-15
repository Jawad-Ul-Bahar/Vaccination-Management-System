<?php
session_start();
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <title>VaxiCare — Vaccination Management System</title>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="assets/css/vaxicare-admin.css">
     <!--[if lt IE 9]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
	<![endif]-->
    <style>
    body{
        background: linear-gradient(140deg,#0b2a4a,#0b7d6c) !important;
    }
</style>    
</head>
<body>
<?php

?>
    <div class="main-wrapper account-wrapper">
        <div class="account-page">
			<div class="account-center">
				<div class="account-box">
                    <form action="" class="form-signin" method="post">

						<div class="account-logo">
                            <a href="../website-2/index.php" style="text-decoration:none"><span class="vax-admin-brand">VaxiCare<small>Vaccination Management System</small></span></a>
                        </div>
                        <div class="form-group">
                            <label>Username or Email</label>
                            <input type="text" autofocus="" name="email" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="pass" class="form-control">
                        </div>
                        <div class="form-group text-center">
                            <span class="text-muted">Hospital / Admin panel</span>
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" name="submit" class="btn-primary account-btn">Login</button>
                        </div>
                        <div class="text-center register-link">
                           <p>Register as Admin <a href="register.php">Register Now</a></p> 
                            <p>Register as Hospital <a href="hospital_register.php">Register Now</a></p>
                           <p class="text-muted"><small>Demo admin: admin@demo.local / Demo1234!<br>Demo hospital: hospital@demo.local / Demo1234!</small></p>
                        </div>
                    </form>
                </div>
			</div>
        </div>
    </div>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/app.js"></script>
    



<?php
if (isset($_POST['submit'])) {
    $email = trim((string)($_POST['email'] ?? ''));
    $pass = (string)($_POST['pass'] ?? '');
    $vaxCheck = static function ($row, $pass) {
        return $row && (password_verify($pass, $row['password']) || hash_equals((string)$row['password'], $pass));
    };
    $vaxUpgrade = static function ($conn, $table, $id, $stored, $pass) {
        if (!password_get_info($stored)['algo']) {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $up = $conn->prepare("UPDATE `$table` SET password = ? WHERE id = ?");
            $up->bind_param('si', $hash, $id); $up->execute(); $up->close();
        }
    };
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param('s', $email); $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($vaxCheck($admin, $pass)) {
        $vaxUpgrade($conn, 'users', $admin['id'], $admin['password'], $pass);
        session_regenerate_id(true);
        $_SESSION['username'] = $admin['username'];
        $_SESSION['userrole'] = 'admin';
        $_SESSION['user_id'] = (int)$admin['id'];
        header('Location: index.php'); exit;
    }
    $stmt = $conn->prepare("SELECT id, hospital_name, email, password FROM hospitals WHERE email = ? AND status = 'active' LIMIT 1");
    $stmt->bind_param('s', $email); $stmt->execute();
    $hospital = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if ($vaxCheck($hospital, $pass)) {
        $vaxUpgrade($conn, 'hospitals', $hospital['id'], $hospital['password'], $pass);
        session_regenerate_id(true);
        $_SESSION['username'] = $hospital['hospital_name'];
        $_SESSION['userrole'] = 'hospital';
        $_SESSION['user_id'] = (int)$hospital['id'];
        header('Location: index.php'); exit;
    }
    echo "<script>alert('Login failed. Incorrect email or password.');</script>";
}

if (isset($_SESSION['username'])) {
    if ($_SESSION['userrole'] == 'admin') {
        header("Location: index.php");
    } elseif ($_SESSION['userrole'] == 'hospital') {
        header("Location: index.php");
    }
    exit;
}

?>
</body>
<script>
$(document).ready(function() {
        $("form").on("submit", function(e) {
            let isValid = true;
            let emailOrUsername = $("input[name='email']").val().trim();
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailOrUsername === "") {
                alert("Please enter your username or email.");
                isValid = false;
            } else if (emailPattern.test(emailOrUsername) === false && emailOrUsername.length < 3) {
                alert("Please enter a valid username or email.");
                isValid = false;
            }
            let password = $("input[name='pass']").val().trim();
            if (password === "") {
                alert("Please enter your password.");
                isValid = false;
            }
            if (!isValid) {
                e.preventDefault();
            }
        });
    });
</script>
</html>