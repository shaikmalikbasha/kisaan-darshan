<?php
include('conn.php');
session_start();
if (!isset($_SESSION['member_id'])){
header('location:index.php');
}
//
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta http-equiv="content-language" content="en" />
	<meta name="robots" content="noindex,nofollow" />
	<link rel="stylesheet" media="screen,projection" type="text/css" href="css/reset.css" /> <!-- RESET -->
	<link rel="stylesheet" media="screen,projection" type="text/css" href="css/main.css" /> <!-- MAIN STYLE SHEET -->
	<link rel="stylesheet" media="screen,projection" type="text/css" href="css/2col.css" title="2col" /> <!-- DEFAULT: 2 COLUMNS -->
	<link rel="alternate stylesheet" media="screen,projection" type="text/css" href="css/1col.css" title="1col" /> <!-- ALTERNATE: 1 COLUMN -->
	<!--[if lte IE 6]><link rel="stylesheet" media="screen,projection" type="text/css" href="css/main-ie6.css" /><![endif]--> <!-- MSIE6 -->
	<link rel="stylesheet" media="screen,projection" type="text/css" href="css/style.css" /> <!-- GRAPHIC THEME -->
	<link rel="stylesheet" media="screen,projection" type="text/css" href="css/mystyle.css" /> <!-- WRITE YOUR CSS CODE HERE -->
	<script type="text/javascript" src="js/jquery.js"></script>
	<script type="text/javascript" src="js/switcher.js"></script>
	<script type="text/javascript" src="js/toggle.js"></script>
	<script type="text/javascript" src="js/ui.core.js"></script>
	<script type="text/javascript" src="js/ui.tabs.js"></script>
	<script type="text/javascript">
	$(document).ready(function(){
		$(".tabs > ul").tabs();
	});
	</script>
	<title>BITS  Administration</title>
</head>

<body>

<div id="main">

	<!-- Tray -->
  <div id="tray" class="box">

		<p class="f-left box">

			<!-- Switcher -->
			<span class="f-left" id="switcher">
				<a href="#" rel="1col" class="styleswitch ico-col1" title="Display one column"><img src="design/switcher-1col.gif" alt="1 Column" /></a>
				<a href="#" rel="2col" class="styleswitch ico-col2" title="Display two columns"><img src="design/switcher-2col.gif" alt="2 Columns" /></a>
			</span>

			Project: <strong>MembersList</strong>

		</p>

		<p class="f-right">User: <strong><a href="#">Administrator</a></strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <strong><a href="logout.php" id="logout">Log out</a></strong></p>

	</div> <!--  /tray -->

	<hr class="noscreen" />

	<!-- Menu -->
	<div id="menu" class="box">

		<ul class="box">
			<li><a href="home.php" target="_blank"><span>Home</span></a></li> <!-- Active -->
			<li><a href="" target="_blank"><span>Create Main Catagories</span></a></li> <!-- Active -->
			<li><a href="" target="_blank"><span>Create Sub Catagories</span></a></li>
			<li><a href="" target="_blank"><span>Create Crops</span></a></li>		</ul>

	</div> <!-- /header -->

	<hr class="noscreen" />

	<!-- Columns -->
	<div id="cols" class="box">

		<!-- Aside (Left Column) -->
		<div id="aside" class="box">

			<div class="padding box">

				<!-- Logo (Max. width = 200px) -->
				<p id="logo"><a href="#"><img src="images/kisan_darshan.png" height="150" width="100"></a></p>
			</div> <!-- /padding -->

			<ul class="box">
            <li id="submenu-active"><a href="">Creating Main Categories</a>
					<ul>
						<li><a href="create_main_cat.php" target="_blank">Create Main Categories</a></li>
                        <li><a href="view_main_cat.php" target="_blank">View Main Categories</a></li>
					</ul>				
				</li>
                
            <li id="submenu-active"><a href="home.php">Create Crops</a>
					<ul>
						<li><a href="create_crops.php" target="_blank">Create Crops</a></li>
                        <li><a href="view_subcat.php" target="_blank">View Crops</a></li>
					</ul>				
				</li>
				
				<li  id="submenu-active"><a href="home.php">Video Crops Links</a>
					<ul>
						<li><a href="create_video_links.php" target="_blank">Create Video Links</a></li>
                        <li><a href="view_crops.php" target="_blank">View Video Links</a></li>
					</ul>				
				</li>
                
                <li  id="submenu-active"><a href="home.php">Kisaan News</a>
					<ul>
						<li><a href="" target="_blank">Create Kisaan News</a></li>
                        <li><a href="" target="_blank">View Kisaan News</a></li>
					</ul>				
				</li>
				
				<li  id="submenu-active"><a href="">About Us</a>
					<ul>
						<li><a href="https://bitskurnool.edu.in/about-bits/" target="_blank">About Us</a></li>
					</ul>				
				</li>
			</ul>
		</div> <!-- /aside -->

		<hr class="noscreen" />
		<!-- Content (Right Column) -->
		<div id="content" class="box">
		  <p align="center" style=" font-size:36px"><b style="color:darkred">VIEW VIDEO LINKS</b></p>
			<div align="center">
    	<br />
            <table width="1070" border="0">
					<tr>
					  <th width="20" align="center">Crop ID</th>
					  <th width="100" align="center">Crop Title</th>
					  <th width="40" align="center">Soil Catagories</th>
					  <th width="90" align="center">Crop Catagories</th>
					  <th width="70" align="center">Crop Video Link</th>
					  <th width="70" align="center">Crop Video Status</th>
					  <th width="90" align="center">Crop Views</th>
					  <th width="60" align="center">Delete / Edit</th>
					</tr>
                    <?php
			include("db_certificate.php");
			$i = "select * from video_links";
			$h = mysql_query($i);
			while($tr=mysql_fetch_array($h))
			{ ?>
		    <tr>
            <td><?php echo $tr["video_id"]; ?></td>
			<td><?php echo $tr["video_title"]; ?></td>
			<td><?php echo $tr["soil_cat"]; ?></td>
            <td><?php echo $tr["categories"]; ?></td>
            <td><?php echo $tr["video_link"]; ?></td>
            <td><?php echo $tr["video_status"]; ?></td>
            <td><?php echo $tr["video_views"]; ?></td>
<td align="center">
<a href="certificate_delete.php?txtid=<?php echo $tr["crop_id"];?>">Delete</a> / <a href="certificate_edit.php?txtid=<?php echo $tr["crop_id"];?>">Edit</a>
</td>    
       	 	</tr>

			<?php 
			}
			mysql_close($conn);
			?>
            
			</table>
			</div><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />
	<!-- Footer -->
	<div id="footer" class="box">

		<p class="f-left">&copy; 2017<a href="#">www.Kisaan Darshan.com</a>, All Rights Reserved &reg;</p>

		<p class="f-right">Powered by <a href="">BITS KURNOOL</a></p>

	</div> <!-- /footer -->

</div> <!-- /main -->

</body>
</html>