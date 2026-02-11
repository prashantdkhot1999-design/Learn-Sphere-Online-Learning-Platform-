<?php
session_start();
//Database Connection.
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");
?>


<html>

<head>
	<title>User-login</title>
    <link rel="shortcut icon" href="images/newLogo.jpg" type="image/x-icon">


	<script>
		window.history.forward();
	</script>

	<link rel="shortcut icon" href="IMAGES/favicon1.jpg" type="image/x-icon">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="CSSNEP/styleNEP.css" rel="stylesheet" type="text/css" media="all" />

	<script src="JSNEP/sweetalert.min.js"></script>
	<script src="JSNEP/ValidationNEP's.js"></script>

</head>

<body style="background:url('IMAGES/login-page-bg.jpg');background-repeat:no-repeat; background-size:160%;">

	<!--Start of login code-->
	<form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return form2Validate()" autocomplete="off">

		<img class="login-image" src="IMAGES/login-icon.png" width="60px;">
		<span class="span-text">WELCOME TO USER-LOGIN </span>
		<h2><a class="back-link" href="HomeNEP.php"><i class="fa fa-arrow-left"></i></a></h2>
		<div class="login-content">
			<div class="login-form">
				<h2 style="text-align:center; color:#5499C7">LOG-IN</h2>
				<form>

					<div class="input-group">
						<i class="fas fa-user icon2"></i>
						<input class="input-field1" type="text" placeholder="Mobile No" name="mobile" id="mobile">
					</div>
					<div class="input-group">
						<i class="fas fa-lock icon2"></i>
						<input class="input-field1" type="password" placeholder="Password" name="password" id="password">
					</div>

					<a href="hint.php" class="forgot">Forgot Password?</a>
					<div class="input-group">
						<input class="login-button" type="submit" name="login" value="LOGIN" />
					</div>
					<div class="input-group">
						<img src="IMAGES/user-login.png" class="login-img" width="350px" />
					</div>
				</form>
			</div>
		</div>

		<!--end of login code -->
		<br /><br /><br />


		<!--start of footer -->
		<footer>
			<p>&copy; 2023 NEP's Academic Assistance. All rights reserved.</p>
		</footer>


		<!--end of footer -->
	</form>
</body>

</html>



<?php

if (isset($_POST['login'])) {
	$mobile = $_POST['mobile'];
	$password = $_POST['password'];

	$sql = "select *from userstbl where mobile='$mobile' and password='$password'";
	$result = mysqli_query($conn, $sql);
	$rows = mysqli_num_rows($result);

	if ($rows == 1) {
		$_SESSION['mobile'] = $mobile;
		header('location:UserNEP/User/UserHomeNEP.php');
		exit;
	} else {
		echo "<script>
				swal('Sorry!!!','Invalid Mobile No OR Password','warning')
				</script>";
	}
}

?>