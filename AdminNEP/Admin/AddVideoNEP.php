<?php
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
session_start();

if(!isset($_SESSION['username'])){
    header('location:../../Admin-loginNEP.php');
    exit;
}
$username=$_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Videos</title>
  <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: #0d6efd;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 10px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .form-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        footer {
            bottom:0;
            text-align: center;
            position: fixed;
            width: 100%;
            padding: 15px;
            margin-left:-109px;
            margin-bottom:0px;
            background: #0d6efd;
            color: white;
            border-radius: 12px 12px 0 0;
        }
    </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 sidebar">
      <div class="text-center mb-4">
        <img src="IMAGES/login-icon.png" class="img-fluid rounded-circle" width="100" alt="Profile">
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
        <a href="viewVideoNEP.php">👁 View</a>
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
    <main class="col-md-9 col-lg-10 px-4">
      <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h2 class="fw-bold text-primary"><i class="fas fa-video"></i> Add Videos</h2>
      </div>

      <div class="form-container">
        <form method="POST" enctype="multipart/form-data" name="myForm" autocomplete="off">
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Enter Title</label>
              <input type="text" name="title" class="form-control">
            </div>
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
                <option value="Assistance">Assistance</option>
                <option value="Others">Others</option>
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Enter Semester</label>
              <input type="text" name="sem" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Enter Year</label>
              <input type="text" name="year" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Upload Video</label>
              <input type="file" name="video" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Created By</label>
              <input type="text" name="creator" class="form-control">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">YouTube Link</label>
              <input type="text" name="link" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Steps</label>
              <textarea name="steps" rows="3" class="form-control"></textarea>
            </div>
          </div>

          <div class="text-center">
            <button type="submit" name="addvideos" class="btn btn-primary px-4">Add</button>
            <button type="reset" class="btn btn-danger px-4">Reset</button>
          </div>
        </form>
      </div>

      <footer class="mt-4">
        <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
      </footer>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
if(isset($_POST['addvideos']))
{
    $title=$_POST['title'];
    $course=$_POST['course'];
    $sem=$_POST['sem'];
    $year=$_POST['year'];
    $creator=$_POST['creator'];
    $link=$_POST['link'];
    $steps=$_POST['steps'];
    
    $video=$_FILES['video']['name'];
    $upload_file=$_FILES['video']['tmp_name'];
    
    $target_file = "videos/".$video;
    
    $video_info = explode(".", $video); 
    $video_type = end($video_info);
    if($video_type  == "mp4")
    {
        $sql="insert into addvideos values('','$title', '$course', '$sem','$year', '$video', '$creator','$link', '$steps')";
        $res=mysqli_query($conn, $sql);
            
        if($res)
        { 
            move_uploaded_file($upload_file,$target_file);
            echo "<script>alert('Inserted successfully');</script>";
        }else{
            echo "<script>alert('Not Inserted!!!');</script>";
        }
    }
    else{
        echo "<script>alert('Please select mp4 videos only');</script>";
    }  
}
?>
