<?php

session_start();
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
if(isset($_SESSION['username'])){
	$username=$_SESSION['username'];
?>


<html>
	<head>
		<title>Admin Home Page</title>
		  <link rel="shortcut icon" href="../../images/logoNEP.jpg" type="image/x-icon">
		<link rel="stylesheet" type="text/css" href="CSS/admin_style.css"/>
		<!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f9ff, #cbebff);
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 250px; height: 100%;
            background: #0d6efd;
            padding: 20px;
            color: #fff;
            overflow-y: auto;
        }
        .sidebar a {
            text-decoration: none;
            color: #fff;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            margin: 5px 0;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .content {
            margin-left: 270px;
            padding: 30px;
        }
        .card {
            backdrop-filter: blur(15px);
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #0d6efd;
            color: white;
            position: fixed;
            bottom: 0; left: 250px; right: 0;
        }
        table th {
            background: #0d6efd;
            color: white;
        }
        .action-btns input {
            margin: 2px;
        }
    </style>
	</head>
	
	
	<body>
	<div class="right-bar">
		<span style="color:cadetblue; font-size:40px;"><i class="fas fa-user"></i>ADMIN</span>
	</div>
	 <div class="sidebar">
    <div class="text-center mb-4">
        <img src="IMAGES/login-icon.png" width="80" class="rounded-circle mb-2">
        <h5 class="mb-0"><?php echo $username; ?></h5>
        <small>Developer</small>
    </div>
    <a href="AdminHomeNEP.php"><i class="fas fa-home"></i> Home</a>

    <a data-bs-toggle="collapse" href="#syllabusMenu"><i class="fas fa-book"></i> Syllabus <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="syllabusMenu">
        <a href="AddSyllabusNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewSyllabusNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#videoMenu"><i class="fas fa-video"></i> Videos <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="videoMenu">
        <a href="AddVideoNEP.php" class="ms-3">➤ Add</a>
        <a href="viewVideoNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#notesMenu"><i class="fas fa-book-open"></i> Notes <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="notesMenu">
        <a href="AddNotesNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewNotesNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#qpMenu"><i class="fas fa-sticky-note"></i> QP <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="qpMenu">
        <a href="AddQPNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewQPNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#notifyMenu"><i class="fas fa-bell"></i> Notifications <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="notifyMenu">
        <a href="AddNotificationNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewNotificationNEP.php" class="ms-3">➤ View</a>
    </div>

    <a href="UsersChart.php"><i class="fas fa-users"></i> Users</a>
    <a href="Queries.php"><i class="fas fa-question-circle"></i> Queries</a>
    <a href="FeedbackChart.php"><i class="fas fa-comments"></i> Feedback</a>

    <a data-bs-toggle="collapse" href="#settingsMenu"><i class="fas fa-cogs"></i> Settings <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse show" id="settingsMenu">
        <a href="ChangePassdNEP.php" class="ms-3 active bg-white text-primary">➤ Change Password</a>
        <a href="../../LogoutNEP.php" class="ms-3">➤ Logout</a>
    </div>
</div>
	 
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"/></script>
	
	<script>
	$(document).ready(function() 
	{
            $('.dropdown-toggle').click(function() 
            { 
                $(this).next('.dropdown').slideToggle();
           });
       });
	
	</script>
	
	
	
 <form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return PassValidate()" autocomplete="off">
	<div class="Main-passd-container">
		<div class="passd-container">
			<h1>Change Password</h1>
			<input type="password" name="oldpasswd" id="oldpasswd" placeholder="Enter old password..."/><br><br>
			<input type="password" name="newpasswd" id="newpasswd" placeholder="Enter new password..."/><br><br>
			<input type="password" name="confirmpasswd" id="confirmpasswd" placeholder="Re-Enter new password..."/><br><br>
			<input type="submit" name="confirm" value="Confirm"/>
			<input type="Reset" value="Reset"/>
		</div>
	</div>
	</form>
	
	
	
	<!--start of footer -->
<footer>
  <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
</footer> 
<!--end of footer --> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	</body>
</html>

<?php


if(isset($_POST['confirm']))
{
	$sql = "select * from admintbl where username='$username'";
	$res = mysqli_query($conn,$sql);
	$row = mysqli_fetch_array($res);
		$password=$row['password'];
		$oldpasswd=$_POST['oldpasswd'];
		$newpasswd=$_POST['newpasswd'];
		$confirmpasswd=$_POST['confirmpasswd'];
		
		if($oldpasswd==$password){
			if($newpasswd==$confirmpasswd){
				$sql2= "update admintbl set password='$confirmpasswd' where username='$username'";
				$res2= mysqli_query($conn,$sql2);
				if($res2)
				{
					echo "<script>";
					echo "alert('Password Changed')";
					echo "</script>";
					
				}else{
					echo "<script>";
					echo "alert('Incorrect Confirm Password')";
					echo "</script>";
				}
		
			}
			
		}else{
				echo "<script>";
				echo "alert('Wrong Old Password')";
				echo "</script>";
			}
	}
		
		


?>

<?php
}
else{
	header('location:../../Admin-loginNEP.php');
}

?>


<script>
function PassValidate()
{
	var oldpass = document.getElementById('oldpasswd').value;
	var newpass = document.getElementById('newpasswd').value;
	var confirmpass = document.getElementById('confirmpasswd').value;
	//password validation
		if(oldpass=="")
		{
			alert( "No blank Old password is allowed" );
            return false;
		}
		if(newpass=="")
		{
			alert( "No blank new password is allowed" );
            return false;
		}
		if(confirmpass=="")
		{
			alert( "No blank confirm password is allowed" );
            return false;
		}
		
}
		//password validation end here

</script>