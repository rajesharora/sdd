<?php
	include("Dbconfig.php");
	
	$obj=new Dbconfig();
	$obj->dbConnect();
	$uid=$_GET["usrid"];
	$arr_var = $obj->selectWhere("userdetails","userid","=",$uid,"int");
	$p = $arr_var->fetch_assoc();
	$emailid = $p["emailid"];
	
	echo "<input type='email' id='emaila' name='emaila' value= '$emailid'>";
	$obj->dbDisconnect();
?>