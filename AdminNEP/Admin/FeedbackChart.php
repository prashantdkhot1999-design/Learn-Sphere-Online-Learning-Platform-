<?php

session_start();

$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    ?>

    <html>

    <head>
        <title>Admin Home Page</title>
  <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">

        <!-- Bootstrap & Icons -->
        <link rel="stylesheet" type="text/css" href="CSS/admin_style.css" />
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
                top: 0;
                left: 0;
                width: 250px;
                height: 100%;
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
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            }

            footer {
                text-align: center;
                padding: 15px;
                background: #0d6efd;
                color: white;
                position: fixed;
                bottom: 0;
                left: 250px;
                right: 0;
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


        <div class="sidebar">
            <div class="text-center mb-4">
                <img src="IMAGES/login-icon.png" width="80" class="rounded-circle mb-2">
                <h5 class="mb-0"><?php echo $username; ?></h5>
                <small>Developer</small>
            </div>
            <a href="AdminHomeNEP.php"><i class="fas fa-home"></i> Home</a>
            <a data-bs-toggle="collapse" href="#syllabusMenu"><i class="fas fa-book"></i> Syllabus <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="syllabusMenu">
                <a href="AddSyllabusNEP.php" class="ms-3">➤ Add</a>
                <a href="ViewSyllabusNEP.php" class="ms-3">➤ View</a>
            </div>

            <a data-bs-toggle="collapse" href="#videoMenu"><i class="fas fa-video"></i> Videos <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="videoMenu">
                <a href="AddVideoNEP.php" class="ms-3">➤ Add</a>
                <a href="viewVideoNEP.php" class="ms-3">➤ View</a>
            </div>

            <a data-bs-toggle="collapse" href="#notesMenu"><i class="fas fa-sticky-note"></i> Notes <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="notesMenu">
                <a href="AddNotesNEP.php" class="ms-3">➤ Add</a>
                <a href="ViewNotesNEP.php" class="ms-3 active bg-white text-primary">➤ View</a>
            </div>

            <a data-bs-toggle="collapse" href="#qpMenu"><i class="fas fa-file-alt"></i> QP <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="qpMenu">
                <a href="AddQPNEP.php" class="ms-3">➤ Add</a>
                <a href="ViewQPNEP.php" class="ms-3">➤ View</a>
            </div>

            <a data-bs-toggle="collapse" href="#notifyMenu"><i class="fas fa-bell"></i> Notifications <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="notifyMenu">
                <a href="AddNotificationNEP.php" class="ms-3">➤ Add</a>
                <a href="ViewNotificationNEP.php" class="ms-3">➤ View</a>
            </div>

            <a href="UsersChart.php"><i class="fas fa-users"></i> Users</a>
            <a href="FeedbackChart.php"><i class="fas fa-comments"></i> Feedback</a>
            <a data-bs-toggle="collapse" href="#settingsMenu"><i class="fas fa-cogs"></i> Settings <i
                    class="fas fa-chevron-down float-end"></i></a>
            <div class="collapse" id="settingsMenu">
                <a href="ChangePassdNEP.php" class="ms-3">➤ Change Password</a>
                <a href="../../LogoutNEP.php" class="ms-3">➤ Logout</a>
            </div>
        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" />
        </script>

        <script>
            $(document).ready(function () {
                $('.dropdown-toggle').click(function () {
                    $(this).next('.dropdown').slideToggle();
                });
            });

        </script>
        <div class="content">
            <div class="view-bar">
                <b style="margin-left:100px; font-size:25px; color:firebrick;">Feedback CHART</b>
            </div>
            <form method="post">
                <div class="view-video">
                    <table border="1px" class="view-table">
                        <tr>
                            <th>SL.NO</th>
                            <th>NAME</th>
                            <th>E-MAIL</th>
                            <th>MESSAGE</th>
                            <th>REPLY</th>
                            <th>Action</th>
                        </tr>

                        <?php

                        $numsql = "select *from feedback";
                        $resnum = mysqli_query($conn, $numsql);
                        $rows = mysqli_num_rows($resnum);
                        if ($rows < 1) {
                            echo "
					<tr>
						<td colspan='6'>no such data here !!!</td>
					</tr>
					";

                        } else {
                            $slno = 1;
                            while ($row = mysqli_fetch_array($resnum)) {


                                ?>


                                <tr>
                                    <form method="post">
                                        <input type="hidden" name="f_id" value="<?php echo $row['f_ID'] ?>">
                                        <td><?php echo $slno; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['message']; ?></td>
                                        <td><input type="text" name="replymsg"></td>
                                        <td><input type="submit" name="sendreply" value="Send" style="width:90px"></td>
                                    </form>
                                </tr>
                                <?php

                                $slno = $slno + 1;
                            }
                        }


                        if (isset($_POST['sendreply'])) {
                            $rep = $_POST['replymsg'];
                            $f_ID = $_POST['f_id'];
                            $sql1 = "update feedback set replymsg='$rep' where f_ID='$f_ID'";
                            $res1 = mysqli_query($conn, $sql1);
                            if ($res1) {
                                echo "<script>
						alert('successfully sent');
						</script>";
                            } else {
                                echo "<script>
						alert('oops!!!');
					</script>";
                            }
                        }


                        ?>

                    </table>
                </div>
            </form>
        </div>
        <!--start of footer -->
        <footer>
            <p>&copy; 2025 Learn Sphere. All rights reserved.</p>
        </footer>
        <!--end of footer -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>

    <?php
} else {
    header('location:../../Admin-loginNEP.php');
}



?>