
<?php
    $conn = mysqli_connect("localhost:3307","root","","nep_sdb");
 
	$file = '../../../AdminNEP/Admin/notes/'.$_GET['notes'];
	$id = $_GET['id'];
	
	
	header("content-disposition: attachment; filename=".$file);
	$fb = fopen($file,"r");
	while(!feof($fb))
	{
		echo fread($fb,8192);
		flush();
	}
	

	$sql2 ="update addnotes set downloads=downloads+1 where n_ID='$id'";
	$res2 = mysqli_query($conn,$sql2) or die("Cant execute query");	   

?>

