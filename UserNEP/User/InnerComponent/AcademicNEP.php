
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
  
  <script src="JSNEP/sweetalert.min.js"></script>
  

</head>

<body>
<marquee width="80%" height="7%" behavior="alternate" scrollamount=15 style="position:absolute; 
																					top:19%;
																					margin-left:140px;
																					font-size:40px;
																					color:red;
																					border-bottom:1px solid gray;
																					">NEP's Syllabus Copies</marquee>
<div class="header">
	<div class="topHeader">
		<span style="font-size:70px; margin-left:200px;">NEP's</span> <span style="font-size:40px; margin-left:30px;">Academic</span> <span style="font-size:40px; margin-left:30px">Assistance</span>
		<a href="" style="text-decoration:none;"><span style="margin-left:550px; font-size:50px; color:lightgray;"><i class="fas fa-user"></i></span><br><p style="margin-left:1397px;font-size:19px;color:red;font-style:cursive;margin-top:-10px;">Profile<p></a>
</div>
</div>
	<input id="myInput" type="text" placeholder="Search..">
<div class="base-notes" id="notes-list">
	
	
<br><br>

<table>
  <thead>
  <tr>
    <th>Sl.No</th>
    <th>Course</th>
    <th>Year</th>
    <th>University</th>
    <th>Syllabus Copy</th>
    <th>Downloads</th>
  </tr>
  </thead>
  <tbody id="myTable">
  
			<?php
	
				$sql="select * from addsyllabus";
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
					$slno=1;
					while($row=mysqli_fetch_array($res))
					{
				
				
			?>


				<tr>
				<form method="post">
					
					 <?php  $syllabus = $row['syllabuscopy'].".pdf"; ?>
					 <?php  $s_id = $row['s_id']; ?>
					<td><?php echo $slno; ?></td>
					<td><?php echo $row['course'] ;?></td>
					<td><?php echo $row['year'] ;?></td>
					<td><?php echo $row['university'] ;?></td>
					
                     

					<td>Open a PDF file <a href="Download.php?syllabus=<?php echo $syllabus;?>&id=<?php echo $s_id;?>"> Click Here</a></td>
					<td><?php echo $row['downloads'];?></td>
				</form>
				</tr>
				<?php
					
					$slno=$slno+1;
					}
				}
				
				
				?>
				
  
  
  </tbody>
</table>
	</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script>
$(document).ready(function()
{
  $("#myInput").on("keyup", function() 
  {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function()
	{
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
		
</script>
</body>
</html>

<?php
}
else{
	header('location:../../../User-loginNEP.php');
}
?>


