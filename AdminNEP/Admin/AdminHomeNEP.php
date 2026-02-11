<?php
session_start(); // Must be first

$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Count queries
$notes     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM addnotes"));
$videos    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM addvideos"));
$qp        = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM addqp"));
$syllabus  = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM addsyllabus"));
$users     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM userstbl"));
$queries   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM queries"));
$feed      = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM feedback"));

if (!isset($_SESSION['username'])) {
    header('Location: ../../Admin-loginNEP.php');
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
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
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform .2s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    footer {
	  bottom:0;
      text-align: center;
	  position: fixed;
	  width: 100%;
      padding: 15px;
	  margin-left:-109px;
      margin-top: 20px;
	  margin-bottom:0px;
      background: #0d6efd;
      color: white;
      border-radius: 12px 12px 0 0;
    }

	/* footer
{
   bottom:0;
   padding-top:10px;
   margin-left:279px;
   border-radius:0px;
   position: fixed;
   margin-bottom:0px;
   width: 100%;
   background-color: black;
   color: white;
} */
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
        <h2 class="fw-bold text-primary"><i class="fas fa-user-shield"></i> Admin Dashboard</h2>
      </div>

      <!-- Dashboard Stats -->
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card text-center p-3">
            <i class="fas fa-users fa-3x text-primary"></i>
            <h4 class="mt-2"><?php echo $users; ?></h4>
            <p class="text-muted">Users</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <i class="fas fa-question-circle fa-3x text-warning"></i>
            <h4 class="mt-2"><?php echo $queries; ?></h4>
            <p class="text-muted">Queries</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center p-3">
            <i class="fas fa-comments fa-3x text-success"></i>
            <h4 class="mt-2"><?php echo $feed; ?></h4>
            <p class="text-muted">Feedback</p>
          </div>
        </div>
      </div>

      <div class="row g-4 mt-1">
        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="fab fa-youtube fa-3x text-danger"></i>
            <h4 class="mt-2"><?php echo $videos; ?></h4>
            <p class="text-muted">Videos</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="fas fa-clipboard fa-3x text-info"></i>
            <h4 class="mt-2"><?php echo $qp; ?></h4>
            <p class="text-muted">QP</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="fas fa-sticky-note fa-3x text-success"></i>
            <h4 class="mt-2"><?php echo $notes; ?></h4>
            <p class="text-muted">Notes</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center p-3">
            <i class="fas fa-tasks fa-3x text-danger"></i>
            <h4 class="mt-2"><?php echo $syllabus; ?></h4>
            <p class="text-muted">Syllabus</p>
          </div>
        </div>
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
