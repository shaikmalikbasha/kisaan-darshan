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
    
    <script type="text/javascript">
            function sum() 
            {
            var definevalue = document.getElementById('txt1').value;
            var measurevalue = document.getElementById('txt2').value;
			var analysevalue = document.getElementById('txt3').value;
            var improvevalue = document.getElementById('txt4').value;
			var controlevalue = document.getElementById('txt5').value;
            var qmpvalue = document.getElementById('txt6').value;
			var individualassesmentvalue = document.getElementById('txt7').value;
            var yourscore = parseInt(definevalue) + parseInt(measurevalue) + parseInt(analysevalue) + parseInt(improvevalue)
			+ parseInt(controlevalue) + parseInt(qmpvalue) + parseInt(individualassesmentvalue);
            if (!isNaN(yourscore)) {
                document.getElementById('total').value = yourscore;
			var yourscore = document.getElementById('total').value;
			var result = (yourscore >= 70) ? "Pass" : "Fail"; 
				document.getElementById('textresult').value = result; 
			}
			}
			function validate(){
			var mobilevalue=document.studentform.mobile.value;
			var alternatevalue=document.studentform.alternate.value;
			if (isNaN(mobilevalue)){
			document.getElementById("txt8").innerHTML="Enter Numeric value only";
		    return false;
			}else{
			return true;
 		    }
			if (isNaN(alternatevalue)){
			document.getElementById("txt9").innerHTML="Enter Numeric value only";
		    return false;
			}else{
			return true;
 		    }
			}
 </script>
    
	<title>Bits  Administration</title>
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
			<li><a href="" target="_blank"><span>Create Crops</span></a></li>
		    <p>&nbsp;</p>
		</ul>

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
                
            <li  id="submenu-active"><a href="home.php">Create Crops</a>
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
		  <p align="center" style=" font-size:36px"><b style="color:darkred">CREATE CROP</b></p>
			<div align="center">
            <form name="studentform" method="post" action="insert_certificate.php" onsubmit="return validate()">
            <table width="500">
            <tr align="center">
					  <th align="center">CROP DETAILS</th>
                    </tr>
            </table>
					
					<table width="500" border="0">
                    
                    <tr align="center">
					<td>Crop Title :</td>
					<td><input type="text" name="crop_title" id="crop_title" size="40" required/></td>
					</tr>
                    
                    <tr align="center">
					<td>Soil Catagories :</td>
						<td>
						<select name="soil_catagory" id="soil_catagory" required>
						  <option value="select">Select Soil Type</option>
						  <option value="black_soil">Black Soil</option>
						  <option value="red_soil">Red Soil</option>
                          <option value="laterite_soil">Laterite Soil</option>
						  <option value="alluvial_soil">Alluvial Soil</option>
                          <option value="mountain_soil">Mountain Soil</option>
                          <option value="desert_soil">Desert Soil</option>
                          <option value="other_soil">Other Soil</option>
						</select>
						</td>
					</tr>
                    
                    <tr align="center">
					<td>Crop Catagories :</td>
					<td>
                    <select name="crop_catagory" id="crop_catagory" required>
						  <option value="select">Select Crop</option>
						  <option value="wheat">Wheat</option>
						  <option value="cerelas">Cerelas</option>
                          <option value="coffee">Coffee</option>
                          <option value="cotton">Cotton</option>
						  <option value="corn">Corn</option>
                          <option value="tea">Tea</option>
                          <option value="fruits">Fruits</option>
                          <option value="jute">Jute</option>
						  <option value="linseeds">Linseeds</option>
                          <option value="maize">Maize</option>
                          <option value="milltes">Milltes</option>
						  <option value="oilseeds">Oilseeds</option>
                          <option value="pulses">Pulses</option>
                          <option value="ragi">Ragi</option>
						  <option value="rice">Rice</option>
                          <option value="rubber">Rubber</option>
                          <option value="sugar">Sugar</option>
						  <option value="timmber">Timmber</option>
                          <option value="tobacco">Tobacco</option>
                          <option value="tropical_fruits">Tropical Fruits</option>
						  <option value="vegetables">Vegetables</option>
						</select>
                    </td>
					</tr>
                    
                    <tr align="center">
					<td>Crop Video Link :</td>
					<td><input type="text" name="crop_video_link" id="crop_video_link" size="40" required/></td>
					</tr>
                    
                    <tr align="center">
					<td>Crop Discription :</td>
					<td>
					<textarea id="crop_discription" name="crop_discription" cols="30" rows="10" required></textarea>
                    </td>
					</tr>
                    
                    <tr align="center">
						<td>Crop Image:(60x60 Recommended Size)</td>
						<td><input type="file" name="file" id="file" required/></td>
					</tr>
            </table>
            <br />
            <div align="center">
          	<input class="button" type="submit" name="submit" value="submit">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          	<input class="button" type="reset" name="reset" value="Reset">
   			</div>
		</form>
            </div><br /> <br />
	<!-- Footer -->
	<!-- Footer -->
	<div id="footer" class="box">

		<p class="f-left">&copy; 2017<a href="#">www.Kisaan Darshan.com</a>, All Rights Reserved &reg;</p>

		<p class="f-right">Powered by <a href="">BITS KURNOOL</a></p>

	</div> <!-- /footer -->

</div> <!-- /main -->

</body>
</html>