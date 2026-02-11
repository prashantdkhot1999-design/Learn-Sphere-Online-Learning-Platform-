<?php
    $conn = mysqli_connect("localhost:3307","root","","nep_sdb");
 
	 $qp_ID = $_GET['id'];
	 $file = '../../../AdminNEP/Admin/notes/'.$_GET['qp'];
	
	 header("content-disposition:attachment;filename=".$file);
	 
	   //download count code here


	 $fb= fopen($file,"r");
	 while(!feof($fb))
	 {
		echo fread($fb,8192); 
		flush();
	 }
	 fclose($fb);
	 
	 	    $sql = "update addqp set downloads=downloads+1 where qp_ID='$qp_ID'";
		$res = mysqli_query($conn,$sql);
	 

?>