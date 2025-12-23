<?php
include("conn.php");

$crop_title= $_POST['crop_title'];
$soil_catagory= $_POST['soil_catagory'];
$crop_catagory= $_POST['crop_catagory'];
$crop_video_link= $_POST['crop_video_link'];
$crop_discription= $_POST['crop_discription'];

$uploaddir = 'C:\xampp\htdocs\Projects\Farmer_App\admin\images\sub_cat';
$uploadfile = $uploaddir.basename($_FILES['file']['name']);
$movie_poster="sub_cat/".$_FILES['file']['name'];
$_FILES['file']['tmp_name'];
if (move_uploaded_file($_FILES['file']['tmp_name'],$movie_poster))
 {
echo "File is valid, and was successfully uploaded\n";
}
else
{
echo "Upload failed";
} 
$sql=mysqli_query($adminconfig,"INSERT INTO `video_links` (video_title,soil_cat,categories,video_link,video_link_description,video_link_image)
 VALUES ('$crop_title','$soil_catagory','$crop_catagory','$crop_video_link','$crop_discription','$movie_poster')");
if($sql>0)
{
	echo "Data is Inserted";
}
else
{
	echo "error";
	
}
header("Location: view_crops.php");?>