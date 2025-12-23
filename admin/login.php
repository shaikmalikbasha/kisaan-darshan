<?php
include('db_certificate.php');
if (isset($_POST['submit'])) {
$UserName=$_POST['UserName'];
$Password=$_POST['Password'];
$result=mysql_query("select * from bits_admin where UserName='$UserName' and Password='$Password'") or die (mysql_error()); 

print_r($result);
		
$count=mysql_num_rows($result);
$row=mysql_fetch_array($result);		
		if ($count > 0){
		session_start();
		$_SESSION['member_id']=$row['member_id'];
		header('location:home.php');
		}else{
		header('location:index.php');
		}
}
?>





		
		
		


		


