<?php
// Start the session
session_start();
?>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
</head>
<body>
<?php
include("header_menu.php");
?>
	<h1> Employee List </h1>
	<div class="container">
	<div class="row">
	<div class="col-xs-12">

	<table class="table table-striped">
	<tr>
		<th scope="col">S.No.</th>
		<th scope="col">Employee Name</th>
		<th scope="col">Designation</th>
		<th scope="col">Company/Firm</th>
		<th scope="col">PAN No.</th>
		<th scope="col">MobileNo.</th>
		
	</tr>
<?php

	include("Dbconfig.php");
	$obj=new Dbconfig();
	$obj->dbConnect();
	$arr_var = $obj->selectAll("userdetails");
	$i=0;
	 while ($p = $arr_var->fetch_assoc())
	{
		$i++;
		$desig_rec = $obj->selectWhere("designationmaster","designationid","=",$p['designation'],"int");
		$p1 = $desig_rec->fetch_assoc();
		echo  "<tr><th scope='row'>$i</th><td>" . $p['username'] . "</td><td>" . $p1['designation']."</td><td>". $p['companynm']. "</td><td>" . $p['panno']. "</td><td>" .$p['mobileno']."</td></tr>";
	}
					
	$obj->dbDisconnect();			
?>
</table>
  <div>
  </div>
  </div>
</body>
</html>
