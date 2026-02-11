
<?php

session_start();
$conn = mysqli_connect("localhost:3307","root","","nep_sdb");
if(isset($_SESSION['mobile'])){
	$mobile=$_SESSION['mobile'];
?>

<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Learn Sphere</title>
  <link rel="shortcut icon" href="../../../images/newLogo.jpg" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="CSS/ComponentsCSS.css">
  <script src="JS/ComponentJS.js"></script>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css">
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
</head>

<body>
<div class="header">
	<div class="topHeader">
		<span style="font-size:70px; margin-left:200px;">NEP's</span> <span style="font-size:40px; margin-left:30px;">Academic</span> <span style="font-size:40px; margin-left:30px">Assistance</span>
		<a href="" style="text-decoration:none;"><span style="margin-left:550px; font-size:50px; color:lightgray;"><i class="fas fa-user"></i></span><br><p style="margin-left:1397px;font-size:19px;color:red;font-style:cursive;margin-top:-10px;">Profile<p></a>
</div>
	
	<input type="text" name="search" placeholder="Search..." class="filter" id="filter"  onkeyup="searchData()"/>
		
	<div class="base-video" id="video-list">
			
		<?php
	           $course = $_GET['course'];
				$sql="select * from addvideos where course='$course'";
				$res = mysqli_query($conn,$sql);
				$rows= mysqli_num_rows($res);
				if($rows<1)
				{
					echo "<script>
							swal('Sorry!!!','Something went wrong','wrong');
							</script>";

				}
				else
				{
					while($row=mysqli_fetch_array($res))
					{
				
				
			?>
	
				<form method="post">
				
					 <?php  $video = $row['video']; ?>
					 <?php  $title = $row['title']; ?>
					 <?php  $steps = $row['steps']; ?>
					 <?php  $link = $row['youtubelink']; ?>
				
		
		<div class="main-video-form">
			<div class="video-form">
				<video width="410" height="300" style="border-radius:10px;" controls>
				  <source src="<?php echo '../../../AdminNEP/Admin/videos/'.$video;?>" type="video/mp4">
				</video>
			</div>
			
			<div class="video-title"><h3><?php echo $title; ?></h3></div>
			<div class="link"><h3><a href="<?php echo $link; ?>"> <?php echo $link; ?> </a></h3></div>
			<div class="steps-form">
				<span><?php echo $steps; ?></span>
			</div>
		</div>
		
		</form>
		<?php
			}
		}
		?>
	
		
		
	</div>

</div>
</body>
</html>


<?php
}
else{
	header('location:../../../User-loginNEP.php');
}
?>