<?php
include("conn.php");

$soil_title= $_POST['soil_title'];

$uploaddir = 'C:/xampp/htdocs/Projects/Farmer_App/images/main_cat';
$uploadfile = $uploaddir.basename($_FILES['file']['name']);
$movie_poster="main_cat/".$_FILES['file']['name'];
$_FILES['file']['tmp_name'];
if (move_uploaded_file($_FILES['file']['tmp_name'],$movie_poster))
 {
echo "File is valid, and was successfully uploaded\n";
}
else
{
echo "Upload failed".mysql_error();
} 
$sql=mysqli_query($adminconfig,"INSERT INTO `main_categories` (soil_title,soil_image)
 VALUES ('$soil_title','$movie_poster')");
if($sql>0)
{
	echo "Data is Inserted";
}
else
{
	echo "error";
}
//mysqli_close($con);
?>