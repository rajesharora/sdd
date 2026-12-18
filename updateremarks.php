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
	<h3>Edit Shared Information Details</h3>
	<br>
	<?php
	if($_GET) 
	{
	$emid = $_GET['emtrxid'];
	$obj=new Dbconfig();
	$obj->dbConnect();
	$arr_var = $obj->selectWhere("email_transaction","emailtransactionid ","=",$emid,"int");
	$p = $arr_var->fetch_assoc();
	?>
	<form name = "filepost" method = "post" action = "<?php echo $_SERVER['PHP_SELF'];?>" enctype = "multipart/form-data">
	<input type="hidden" id="emailtrnid" name="emailtrnid" value="<?php echo $emid; ?> ">
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Email Date Time</label></div>  
			<div class="col-md-2">
			<input type="datetime-local" name="emaildttm" value="<?php echo $p['emaildate']; ?>"> 
			</div>
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Nature of Information</label></div>
			<div class="col-md-7"><input type="text" name="subject" id="subject" size="70"  value="<?php echo $p['subject']; ?>">  </div>
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-7">
				<textarea name = "msgbody" id = "msgbody" rows="5" cols="60" ><?php echo $p['messagebody']; ?></textarea>
			</div>
		</div><br>
	</div><br><br>
	<div class="form-group1">
		<div class="row">
		<div class="col-md-2"></div>
			<div class="col-md-2"><label>UPSI End Date</label></div>
			<div class="col-md-1">
				<input type="date" name="upsienddt" value="<?php echo $p['upsienddate']; ?>"> 
			</div>
		</div>
	</div><br><br>
	<input type="submit" value="Update">
	</form>	

	<?php
	$obj->dbDisconnect();
	} 
	?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	$obj=new Dbconfig();
	$obj->dbConnect();
	$emid = $_POST['emailtrnid'];
	$emaildate = date("Y-m-d h:i:s",strtotime($_POST["emaildttm"]));
	$subject= $_POST["subject"];
	$messagebody=$_POST["msgbody"];
	$upsienddate = date("Y-m-d",strtotime($_POST["upsienddt"]));
	$updatest = "update email_transaction set subject = '". $subject . "', emaildate = '" . $emaildate . "', messagebody = '" . $messagebody . "' , upsienddate = '" . $upsienddate . "' where emailtransactionid = ".$emid ;
	if($obj->updateData($updatest))
		echo "Data Updated";
	else
		echo "Updation Not Done " . $updatest ;
	
	$obj->dbDisconnect();	
}
?>
</div>
</body>
</html>
	