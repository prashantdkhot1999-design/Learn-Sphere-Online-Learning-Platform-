
<?php

session_start();
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
if(isset($_SESSION['mobile'])){
	$mobile=$_SESSION['mobile'];
?>

<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Learn Sphere</title>
  <link rel="shortcut icon" href="../../../images/newLogo.jpg" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="CSS/ComponentsCSS.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
</head>
<body>



<!-- Header code Start here -->
<div class="header">
	<div class="topHeader">
		<span style="font-size:61px; margin-left:200px;">Welcome to</span> 
		<span style="font-size:40px; margin-left:30px;">Learn</span> 
		<span style="font-size:40px; margin-left:30px">Sphere</span>
		
		<a href="" style="text-decoration:none;"><span style="margin-left:550px; font-size:50px; color:lightgray;"><i class="fas fa-user"></i></span><br>
		<p style="margin-left:1395px;font-size:19px;color:white;font-style:cursive;margin-top:-6px;">Profile<p></a>
	</div>
</div>
<!-- Header code End here -->



<!-- Middleheader2 components code start here -->
<div class="middleHeader2">
		<div class="second-bar2">
			<div class="column2" style="padding-top:30px;">
				<a href="">BCom&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>
				<a href="">BCA&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>
				<a href="">BBA&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>
			</div>
			
		</div>
	
		<div class="second-bar2">
			<div class="column2" style="padding-top:30px;">
				<a href="">&nbsp;&nbsp;BA&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>&nbsp;&nbsp;&nbsp;
				<a href="">BSc&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>&nbsp;&nbsp;
				<a href="">BSW&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>
			</div>
		</div>
		<div class="second-bar2">
			<div class="column2" style="padding-top:30px;">
				<a href="">Others&nbsp;&nbsp;&nbsp;<i class="fas fa-arrow-circle-right" style="color:gray; font-size:34px;"></i></a>
			</div>
		</div>
</div>
<!-- Middleheader2 components code end here -->



</body>
</html>

<?php
}
else{
	header('location:../../../User-loginNEP.php');
}
?>