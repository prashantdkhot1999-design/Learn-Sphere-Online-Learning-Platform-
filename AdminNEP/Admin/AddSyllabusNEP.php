<?php
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
session_start();

if(isset($_SESSION['username'])){
	$username=$_SESSION['username'];
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Syllabus</title>
  <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: #0d6efd;
            color: white;
            padding: 20px 15px;
            overflow-y: auto;
        }
        .sidebar .profile-img img {
            width: 90px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .sidebar h5 {
            margin: 0;
            font-weight: 600;
        }
        .sidebar small {
            color: rgba(255,255,255,0.8);
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            margin: 3px 0;
            transition: all 0.3s ease;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .sidebar ul {
            list-style: none;
            padding-left: 20px;
        }
        .main-content {
            margin-left: 260px;
            padding: 40px 30px;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        footer {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 12px 12px 0 0;
            position: fixed;
            bottom: 0;
            left: 260px;
            width: calc(100% - 260px);
        }
        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            footer {
                left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
  <div class="text-center mb-4">
    <img src="IMAGES/login-icon.png" alt="Profile Image" class="img-fluid rounded-circle">
    <h5 class="mt-2"><?php echo $username; ?></h5>
    <small>Developer</small>
  </div>

  <a href="AdminHomeNEP.php"><i class="fas fa-home me-2"></i> Home</a>

  <a data-bs-toggle="collapse" href="#syllabusMenu"><i class="fas fa-book me-2"></i> Syllabus</a>
  <div class="collapse ps-3" id="syllabusMenu">
    <a href="AddSyllabusNEP.php">➕ Add</a>
    <a href="ViewSyllabusNEP.php">👁 View</a>
  </div>

  <a data-bs-toggle="collapse" href="#videoMenu"><i class="fas fa-video me-2"></i> Videos</a>
  <div class="collapse ps-3" id="videoMenu">
    <a href="AddVideoNEP.php">➕ Add</a>
    <a href="ViewVideoNEP.php">👁 View</a>
  </div>

  <a data-bs-toggle="collapse" href="#notesMenu"><i class="fas fa-sticky-note me-2"></i> Notes</a>
  <div class="collapse ps-3" id="notesMenu">
    <a href="AddNotesNEP.php">➕ Add</a>
    <a href="ViewNotesNEP.php">👁 View</a>
  </div>

  <a data-bs-toggle="collapse" href="#qpMenu"><i class="fas fa-file-alt me-2"></i> QP</a>
  <div class="collapse ps-3" id="qpMenu">
    <a href="AddQPNEP.php">➕ Add</a>
    <a href="ViewQPNEP.php">👁 View</a>
  </div>

  <a data-bs-toggle="collapse" href="#notifMenu"><i class="fas fa-bell me-2"></i> Notifications</a>
  <div class="collapse ps-3" id="notifMenu">
    <a href="AddNotificationNEP.php">➕ Add</a>
    <a href="ViewNotificationNEP.php">👁 View</a>
  </div>

  <a href="UsersChart.php"><i class="fas fa-users me-2"></i> Users</a>
  <a href="Queries.php"><i class="fas fa-question-circle me-2"></i> Queries</a>
  <a href="FeedbackChart.php"><i class="fas fa-comment-alt me-2"></i> Feedback</a>

  <a data-bs-toggle="collapse" href="#settingsMenu"><i class="fas fa-cogs me-2"></i> Settings</a>
  <div class="collapse ps-3" id="settingsMenu">
    <a href="ChangePassdNEP.php">🔑 Change Password</a>
    <a href="../../LogoutNEP.php">🚪 Logout</a>
  </div>
</nav>

<!-- Main Content -->
<div class="main-content">
  <div class="d-flex justify-content-between align-items-center mt-3 mb-4">
    <h2 class="fw-bold text-primary"><i class="fas fa-file-alt me-2"></i> Add Syllabus Copies</h2>
  </div>

  <div class="form-container">
    <form method="POST" enctype="multipart/form-data" name="myForm" autocomplete="off">
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Enter Course</label>
          <select name="course" class="form-select">
            <option value="">Select</option>
            <option value="BCom">BCom</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="BA">BA</option>
            <option value="BSc">BSc</option>
            <option value="BSW">BSW</option>
            <option value="Others">Others</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Enter Year</label>
          <input type="text" name="year" class="form-control">
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Enter University</label>
          <select name="university" class="form-select">
            <option value="">Select</option>
            <option value="RCUB">RCUBelagavi</option>
            <option value="KUD">KUDharavad</option>
            <option value="VTU">VTUVelagavi</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Upload Syllabus Copy</label>
          <input type="file" name="syllabuscopy" class="form-control">
        </div>
      </div>

      <div class="text-center">
        <button type="submit" name="addSyllabus" class="btn btn-primary px-4">Add</button>
        <button type="reset" class="btn btn-danger px-4">Reset</button>
      </div>
    </form>
  </div>
</div>

<footer>
  <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php
}
else{
	header('location:../../Admin-loginNEP.php');
}

if(isset($_POST['addSyllabus']))
{
	$course=$_POST['course'];
	$year=$_POST['year'];
	$university=$_POST['university'];
	
	$notes=$_FILES['syllabuscopy']['name'];
	$upload_file=$_FILES['syllabuscopy']['tmp_name'];
	
	$target_file = "syllabus/".$notes;
	
	$notes_info = explode(".", $notes); 
    $notes_type = end($notes_info);
	if($notes_type  == "pdf" or "PDF")
	{
		$notes= trim($notes, ".pdf.PDF");
		$sql="insert into addsyllabus values('', '$course', '$year', '$university', '$notes', '')";
		$res=mysqli_query($conn, $sql);
			
		
		if($res)
		{ 
		   move_uploaded_file($upload_file,$target_file);
			echo "<script>
				alert('Inserted successfully');
			</script>";
		}else{
			echo "<script>
				alert('Not Inserted!!!');
			</script>";
		}
	
    }
	else{
		echo "<script>
				alert('Please select pdf files only');
			</script>";
	}
	  	
}

?>