<?php  
	// $conn = mysql_connect('localhost', 'root', '');
	//  if (!$conn)
    // {
	//  die('Could not connect: ' . mysql_error());
	// }
	// mysql_select_db("f_friend_bits", $conn);

$conn = mysqli_connect("localhost", "root", "", "f_friend_bits");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
} else {
	echo "Database connected successfully.";
}

?>

