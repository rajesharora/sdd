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
include ("Dbconfig.php");
?>
<div class="container-fluid">
	<?php
	if($_GET) 
	{
	$emid = $_GET['emtrxid'];
	$obj=new Dbconfig();
	$obj->dbConnect();
	$delrecst = "delete from email_transaction where emailtransactionid = ".$emid ;
	if($obj->updateData($delrecst))
		echo "Record Deleted";
	else
		echo "Fail to delete ";
	
	$obj->dbDisconnect();	
}
?>

</div>
</body>
</html>
	