<?php include("db_certificate.php") ?>
<html>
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
			<li id="menu-active"><a href="home.php"><span>Home</span></a></li> <!-- Active -->
			<li><a href="create_certificate.php" target="_blank"><span>Create Certificate</span></a></li>
			<li><a href="view_certificate.php" target="_blank"><span>View Certificate</span></a></li>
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
            <li  id="submenu-active"><a href="home.php">Home</a>
					<ul>
						<li><a href="create_certificate.php" target="_blank">Create Certificate</a></li>
                        <li><a href="view_certificate.php" target="_blank">View Certificate</a></li>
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
		  <p align="center" style=" font-size:36px"><b style="color:darkred"> Edit Certificate </b></p>
			<div align="center">
           
            
             
            <table width="500">
            <tr align="center">
					  <th align="center">PERSONAL DETAILS</th>
                    </tr>
            </table>
		<?php

		include ("db_certificate.php");
		//$id = $_GET['txtid'];
		$i ="select * from bits_admin where member_id=";
		$h= mysql_query($i,$conn);
		if($tr=mysql_fetch_array($h))
		{
			?>
					<table width="500" border="0"><form method="post" action="">
                    <tr align="center"> 
					<td>ID :</td>
					<td><input type="text" id="txtid" value="<?php echo $tr["REGISTRATIONNUMBER"]; ?>" size="40"/></td>
					</tr>
                    
                    <tr align="center">
					<td>FirstName :</td>
					<td><input type="text" id="first" value="<?php echo $tr["FIRSTNAME"]; ?>" size="40" /></td>
					</tr>
                    
                    <tr align="center">
					<td>LastName :</td>
					<td><input type="text" id="last" value="<?php echo $tr["LASTNAME"]; ?>" size="40" /></td>
					</tr>
                     
                     <tr align="center">
					<td>Gender :</td>
					<td><input type="text" id="gender" value="<?php echo $tr["GENDER"]; ?>" size="40" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Date Of Birth :</td>
					<td><input type="text" id="txtdob" value="<?php echo $tr["DATEOFBIRTH"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>MobileNumber :</td>
					<td><input type="text" id="mobile" maxlength="10" value="<?php echo $tr["MOBILENUMBER"]; ?>" size="40" /></td>
					</tr>
                    
                    <tr align="center">
					<td>AlternateMobileNumber :</td>
		<td><input type="text" id="alternate" maxlength="10" size="40" value="<?php echo $tr["ALTERNATEMOBILENUMBER"]; ?>"  /></td>
					</tr>
                    
                    <tr align="center">
					<td>Email Id :</td>
					<td><input type="email" id="emailid" maxlength="40" size="40" value="<?php echo $tr["EMAILID"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>City :</td>
					<td><input type="text" id="city" maxlength="40" size="40" value="<?php echo $tr["CITY"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Pincode :</td>
					<td><input type="text" id="pinc" maxlength="6" size="40" value="<?php echo $tr["PINCODE"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>State :</td>
					<td><input type="text" id="state" maxlength="40" size="40" value="<?php echo $tr["STATE"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Country :</td>
					<td><input type="text" id="country" maxlength="40" size="40" value="<?php echo $tr["COUNTRY"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>AadhaarNumber :</td>
					<td><input type="text" id="aadhaar" maxlength="12" size="40" value="<?php echo $tr["AADHAARNUMBER"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>PanNumber :</td>
					<td><input type="text" id="pann" maxlength="10" size="40" value="<?php echo $tr["PANNUMBER"]; ?>" /></td>
					</tr>
                    
            <tr align="center">
					<td>College/CompanyName :</td>
					<td><input type="text" id="collegen" maxlength="40" size="40" value="<?php echo $tr["COMPANYNAME"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Employee Id :</td>
					<td><input type="text" id="empid" maxlength="20" size="40" value="<?php echo $tr["EMPLOYEEID"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Designation :</td>
					<td>
                      <input type="text" id="designation" maxlength="40" height="20px" size="40" value="<?php echo $tr["DESIGNATION"]; ?>" />
  					</td>
					</tr>

                    <tr align="center">
					<td>Issued Date :</td>
					<td><input type="text" id="idate" value="<?php echo $tr["ISSUEDDATE"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Certificate Name :</td>
					<td>
                      <input type="text" id="color" maxlength="40" size="40" value="<?php echo $tr["CERTIFICATENAME"]; ?>" />
                    </td>
					</tr>
                    
                    <tr align="center">
					<td>Lean Six Sigma :</td>
					<td>
                      <input type="text" id="belt" maxlength="40" size="40" value="<?php echo $tr["LEANSIXSIGMA"]; ?>" />
                      </td>
					</tr>
                    
                    <tr align="center">
					<td>Exam Center :</td>
					<td><input type="text" id="exam" maxlength="40" size="40" value="<?php echo $tr["EXAMCENTER"]; ?>" /></td>
					</tr>
                    
                    <tr align="center">
					<td>Area :</td>
					<td><input type="text" id="area" maxlength="40" size="40" value="<?php echo $tr["AREA"]; ?>" /></td>
					</tr>
                    <?php
					} ?>
                    
            </table>
            
			<br />            
            <br />
            <br />
            <div align="center">
          	<input type="submit" name="submit" value="submit">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
          	<input type="reset" name="reset" value="Reset">
   			</div>
            </form> 
            </div>
            
            <?php
include("db_certificate.php");
@$i = mysql_query("update memberlist set FIRSTNAME='".$_POST['first']."', LASTNAME='".$_POST['last']."', GENDER='".$_POST['gender']."', DATEOFBIRTH='".trim($_POST['txtdob'])."', MOBILENUMBER='".$_POST['mobile']."', ALTERNATEMOBILENUMBER='".$_POST['alternate']."',EMAILID='".$_POST['emailid']."',CITY='".$_POST['city']."',PINCODE='".$_POST['pinc']."',STATE='".$_POST['state']."',COUNTRY='".$_POST['country']."',AADHAARNUMBER='".$_POST['aadhaar']."',PANNUMBER='".$_POST['pann']."',COMPANYNAME='".$_POST['collegen']."',EMPLOYEEID='".$_POST['empid']."',DESIGNATION='".$_POST['designation']."',ISSUEDDATE='".$_POST['idate']."',CERTIFICATENAME='".$_POST['color']."',LEANSIXSIGMA='".$_POST['belt']."',EXAMCENTER='".$_POST['exam']."',AREA='".$_POST['area']."' where stuid=".$_POST['txtid']);

        if($i==true)
		{
        echo '<META HTTP-EQUIV="Refresh" Content="0; URL=view_certificate.php">';
        }
    ?>
            <br /> <br />
	<!-- Footer -->
	<div id="footer" class="box">

		<p class="f-left">&copy; 2017<a href="#">www.Kisaan Darshan.com</a>, All Rights Reserved &reg;</p>

		<p class="f-right">Powered by <a href="">BITS KURNOOL</a></p>

	</div> <!-- /footer -->

</div> <!-- /main -->

</body>
</html>