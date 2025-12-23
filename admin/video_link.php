<?php
include("conn.php");

$video_title= $_POST['video_title'];
$video_catagory=$_POST['video_catagory'];
$video_link=$_POST['video_link'];
$
$video_discription=$_POST['video_discription'];

$uploaddir = 'C:\xampp\htdocs\Projects\Farmer_App\images\main_cat';
$uploadfile = $uploaddir.basename($_FILES['file']['name']);
$movie_poster="main_cat/".$_FILES['file']['name'];
$_FILES['file']['tmp_name'];
if (move_uploaded_file($_FILES['file']['tmp_name'],$movie_poster))
 {
echo "File is valid, and was successfully uploaded\n";
}
else
{
echo "Upload failed";
} 
$sql=mysqli_query($adminconfig,"INSERT INTO `video_links` (video_title,categories,video_link,video_discription)
 VALUES ('$video_title','$video_catagory','$video_link','$video_discription')");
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