<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

if(isset($_SESSION['username'])){
    $username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Question Paper</title>
  <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">

    <!-- CSS -->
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

    <script src="JSAdmin/ValidationAdmin.js"></script>
</head>
<body>
    <!-- Main container -->
    <div class="video-container">
        <div class="video-header">
            <h1>Add Question Paper</h1>
        </div>
        
        <div class="video-body">
            <fieldset>
                <legend>QP Information</legend>
                <div class="Video-form">
                    <form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return form4Validate()" autocomplete="off">
                        <div class="row1">
                            <div class="col1">
                                <label for="subject">Subject</label>
                                <input type="text" name="subject" id="subject">
                            </div>
                            
                            <div class="col1">
                                <label for="course">Course</label><center>
                                <select name="course" id="course">
                                    <option value="">Select</option>
                                    <option value="BCom">BCom</option>
                                    <option value="BCA">BCA</option>
                                    <option value="BBA">BBA</option>
                                    <option value="BA">BA</option>
                                    <option value="BSc">BSc</option>
                                    <option value="BSW">BSW</option>
                                    <option value="Others">Others</option>
                                </select></center>
                            </div>
                        </div>

                        <div class="row1">
                            <div class="col1">
                                <label for="year">Year</label>
                                <input type="text" name="year" id="year">
                            </div>
                            <div class="col1">
                                <label for="sem">Semester</label>
                                <input type="text" name="sem" id="sem">
                            </div>
                        </div>

                        <div class="row1">
                            <div class="col1">
                                <label for="university">University</label>
                                <input type="text" name="university" id="university">
                            </div>
                            <div class="col1">
                                <label for="qp">Upload QP (PDF only)</label>
                                <input type="file" name="qp" id="qp" accept=".pdf">
                            </div>
                        </div>

                        <div class="row1">
                            <div class="col1"></div>
                            <div class="col1">
                                <input type="submit" name="addqp" value="Add" class="btn-submit"/>         
                                <input type="reset" value="Reset" class="btn-reset"/>          
                            </div>
                        </div>
                    </form>
                </div>
            </fieldset>
        </div>
    </div>

    <!-- Sidebar -->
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

    <a data-bs-toggle="collapse" href="#notesMenu"><i class="fas fa-sticky-note"></i> Notes <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="notesMenu">
        <a href="AddNotesNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewNotesNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#qpMenu"><i class="fas fa-file-alt"></i> QP <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse show" id="qpMenu">
        <a href="AddQPNEP.php" class="ms-3 active bg-white text-primary">➤ Add</a>
        <a href="ViewQPNEP.php" class="ms-3">➤ View</a>
    </div>

    <a data-bs-toggle="collapse" href="#notifyMenu"><i class="fas fa-bell"></i> Notifications <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="notifyMenu">
        <a href="AddNotificationNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewNotificationNEP.php" class="ms-3">➤ View</a>
    </div>

    <a href="UsersChart.php"><i class="fas fa-users"></i> Users</a>
    <a href="FeedbackChart.php"><i class="fas fa-comments"></i> Feedback</a>
    <a data-bs-toggle="collapse" href="#settingsMenu"><i class="fas fa-cogs"></i> Settings <i class="fas fa-chevron-down float-end"></i></a>
    <div class="collapse" id="settingsMenu">
        <a href="ChangePassdNEP.php" class="ms-3">➤ Change Password</a>
        <a href="../../LogoutNEP.php" class="ms-3">➤ Logout</a>
    </div>
</div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.dropdown-toggle').click(function(){ 
                $(this).next('.dropdown').slideToggle();
            });
        });
    </script>

    <footer>
        <p>&copy; 2023 Learn Sphere. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
} else {
    header('location:../../Admin-loginNEP.php');
}

// Insert QP
if(isset($_POST['addqp'])){
    $subject = $_POST['subject'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $sem = $_POST['sem'];
    $university = $_POST['university'];
    
    $qp = $_FILES['qp']['name'];
    $upload_file = $_FILES['qp']['tmp_name'];
    $target_file = "qps/".$qp;

    $qp_info = pathinfo($qp);
    $qp_type = strtolower($qp_info['extension']);

    if($qp_type == "pdf"){
        $sql = "INSERT INTO addqp (subject, course, year, sem, university, qp) 
                VALUES ('$subject', '$course', '$year', '$sem', '$university', '$qp')";
        $res = mysqli_query($conn, $sql);
        
        if($res){
            move_uploaded_file($upload_file, $target_file);
            echo "<script>alert('Inserted successfully');</script>";
        } else {
            echo "<script>alert('Not Inserted!');</script>";
        }
    } else {
        echo "<script>alert('Please upload PDF files only!');</script>";
    }
}
?>
