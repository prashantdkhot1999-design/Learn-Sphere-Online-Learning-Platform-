

<?php
// Database Connection
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>



<html>
<head>
<title>NEP's Academic Assistance</title>
<!--
Setting logo for title bar and image size should be 50X50.
-->
<link rel="shortcut icon" href="images/newLogo.jpg" type="image/x-icon">

<!-- 
viewport to make your website look good on all devices.
width=device-width:Depending on width of the device it takes width.
initial-scale=1.0:sets the initial zoom level when the page is first loaded by the browser.
-->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- 
Linking Externall css file and 
media=all :Used for all media type devices.
-->
<link href="CSSNEP/styleNEP.css" rel="stylesheet" type="text/css" media="all" />
</head>
<body>
<!--header-->
<header>
  <a href="#" class="logo">
         <img class="NEP_logo" src="images/newLogo.jpg"/>Learn Sphere</a>
  
  <div class="navbar">
  <div class="topbutton">
    <a class="active" href="#Home" >🏠 Home</a>
	<a href="aboutNEP.php">👨‍👦‍👦 About-us</a>
	<a href="contactusNEP.php" style="margin-right:20px;">📞 Contact-us</a><br><br>
	<a href="signupNEP.php" style="margin-left:178px; margin-bottom:25px;">📝 Sign-up</a>
   
   <div class="dropdown">
    <button class="dropbtn">🔐 Log-In</button>
    <div class="dropdown-content">
      <a href="Admin-loginNEP.php">Admin</a>
      <a href="User-loginNEP.php">User &nbsp; &nbsp;</a>
    </div>
  </div>
  </div>
  
</div>

</header>
<!-- end of header-->
<!--menu/navigation bar-->
<!--end of menu/navigation bar-->


<!--start of slider css -->
<center>
<div class="slideshow-container">

	<div class="mySlides fade">
	  <div class="numbertext">1 / 3</div>
	  <img src="IMAGES/1.jpg" style="width:100%">
	  <div class="text">Welcome to Learn Sphere</div>
	</div>

	<div class="mySlides fade">
	  <div class="numbertext">2 / 3</div>
	  <img src="IMAGES/2.jpeg" style="width:100%">
	  <div class="text">Welcome to Learn Sphere</div>
	</div>

	<div class="mySlides fade">
	  <div class="numbertext">3 / 3</div>
	  <img src="IMAGES/3.jpeg" style="width:100%">
	  <div class="text">Welcome to Learn Sphere</div>
	</div>

</div>
<br>
<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>

</center>
<script type="text/javascript" src="JSNEP/sliderNEP.js"></script>

<!--end of slider css -->




<!--start of about us --> 

<!--end of about us --> 
<br/><br/><br/>


<!--start of footer -->
<footer>
  <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
</footer> 


<!--end of footer --> 
</body>
</html>
