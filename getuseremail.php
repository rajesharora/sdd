<?php
	include("Dbconfig.php");
	
	$obj=new Dbconfig();
	$obj->dbConnect();
	$uid=$_GET["usrid"];
	$arr_var = $obj->selectWhere("userdetails","userid","=",$uid,"int");
	$p = $arr_var->fetch_assoc();
	$emailid = $p["emailid"];
	echo "<p>".$emailid . "</p>";
	$obj->dbDisconnect();
?>