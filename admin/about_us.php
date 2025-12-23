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
            <li  id="submenu-active"><a href="">Creating Main Categories</a>
					<ul>
						<li><a href="create_main_cat.php" target="_blank">Create Main Categories</a></li>
                        <li><a href="view_main_cat.php" target="_blank">View Main Categories</a></li>
					</ul>				
			</li>
            <li  id="submenu-active"><a href="home.php">Creating Crops</a>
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
				
				<li  id="submenu-active"><a href="about_us.php">About Us</a>
					<ul>
						<li><a href="https://bitskurnool.edu.in/about-bits/" target="_blank">About Us</a></li>
					</ul>				
				</li>
			</ul>
		</div> <!-- /aside -->

		<hr class="noscreen" />
		<!-- Content (Right Column) -->
		<div id="content" class="box">
		  <p align="center" style=" font-size:36px"><b style="color:darkred">About BITS</b></p>
			<div align="center">
    		<img src="images/about-college_BITS1.jpg" width="500" height="200"/>
            <p align="justify">A developing country like India has to keep pace with the rapid changes the world over. Noticing that while Andhra Pradesh produces a record number of professional graduates each year, but not all are trained to be industry-ready. So to fill that void a visionary group of academicians founded the Creative Educational Society (CES). Under the Society, two institutions were established Creative Educational Society's College of Pharmacy (CESCOP) and Brindavan Institute of Technology and Science (BITS).</p>
            <p align="justify">CESCOP was established in the year 2006 with a vision to produce world-class pharmacy professionals who are industry-ready. The CES College of Pharmacy is being further developed as a center of excellence for world-class pharmacy education and research. With a committed team of professionals and experienced faculty, CESCOP has become a force to reckon with in pharmaceutical educational and research sector in very short period of its existence.</p>
            <p align="justify">Established in the year 2008, Brindavan Institute of Technology and Science began with a dream to impart the best-in-class engineering education and provide a strong career background to students pursuing the various disciplines of engineering. With aspirations and a matching intelligence BITS is on its quest of trailblazing successes and memorable victories.</p>
            <p align="justify">Campus life in  BITS is vibrant and stimulating. Student calendars are filled with a healthy mix of extracurricular activities through various clubs and departments. There is a culture of freedom coupled with a holistic environment for multidimensional growth. The students of the campus are truly ready to become the innovators of tomorrow.</p><br />
            
			</div>
	<!-- Footer -->
	<div id="footer" class="box">

		<p class="f-left">&copy; 2017<a href="#">www.Kisaan Darshan.com</a>, All Rights Reserved &reg;</p>

		<p class="f-right">Powered by <a href="">BITS KURNOOL</a></p>

	</div> <!-- /footer -->

</div> <!-- /main -->

</body>
</html>