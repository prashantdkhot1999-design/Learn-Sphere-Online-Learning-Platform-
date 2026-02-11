

<?php
//Database Connection.
 $conn = mysqli_connect("localhost:3307","root","","nep_sdb");
  
  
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>

<script src="JSNEP/sweetalert.min.js"></script>

</head>
<body>
<!--header-->
<header>
  <a href="#" class="logo">
         <img class="NEP_logo" src="images/logoNEP.jpg"/>NEP's Academic Assistance</a>
  
  <div class="navbar">
  <div class="topbutton">
    <a href="HomeNEP.php" >🏠 Home</a>
	<a href="aboutNEP.php">👨‍👦‍👦 About-us</a>
	<a class="active" href="contactusNEP.php" style="margin-right:20px;">📞 Contact-us</a><br><br>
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

<!--Start of contact-->

<div  class="mid">
</div >
<div class="container1">
      <div class="content1">
	  
	  <div class="left-side">
			  <div class="address details">
					<i class="fas fa-map-marker-alt" ></i>
					<div class="topic">Address</div>
					<div class="text-one">Kore Nagar,</div>
					<div class="text-two">Chikodi</div>
			  </div>
			 
			 <div class="phone details">
					<i class="fas fa-phone-alt"></i>
					<div class="topic">Phone</div>
					<div class="text-one">+91 9164282725</div>
					<div class="text-two">+91 9035325794</div>
					<div class="text-two">+91 7411311577</div>
			 </div>
			 
			 <div class="email details">
				<i class="fas fa-envelope"></i>
				<div class="topic">Email</div>
				<div class="text-one">academicassistance@gmail.com</div>
				<div class="text-two">info.academicassistance@gmail.com</div>
			 </div>
        </div>
		<!--Left side is closed-->
	  
        <div class="right-side">
          <div class="topic-text">Send us a message</div>
         
     	  <p>If you have any work from me or any types of quries related to my tutorial, you can send me message from here. It's my pleasure to help you.</p>
          
		  <form method="POST">
				<div class="input-box">
				  <input type="text" name="username" placeholder="Enter your name" />
				</div>
				
				<div class="input-box">
				  <input type="text" name="email" placeholder="Enter your email" />
				</div>
				
				<div class="input-box message-box">
				  <textarea name="message" placeholder="Enter your message"></textarea>
				</div>
				
				<div class="button">
				  <input type="submit" name="send" value="Send" />
				</div>
			  
		  </form>
		  
        </div>
		<!-- Right side is closed-->
      
	  </div><!-- content1 is closed-->
    </div><!-- Container1 is closed-->




<!--start of footer -->
<footer>
  <p>&copy; 2023 NEP's Academic Assistance. All rights reserved.</p>
</footer> 


<!--end of footer --> 
</body>
</html>

<?php

//query insertion code
  if(isset($_POST['send']))
	
  {
	  $username = $_POST['username'];
	  $email = $_POST['email'];
	  $message = $_POST['message'];
	  
	  $sql = "insert into queries values('$username','$email','$message')";
	  $result = mysqli_query($conn,$sql);
	  if($result)
	  {
		  echo "<script>
			     swal('Thank You','Query Send Successfully','success');
				 </script>";
	  }else
	  {
		  echo "<script>
			     swal('Oops!!','Something went wrong','error');
				 </script>";
	  }
  }


?>
