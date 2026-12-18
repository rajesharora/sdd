<?php
// Start the session
session_start();
?>
<html>
<head>
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/input.css">
	<link rel="stylesheet" href="css/selectt.css">
	<link rel="stylesheet" href="css/textbox.css">
	<link rel="stylesheet" href="css/vms.css">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
	<style type="text/css">
		.selcls { 
				padding: 9px; 
				border: solid 1px #517B97; 
				outline: 0; 
				background: -webkit-gradient(linear, left top, left 25, from(#FFFFFF), color-stop(4%, #CAD9E3), to(#FFFFFF)); 
				background: -moz-linear-gradient(top, #FFFFFF, #CAD9E3 1px, #FFFFFF 25px); 
				box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px; 
				-moz-box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px; 
				-webkit-box-shadow: rgba(0,0,0, 0.1) 0px 0px 8px; 
				border-radius:8px;
			}    
		.formlabel
		{
			color:#2233ff;
		}
		h3{
		margin-left:0;
		}
		.center {
  display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50%;
}
	</style>
	</head>
<body>
<?php
include ("Dbconfig.php");
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	$obj=new Dbconfig();
	$obj->dbConnect();

	$loginid=$_POST['loginid'];	
	$password=$_POST['pass'];
	
	$recvar = $obj->selectWhere("userlogindetails","loginid","=",$loginid,"char");
	if($p = $recvar->fetch_assoc())
	{
		$usrid=$p['userid'];
		$hash = $p['password'];
		$verify = FALSE;
		$verify = password_verify($password, $hash);
		if ($verify)
		{
			$_SESSION["userid"] = $p["userid"];
			$_SESSION["loginid"]= $p["loginid"];
			$clientipaddress = $_SERVER['REMOTE_ADDR'];
			//if($p["usertypeid"] == 1  )
			if($p["usertypeid"] == 1 && $clientipaddress == "192.168.0.121" )
			{
				$_SESSION["usertype"]= 1;
			}
			else
			{
				$_SESSION["usertype"]= 2;
			}
		include("header_menu.php");
		echo "<h5>Welcome ". strtok($_SESSION["loginid"], "-") . "</h5>";
		}
		else
		{
			include("header_menu.php");
			echo "<h5>Sorry!!</h5>";
			echo "Incorrect Password <a href='index.html'>Try Again</a> ";			
		}
			
	}
	else
	{
		//include("header_menu.php");
		echo "<h5>Sorry!!</h5>";
		echo "Incorrect UserID <a href='index.html'>Try Again</a>";			
	}
	
}
else
{
include("header_menu.php");
}

?>
<div class="container-fluid">
<br><br>This application takes care of UPSI. UPSI stands for Un-Published Price Sensitive Information.UPSI means any information, relating to a company or its securities, directly or indirectly, that is not generally available which upon becoming generally available, is likely to materially affect the price of the securities.
<br><br><img src="images\upsi.jpg" class="center">
<br><br>This application implements Structured Digital Database(SDD)which not only helps company following rules and Regulations of SEBI, but also generates various reports for submissions as and when required and also list of pan’s and Demat A/C no. to monitor the trades of insider.
<br><br>Maintenance of Structured Digital Database (“SDD”) has been mandatory since April 1, 2019 in view of the relevant provisions under the SEBI.
</div>

</body>
</html>