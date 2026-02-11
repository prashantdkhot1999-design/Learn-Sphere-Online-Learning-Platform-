<?php
//Database Connection.
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");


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
      <img class="NEP_logo" src="images/newLogo.jpg" />NEP's Academic Assistance</a>

    <div class="navbar">
      <div class="topbutton">
        <a href="HomeNEP.php">🏠 Home</a>
        <a class="active" href="aboutNEP.php">👨‍👦‍👦 About-us</a>
        <a href="contactusNEP.php" style="margin-right:20px;">📞 Contact-us</a><br><br>
        <a href="signupNEP.php" style="margin-left:178px; margin-bottom:25px;">📝 Sign-up</a>
        <div class="dropdown">
          <button class="dropbtn">🔐 Log-In</button>
          <div class="dropdown-content">
            <a href="sign.php">Admin</a>
            <a href="sign.php">User &nbsp; &nbsp;</a>
          </div>
        </div>
      </div>
    </div>

  </header>
  <!-- end of header-->
  <!--start of about code -->
  <div class="about-section">
    <h1>About Us Page</h1>
    <p>Some text about who we are and what we do.</p>
    <p>Resize the browser window to see that this page is responsive by the way.</p>
  </div>

  <p style="text-align:center; font-size:50px; font-family:;">Our Team</p>
  <div class="row">


    <div class="column">
      <div class="card">
        <img src="IMAGES/pk.jpeg" alt="" style="width:100%; height:400px;border-radius:50%;">
        <div class="container">
          <h2 class="name">Prashant D khot</h2>
          <p class="title">Developer</p>
          <p>MCA Final year Student at Kle college of engineering and technology , Department of MCA<br>Mob
            No:8867807404</p>
          <p>prashantdkhot1999@gmail.com</p>
          <p><button class="button">Contact</button></p>
        </div>
      </div>
    </div>


  </div>
  <!--menu/navigation bar-->

  <!--end of menu/navigation bar-->
  <!--start of slider css -->


  <!--start of footer -->
  <footer>
    <p>&copy; 2025 NEP's Academic Assistance. All rights reserved.</p>
  </footer>


  <!--end of footer -->
</body>

</html>