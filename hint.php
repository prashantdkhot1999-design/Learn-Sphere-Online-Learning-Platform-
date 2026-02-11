

<?php
//Database Connection.
 $conn = mysqli_connect("localhost:3307","root","","nep_sdb");


?>


<html>
<head>
<title>Forgot Password</title>

<link rel="shortcut icon" href="IMAGES/favicon1.jpg" type="image/x-icon">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="CSSNEP/styleNEP.css" rel="stylesheet" type="text/css" media="all" />
 <script src="JSNEP/sweetalert.min.js"></script>
 <script src="JSNEP/ValidationNEP's.js"></script>
</head>
<body style="background:url('IMAGES/login-page-bg.jpg');background-repeat:no-repeat; background-size:160%;">

<!--Start of hint code-->

   <img class="login-image" src="IMAGES/login-icon.png" width="60px;">
   <span  class="span-text">Enter Accurate Hint </span>
   <h2><a class="back-link" href="User-LoginNEP.php"><i class="fa fa-arrow-left"></i></a></h2>
 <div class="login-content2">
	<div class="login-form">
		<h2 style="text-align:center; color:#5499C7; border-bottom:1px solid; width:38%; margin-left:250px; padding-bottom:10px">Forgot Password</h2> 
		<form method="post" enctype="multipart/form-data" name="myForm" onsubmit="return hintValidate()" autocomplete="off">	
		
			<div class="input-group2">
			     <i class="fas fa-envelope-square"></i>
				 <input type="text" name="email" id="email" placeholder="Enter your e-mail..." >
			</div>
			<div class="input-group2">
			     <i class="fas fa-user-shield"></i>
				 <input type="text" name="hint" id="hint" placeholder="Who is your role model...?">			
			</div>
			
			<div class="input-group2">
			     <input type="submit" name="verify" value="Verify"/>		
			</div>
		</form>	
	</div>
   </div>


      <!--end of hint code --> 
<br/><br/><br/>


<!--start of footer -->
<footer>
  <p>&copy; 2023 NEP's Academic Assistance. All rights reserved.</p>
</footer> 


<!--end of footer --> 
</body>
</html>


<?php
if(isset($_POST['verify'])){	
	$email=$_POST['email'];
	$hint=$_POST['hint'];			
	$sql="select *from userstbl where email='$email'";
	$res= mysqli_query($conn,$sql);
	$num=mysqli_num_rows($res);
	if($num<1){
		echo "<script> swal('Sorry','No Data Found','error') </script>";
	}
	
	else{
		$row=mysqli_fetch_array($res);
		$dbhint=$row['hint'];
		$dbmail=$row['email'];
		$dbpasswd=$row['password'];
		
		if($dbhint == $hint)
		{
			echo "<script> swal('Successful','Your Password is: $dbpasswd','success') </script>";
		}else{
			echo "</script> swal('Fail','Email or Hint is incorrect','error') </script>";
		}

	}
}				
?>