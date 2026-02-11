<?php
session_start();
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

if(isset($_SESSION['username'])){
    $username = $_SESSION['username'];
} else {
    header('location:../../Admin-loginNEP.php');
    exit;
}

// Fetch notifications

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | View Notifications</title>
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
    <div class="collapse show" id="notifyMenu">
        <a href="AddNotificationNEP.php" class="ms-3">➤ Add</a>
        <a href="ViewNotificationNEP.php" class="ms-3 active bg-white text-primary">➤ View</a>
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

<!-- Main Content -->












<div class="content">
    <h2 class="mb-4 text-primary"><i class="fas fa-sticky-note"></i> View Notifications</h2>

    <div class="card p-4">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead>
                <tr>
                    <th>SL.NO</th>
                    <th>Notification</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $sql = "SELECT * FROM addnotification ORDER BY date DESC";
                $res = mysqli_query($conn, $sql);
                
                $rows= mysqli_num_rows($res);
                if($rows<1){
                    echo "<tr><td colspan='10' class='text-danger'>No notes found!</td></tr>";
                } else {
                    $slno=1;
                    while($row=mysqli_fetch_array($res)){
            ?>
                <tr>
                    <form method="post">
                        <input type="hidden" name="n_id" value="<?php echo $row['nf_ID'] ?>">
                        <td><?php echo $slno; ?></td>
                        <td><?php echo $row['notification']; ?></td>
                        <td><?php echo $row['date']; ?></td>
                        
                        <td class="action-btns">
                            <input type="submit" value="Delete" name="delete" class="btn btn-sm btn-danger">
                        </td>
                    </form>
                </tr>
            <?php
                        $slno++;
                    }
                }

                // Delete
                if(isset($_POST['delete'])){
                    $n_id=$_POST['n_id'];
                    $sql3= "DELETE FROM addnotification WHERE nf_ID='$n_id'";
                    $res3= mysqli_query($conn,$sql3);
                    echo $res3 ? "<script>alert('Deleted successfully!');location.reload();</script>"
                               : "<script>alert('Delete failed!');</script>";
                }
            ?>
            </tbody>
        </table>
    </div>
</div>






<!-- Footer -->
<footer>
  <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
