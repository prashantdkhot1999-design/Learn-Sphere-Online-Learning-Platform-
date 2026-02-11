<?php
session_start(); // 🔑 Must be at the very top

// Database Connection
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<html>
<head>
<title>Admin-login</title>
<link rel="shortcut icon" href="images/newLogo.jpg" type="image/x-icon">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
<link href="CSSNEP/styleNEP.css" rel="stylesheet" type="text/css" media="all" />
<script src="JSNEP/sweetalert.min.js"></script>
</head>

<body style="background:url('IMAGES/login-page-bg.jpg');background-repeat:no-repeat; background-size:160%;">

<!--Start of admin-login code-->
<form method="POST" autocomplete="off">

   <img class="login-image" src="IMAGES/login-icon.png" width="60px;">
   <span class="span-text">WELCOME TO ADMIN LOGIN</span>
   <h2><a class="back-link" href="HomeNEP.php"><i class="fas fa-arrow-left"></i></a></h2>

 <div class="login-content">
	<div class="login-form">
		<h2 style="text-align:center; color:purple">LOG-IN</h2> 	
			<div class="input-group">
			     <i class="fas fa-user icon2"></i>
				 <input class="input-field1" type="text" placeholder="Username" name="username" required>
			</div>
			<div class="input-group">
			     <i class="fas fa-lock icon2"></i>
				 <input class="input-field1" type="password" placeholder="Password" name="password" required>			
			</div>
			
			<div class="input-group">
			     <input class="login-button" type="submit" name="login" value="LOGIN"/>		
			</div>
			<div class="input-group">
			     <img src="IMAGES/login-cartoon.jpg" class="login-img" width="350px"/>		
			</div>
	</div>
   </div>
</form>
<!--end of admin-login code --> 

<footer>
  <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
</footer> 

</body>
</html>

<?php
// PHP login logic
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 🔎 Run query
    $sql = "SELECT * FROM admintbl WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['username'] = $username;
        header("Location: AdminNEP/Admin/AdminHomeNEP.php");
        exit;
    } else {
        echo "<script>
                swal('Sorry!!!','Invalid Username OR Password','info');
              </script>";
    }
}
?>
