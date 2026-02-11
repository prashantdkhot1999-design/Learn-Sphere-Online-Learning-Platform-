
<?php

session_start();
//Database Connection.
 $conn = mysqli_connect("localhost:3307","root","","nep_sdb");

if(isset($_SESSION['mobile'])){
	$mobile=$_SESSION['mobile'];
?>

<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NEP's Academic Assistance</title>
  <link rel="shortcut icon" href="../../images/newLogo.jpg" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="CSS/UserStyleCSS.css">
 <script src="JS/UserNEP.js"></script>
  
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
  <link href="font-awesome.min.css" rel="stylesheet">
  
 <script src="../../JSNEP/sweetalert.min.js"></script>
 <script src="user/JS/jquery-3.7.0.min.js"></script>
	<script>
		function showHelpPage()
		{
		   document.querySelector('.help-main').classList.add('ViewHelp');
		}function removeHelpPage()
		{
		   document.querySelector('.help-main').classList.remove('ViewHelp');
		}
	</script>
</head>

<body onload="showData()">
<!-- Header code start here -->

<div class="header">
	<div class="topHeader">
		<span style="font-size:61px; margin-left:200px;">Welcome to</span> 
				<span style="font-size:40px; margin-left:30px;">Learn</span> 
				<span style="font-size:40px; margin-left:30px">Sphere</span>
		<a onclick="closeChangePassd();RemoveViewFeedBack(); RemoveNotification();removeFeedback(); removeHelpPage();viewProfile()" style="text-decoration:none;"><span style="margin-left:550px; font-size:50px; color:lightgray;"><i class="fas fa-user"></i></span>
		<p style="margin-left:1395px;font-size:19px;color:black;font-style:cursive; margin-top:-10px;">Profile</p></a>
	
	</div>
	
	
	
<!-- Middleheader components code start here -->
	<div class="middleHeader">
		<div class="second-bar">
			<a href="InnerComponent/AcademicNEP.php"><div class="column">
				<p>Syllabus</p>
			</div></a>
		</div>
	
		<div class="second-bar">
			<a href="InnerComponent/QPNEP.php"><div class="column" style="padding-top:12px;">
				<p>Question<br>Paper</p>
			</div></a>
		</div>
		<div class="second-bar">
			<a href="InnerComponent/VideoHomeNEP.php"><div class="column">
				<p>VIDEOS</p></a>
			</div>
		</div>
	
		<div class="second-bar">
			<a href="InnerComponent/NotesNEP.php"><div class="column">
				<p>NOTES</p></a>
			</div>
		</div>
	</div>
<!-- Middleheader components code End here -->




<!-- Bottom navigation bar code start here -->
  <nav id="navbar">
    <ul id="menu">
		<li><a href><i class="fas fa-home" style="margin-bottom:5px; font-size:30px;"></i><br>Home</a></li>
		<li><a onclick="closeChangePassd();RemoveViewFeedBack(); closeProfile(); removeFeedback(); removeHelpPage(); ShowNotification()"><i class="fas fa-bell" style="margin-bottom:5px; font-size:30px;"></i><br>Notification</a></li>
		<li><a onclick="closeChangePassd();RemoveViewFeedBack();closeProfile(); RemoveNotification(); removeHelpPage(); showFeedBack()"><i class="fas fa-chalkboard-teacher" style="margin-bottom:5px; font-size:30px;"></i><br>Feedback</a></li>
		<li><a onclick="closeChangePassd();RemoveViewFeedBack();closeProfile(); RemoveNotification(); removeFeedback(); showHelpPage()"><i class="fas fa-hands-helping" style="margin-bottom:5px; font-size:30px;"></i><br>Help</a></li>
		<li><a href="../../LogoutNEP.php"><i class="fas fa-sign-out-alt" style="margin-bottom:5px; font-size:30px;"></i><br>Logout</a></li>
	</ul>
  </nav>
<!-- Bottom navigation bar code End here -->

</div>
<!-- Header code End here -->



<!-- Notification code start here -->
	<div class="notification-container">
		<span onclick="RemoveNotification()" style="cursor:pointer;">X</span>
		<h1>Notifications</h1>
		<div class="middleHeader">
		
		<?php
			$sql="select * from addnotification";
			$res = mysqli_query($conn,$sql);
			$row= mysqli_num_rows($res);



			if($row<1)
				{
					echo "<div class='column'>
				<p>OOps!! There is no new notifications</p><br>
			</div>";

				}
				else
				{
					$slno=1;
					while($rows2=mysqli_fetch_array($res))
					{
				?>
				
			<div class="second-bar">
				<div class="column">
					<p><?php echo $rows2['notification']; ?></p><br>
				</div>
				<div class="date">
					<span><?php echo $rows2['date']; ?></span>
				</div>
				
			</div>
			<?php
				}
			}
			?>
	</div>
	</div>
	

<!-- Notification code end here -->

<?php

$sql = "select * from userstbl where mobile='$mobile'";
$res = mysqli_query($conn,$sql);
$row = mysqli_fetch_array($res);

?>


<!-- Feedback code start here -->
	<div class="Feed-container">
		<div class="inner-container">
			<form method="post">
				<span onclick="removeFeedback()">&times;</span>
				<h2>FeedBack</h2><br><br>
				<input type="text" name="name" value="<?php echo $row['name'];?>" placeholder="Name..." readonly /><br></br>
				<input type="text" name="email" value="<?php echo $row['email'];?>" placeholder="E-mail..." readonly /><br></br>
				<input type="text" name="mobile" value="<?php echo $row['mobile'];?>" placeholder="mobile..." readonly /><br></br>
				<textarea placeholder="text here..." name="message" cols="40" rows="8" style="height:30%"></textarea><br></br>
				<input type="submit" name="send" value="Send"/>
				<input type="reset" name="reset" value="reset"/><br><br>
				<input type="button" name="view" value="View FeedBacks" onclick="removeFeedback(); ShowViewFeedBack()"/>
			</form>
		</div>
	</div>


<?php

if(isset($_POST['send'])){
	$name=$_POST['name'];
	$email=$_POST['email'];
	$mobile=$_POST['mobile'];
	$message=$_POST['message'];
	
	$sql="insert into feedback values('','$name','$email','$mobile','$message','')";
	    $result=mysqli_query($conn, $sql);
	 
	if($result)
	{
	    echo "<script>
				swal('ThankYou','Your openion will be received.','success');
				</script>";
		
	}
	else
	{
		echo "<script>
				swal('Sorry!!!','Something went wrong','wrong');
				</script>";
	}
}

?>

<!-- Feedback code end here -->


<!-- View Feedback code Start here -->
<div  class="view-feedback">
<span onclick="RemoveViewFeedBack();" style="cursor:pointer;">X</span>
<h1>View Feedback</h1>
<div class="Feed-table">
<table border="1px solid" style="border-collapse:collapse;">

	<tr>
		<th>SL.No</th>
		<th>Name</th>
		<th>E-mail</th>
		<th>Mobile</th>
		<th>Message</th>
		<th>Reply</th>
	</tr>
	
	<?php
	
	$sql="select * from feedback where mobile = $mobile";
	$res = mysqli_query($conn,$sql);
	$rows= mysqli_num_rows($res);
	if($rows<1)
	{
		echo "
		<tr>
			<td colspan='6'>no Feedback here...</td>
		</tr>";

	}
	else
	{
		$slno=1;
		while($row=mysqli_fetch_array($res))
		{
	
	
    ?>


	<tr>
		<td><?php echo $slno; ?></td>
		<td><?php echo $row['name'] ;?></td>
		<td><?php echo $row['email'] ;?></td>
		<td><?php echo $row['mobile'] ;?></td>
		<td><?php echo $row['message'] ;?></td>
		<td><?php echo $row['replymsg'] ;?></td>
		
	</tr>
	<?php
		
		$slno=$slno+1;
		}
	}
	?>

</table>
</div>
</div>
<!-- View Feedback code end here -->






<!-- Help code starts here -->
	<div class="help-main">
		<h2 style="border-bottom:2px solid lightgray;  text-align:center; color:brown; width:120px; margin-left:400px; font-size:32px; margin-top:7px;">HELP</h2><br>
		<span class="close" onclick="removeHelpPage()">X</span>
		<div class="help-controls">
			<div class="components">
				<br><span style="font-size:26px; color:tomato;">Home ></span><p style="margin-left:0px;">In home page there are 4 components, which shows several no.of resources. Whenever user need it he/she can able to access it easily. such as,</p>
				<br>&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Syllabus ></span><p>In syllabus there are no.of syllabus copies, students can able to get the specific copy then he/she can search particular copy by course, year & university.</p>
				<br>&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Question Papers ></span><p>In QP there are set of previous year and also model Question Papers, students can able to get the specific copy then he/she can search particular QP by course, sem, year & university.</p>
				<br>&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Videos ></span><p>In Videos there are list of courses were shown in that user can select the particular course and get the corresponding tutorial videos and also students can see the ASSISTANCE button in there students can see the Assistance videos like, "How to make online fee payment in UUCMS Website", "How students can challenge for re-valuation"</p>
				<br>&nbsp; &nbsp; &nbsp;&nbsp;&nbsp;<span class="comp">Notes ></span><p>In notes there are no.of PDF notes available. Students can able to get the specific subject notes copy then he/she can search particular notes copy by subject, course, year & university.</p>
			</div>
		</div>
	</div>
<!-- Help code end here -->







<!-- Profile code start here -->
<script type="text/javascript">
function profilevalidation()
{
        var onlyImgEl = document.getElementById('imgupload');
        if(onlyImgEl && onlyImgEl.value === '1'){
            return true;
        }
		//username validation code
		var namepattern =/^[A-Za-z\s]+$/;
		var name = document.getElementById('profupd').value;

         if(name=="" || name.length<3 || name.length>15)
		 {
			  alert("Please provide a valid name");
			  return false;
		 }
         if(!name.match(namepattern))
		 {

			alert( "Please provide your username!" );
            return false;
		 }
		 //username validation code end here
		

		
			//email validation code 
			
			var emailpattern=/^[A-Za-z0-9._]{3,}@[A-Za-z]{3,}[.]{1}[A-Za-z.]{2,6}$/;	
			var email = document.getElementById('profupd2').value;
			if(email=="")
			{
				alert( "Please enter valid email" );
				return false;
			}
			if(!email.match(emailpattern))
			{
				alert( "Please enter valid email" );
				return false;
			}
			//email validation code end here
			
			//college validation	
				 var collegepattern =/^[A-Za-z\s]+$/;
				 var college = document.getElementById('profupd3').value;

				if(college=="" || college.length<5 || college.length>50)
				 {
					  alert("Please provide a valid college name");
					  return false;
				 }
				 if(!name.match(collegepattern))
				 {

					alert( "Please provide your college name" );
					return false;
				 }
				 
		 
			//college validation end here

			
			
			
}

</script>

<?php

$sql = "select * from userstbl where mobile = '$mobile'";
$res = mysqli_query($conn,$sql);
$row = mysqli_fetch_array($res);

?>

<div class="profile-container">
	
	<div class="back-img">
		<a onclick="closeProfile()"><span>X</span></a>
		
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"> </script>
		<div class="editprof">
		
			<label for="prof" class="btn"></label>
		</div>
		
	<div class="image-container">
	
	
	<?php
        $sql4="select * from userstbl where mobile='$mobile'";
        $res4=mysqli_query($conn, $sql4);
        $row4=mysqli_fetch_array($res4);
	?>
	
        <form action="UserHomeNEP.php" method="post" enctype="multipart/form-data" name="myform" onsubmit="return profilevalidation()" autocomplete="off" >
			
            <?php
                $updt = $row4['profile'];
                if(!$updt || !file_exists("profiles/".$updt)){
                    $updt = "login-icon.png";
                }
            ?>
			
			<label for="fileToUpload">
			<div class="profile-pic" style="background-image: url('profiles/<?php echo $updt; ?>')">
			  <span class="glyphicon glyphicon-camera"></span>
			  <span>Change Image</span>
			</div>
			</label>
          <input type="File" name="fileToUpload" id="fileToUpload">
          <input type="hidden" name="imgupload" id="imgupload" value="">
          <script>
          (function(){
            var f = document.getElementById('fileToUpload');
            if(f){
              f.addEventListener('change', function(){
                var h = document.getElementById('imgupload');
                if(h){ h.value = '1'; }
                document.forms['myform'].submit();
              });
            }
          })();
          </script>
		
	</div>
	</div>
	<div class="middle-container">
		<label>Name </label>
		<input type="text" name="name" id="profupd" value="<?php echo $row['name'];?>" readonly /><a onclick="showUpdate(); disableTextbox();"><i class="fas fa-edit"></i></a><br><br>
		
		<label>Email-Id</label>
		<input type="text" name="email" id="profupd2" value="<?php echo $row['email'];?>" readonly /><a onclick="showUpdate(); disableTextbox();"><i class="fas fa-edit"></i></a><br><br>
		
		<label>Phone-No</label>
		<input type="text" name="mobile" value="<?php echo $row['mobile'];?>" readonly /><br><br>
		
		<label>College</label>
		<textarea cols="6" rows="auto" id="profupd3" name="college" readonly /><?php echo $row['college'];?></textarea><a onclick="showUpdate(); disableTextbox();"><i class="fas fa-edit"></i></a><br><br>
		
		<a onclick="closeProfile(); showChangePassd();" class="ChangePassd">Change Password</a>
		
		<input type="submit" name="update" value="update" id="myBtn"/>
		
	</div>
	</form>
</div>

<?php
//update profile

if(isset($_POST['update']))
{
	$name=$_POST['name'];
	$email=$_POST['email'];
	$college=$_POST['college'];
	
	$sql="update userstbl set name='$name',email='$email',college='$college' where mobile='$mobile'";
	$res=mysqli_query($conn,$sql);
	
	if($res)
	{
	    echo "<script>
				swal('Successful','Profile Updated','success');
				</script>";
		
	}
	else
	{
		echo "<script>
				swal('Sorry!!!','Profile not Updated','warning');
				</script>";
	}
	
	
	
}

if(isset($_FILES['fileToUpload']) && isset($_FILES['fileToUpload']['name']) && $_FILES['fileToUpload']['name'] !== '' && isset($_FILES['fileToUpload']['error']) && $_FILES['fileToUpload']['error'] === UPLOAD_ERR_OK){
    $originalName = basename($_FILES['fileToUpload']['name']);
    $tempname = $_FILES['fileToUpload']['tmp_name'];
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = array('jpg','jpeg','png','gif','webp');
    if(in_array($ext, $allowed)){
        if(!is_dir('profiles')){ @mkdir('profiles',0777,true); }
        $newName = $mobile.'_'.time().'.'.$ext;
        $folder = 'profiles/'.$newName;
        if(is_uploaded_file($tempname) && move_uploaded_file($tempname, $folder)){
            $sql2 = "update userstbl set profile='$newName' where mobile='$mobile'";
            mysqli_query($conn,$sql2);
            echo "<script>swal('Successful','Image uploaded','success');</script>";
        }else{
            echo "<script>swal('Sorry!!!','Failed to upload image','warning');</script>";
        }
    }else{
        echo "<script>swal('Sorry!!!','Invalid image type','warning');</script>";
    }
}



//change password
if(isset($_POST['confirm']))
{
	$sql = "select * from userstbl where mobile='$mobile'";
	$res = mysqli_query($conn,$sql);
	$row = mysqli_fetch_array($res);
		$password=$row['password'];
		$oldpasswd=$_POST['oldpasswd'];
		$newpasswd=$_POST['newpasswd'];
		$confirmpasswd=$_POST['confirmpasswd'];
		
		if($oldpasswd==$password){
			if($newpasswd==$confirmpasswd){
				$sql2= "update userstbl set password='$confirmpasswd' where mobile='$mobile'";
				$res2= mysqli_query($conn,$sql2);
				if($res2)
				{
					echo "<script>";
					echo "swal('Successful','Password Updated Successfully','success')";
					echo "</script>";
					
				}else{
					echo "<script>";
					echo "swal('Fail !','Wrong Confirm Password','warning')";
					echo "</script>";
				}
		
			}
			
		}else{
				echo "<script>";
				echo "swal('Fail !','Wrong Old Password','warning')";
				echo "</script>";
			}
	}



?>

<!-- change password starts here -->

 <form method="POST" enctype="multipart/form-data" name="myForm" onsubmit="return UPassValidate()" autocomplete="off">
<div class="Main-passd-container">
	<a onclick="closeChangePassd()" style="cursor:pointer;"><span>X</span></a>
		<div class="passd-container">
			<h1>Change Password</h1>
			<input type="password" name="oldpasswd" id="oldpasswd" placeholder="Enter old password..."/><br><br>
			<input type="password" name="newpasswd" id="newpasswd" placeholder="Enter new password..."/><br><br>
			<input type="password" name="confirmpasswd" id="confirmpasswd" placeholder="Confirm new password..."/><br><br>
			<input type="submit" name="confirm" value="Confirm"/>
			<input type="reset" value="Reset"/>
		</div>
	</div>
</form>
</body>
</html>

<script>
function UPassValidate()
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

<!-- Profile code end here -->
<?php
}
else{
	header('location:../../User-loginNEP.php');
}
?>