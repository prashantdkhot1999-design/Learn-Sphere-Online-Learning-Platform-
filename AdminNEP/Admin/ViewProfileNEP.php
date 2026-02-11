<?php

session_start();
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
if(isset($_SESSION['username'])){
	$username=$_SESSION['username'];
?>

<html>
	<head>
        <title>Admin Home Page</title>
          <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">

		<!-- Bootstrap + FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
            padding-bottom: 100px; /* give space for footer */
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
        .form-control {
            min-width: 200px;
            padding: .4rem .6rem;
            font-size: 0.9rem;
        }
    </style>
	</head>
	
	
	<body>
	<div class="right-bar">
		<span style="color:cadetblue; font-size:40px;"><i class="fas fa-user"></i>ADMIN</span>
		</div>
	 <div class="side-bar">
	   <div class="profile-img">
		<img src="IMAGES/login-icon.png">
		<h5>Tejas Gondhali</h5>
		<h5>Developer</h5>
	   </div>
	      
	   <!--Profile CODE ENDED HERE-->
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
    <div class="collapse show" id="qpMenu">
        <a href="AddQPNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewQPNEP.php" class="ms-3 active bg-white text-primary">➤ View</a>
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
    <div class="collapse" id="settingsMenu">
        <a href="ChangePassdNEP.php" class="ms-3">➤ Change Password</a>
        <a href="../../LogoutNEP.php" class="ms-3">➤ Logout</a>
    </div>
</div>
	</div>
	 
	
	
	
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	
	
	
	<!--start of footer -->
<footer>
  <p>&copy; 2023 NEP's Academic Assistance. All rights reserved.</p>
</footer> 
<!--end of footer --> 
	</body>
</html>

<?php
}
else{
	header('location:../../Admin-loginNEP.php');
}
?>