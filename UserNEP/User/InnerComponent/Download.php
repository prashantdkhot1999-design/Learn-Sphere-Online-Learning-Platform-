<?php
$conn = mysqli_connect("localhost:3307", "root", "", "nep_sdb");

$file = '../../../AdminNEP/Admin/notes/' . $_GET['syllabus'];
$id = $_GET['id'];


header("content-disposition: attachment; filename=" . urlencode($file));
$fb = fopen($file, "r");
while (!feof($fb)) {
	echo fread($fb, 8192);
	flush();
}




$sql1 = "update addsyllabus set downloads=downloads+1 where s_id='$id'";
$res1 = mysqli_query($conn, $sql1) or die("Cant execute query");

?>