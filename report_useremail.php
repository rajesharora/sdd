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
	<h1> Email Details </h1>
	<div class="container">
	
	<div class="row">
	<div class="col-xs-12" >
	<table class="table table-striped" id="emailreporttablediv" name="emailreporttablediv">
	<tr>
		<th scope="col">SL</th>
		<th scope="col">Name</th>
		<th scope="col">UPSI Type</th>
		<th scope="col">Nature of Information</th>
		<th scope="col">Shared Date Time</th>
		<th scope="col">Entry Date Time</th>
		<th scope="col">Shared With</th>
		<th scope="col">ID Type</th>
		<th scope="col">ID Code</th>
		<th scope="col">Designation</th>
		<th scope="col">Company/Firm</th>
		<th scope="col">UPSI End Date</th>
		<th scope="col">Remarks</th>
		<th scope="col"></th>
		
		
	</tr>	
	<?php
	$obj=new Dbconfig();
	$obj->dbConnect();
	$arr_var = $obj->selectWhere("email_transaction","from_empid","=",$_SESSION["userid"],"int","emaildate");
	$i=0;
	 while ($p = $arr_var->fetch_assoc())
	{
		$i++;
		$doctyperec = $obj->selectWhere("documenttype","doctypeid","=",$p['doctypeid'],"int");
		$docp1 = $doctyperec->fetch_assoc();
		$empl_rec = $obj->selectWhere("userdetails","userid","=",$p['from_empid'],"int");
		$p1 = $empl_rec->fetch_assoc();
		echo  "<tr><th scope='row'>$i</th><td>" . $p1['username'] . "</td><td>" .$docp1['doctype'] ."</td>";
		echo "<td>" . $p['subject']. "</td><td>".$p['emaildate']."</td><td>".$p['emaildate'] . "</td>";
		
		$empl_rec = $obj->selectWhere("userdetails","emailid","like",$p['to_emailid'],"char");
		if(mysqli_num_rows($empl_rec) == 1)
		{
			$empl_ptr = $empl_rec->fetch_assoc();
			$desig_rec = $obj->selectWhere("designationmaster","designationid","=",$empl_ptr['designation'],"int");
			$desig_ptr = $desig_rec->fetch_assoc();
			echo "<td>". $empl_ptr['username'] . "</td><td>PAN</td><td>" .$empl_ptr['panno'] . "</td><td>". $desig_ptr['designation']. "</td><td>". $empl_ptr['companynm']."</td>";
		}
		else
		{
		echo "<td>". $p['to_emailid'] . "</td><td>PAN</td><td>-</td><td>-</td><td>-</td>" ;
		}
		
		echo "<td>".$p['upsienddate']. "</td><td>".$p['messagebody']."</td></tr>";
		//echo "<td> <a href='updateremarks.php?emtrxid=".$p['emailtransactionid']. "'> Edit </a> <a href='deletemailrec.php?emtrxid=".$p['emailtransactionid']. "' onclick='return confirm()' > Delete </a></td></tr>";
		
	}
					
	$obj->dbDisconnect();			
	?>
</table>  
</div>
 </div>
 </div>
</body>
</html>