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
	<script>
	function chgfromuser()
	{
		var userid=document.getElementById("from_emp").value;
		$("#useremaildiv").load("getuseremail.php?usrid="+userid);		
	}
	</script>
	
</head>
<body>
<?php
include("header_menu.php");
include ("Dbconfig.php");
?>
<div class="container-fluid">

	<h3>Share Document And Information</h3>
	<br>
	<form name = "filepost" method = "post" action = "<?php echo $_SERVER['PHP_SELF'];?>" enctype = "multipart/form-data">
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Document Type</label></div>  
			<div class="col-md-3">
				<select name="doctype">
				<option value="20">Select document type</option>
				<?php
				$obj=new Dbconfig();
				$obj->dbConnect();
				$arr_var = $obj->selectAll("documenttype");
				while ($p = $arr_var->fetch_assoc())
				{
					echo  "<option value=". $p['doctypeid']. ">". $p['doctype'] . "</option>";
				}
				$obj->dbDisconnect();			
				?>
				</select>
			</div>
			
		</div><br>
	</div>
<!--	
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Email Date Time</label></div>  
			<div class="col-md-2">
			<input type="datetime-local" name="emaildttm" > 
			</div>
		</div><br>
	</div>
			
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Financial Year</label></div>  
			<div class="col-md-2">
				<select name="financialyr" id="financialyr">
					<option value="2022-2023">1 Apr.2022 - 31 Mar.2023</option>
					<option value="2021-2022">1 Apr.2021 - 31 Mar.2022</option>
					<option value="2020-2021">1 Apr.2020 - 31 Mar.2021</option>
					<option value="2019-2020">1 Apr.2019 - 31 Mar.2020</option>	
				</select>
			</div>
			
		</div><br>
	</div>

	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>From</label></div>
			<div class="col-md-3">
			<select name="from_emp" id="from_emp" onchange="chgfromuser()">
			 <?php
				/*$obj=new Dbconfig();
				$obj->dbConnect();
				$arr_var = $obj->selectWhere("userdetails","userid","=",$_SESSION["userid"],"int");
				while ($p = $arr_var->fetch_assoc())
				{
					echo  "<option value=". $p['userid']. ">". $p['username'] . "</option>";
					$emailid = $p["emailid"];
				}
				$arr_var = $obj->selectAll("userdetails");
				while ($p = $arr_var->fetch_assoc())
				{
					if($p['userid'] == $_SESSION["userid"])
					{
						continue;
					}
					echo  "<option value=". $p['userid']. ">". $p['username'] . "</option>";
				}
				$obj->dbDisconnect();	*/		
				?> 
			</select>
			</div>
			<div id="useremaildiv" name="useremaildiv" class="col-md-3" style="border:1px solid black;">
				<?php //echo $emailid; ?>
			</div>
		</div><br>
	</div>
	-->	
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Email To</label></div>
			<div class="col-md-3">
			<select name="emaila[]" id="emaila[]" size="12" multiple="multiple">
			<?php
				$obj=new Dbconfig();
				$obj->dbConnect();
				$arr_var = $obj->selectAll("userdetails");
				while ($p = $arr_var->fetch_assoc())
				{
					
					echo  "<option value='". $p['emailid']. "' >". $p['username'] . "</option>";
				}
				$obj->dbDisconnect();			
				?>
			</select>
			</div>				
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			
			<div class="col-md-1"><label>CC</label></div>
			<div class="col-md-3"><input name = "mailcc" type = "email"  id = "mailcc" size="30" multiple ></div>
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Nature of Information</label></div>
			<div class="col-md-7"><input type="text" name="subject" id="subject" size="70"></div>
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-7">
				<textarea name = "msgbody" id = "msgbody" rows="5" cols="60" placeholder="Remarks here"></textarea>
			</div>
		</div><br>
	</div>
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-1"><label>Attachment</label></div>
			<div class="col-md-7"><input name= "fileea"  type = "file" id = "fileea"></div>
		</div><br>
	</div><br>
	<div class="form-group1">
		<div class="row">
		<div class="col-md-2"></div>
			<div class="col-md-2"><label>UPSI End Date</label></div>
			<div class="col-md-1">
				<input type="date" name="upsienddt" value="<?php echo date('Y-m-d'); ?>"> 
			</div>
		</div>
	</div><br><br>
		
	<div class="form-group1">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-2"><input type="submit"></div>
			<div class="col-md-2"><input type="reset"></div>
		</div><br>
	</div>
	</form>
</div>
			          
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	$file = $_FILES["fileea"]["name"];
	//$from_empid = $_POST["from_emp"];
	$from_empid = $_SESSION["userid"];
	$ccline = $_POST["mailcc"];
	$doctypeid = $_POST["doctype"];
	$docvalid_fromdt = date("Y-m-d");
	$docvalid_uptodt = date("Y-m-d");
	$mail_to= $_POST['emaila'];
	$subject= $_POST["subject"];
	$messagebody=$_POST["msgbody"];
	$attachfilename = $file;
	$enterby = $_SESSION["userid"];
	$docdate = date("Y-m-d");
	$emaildate	 = date("Y-m-d h:i:s"); 
	$fnyr = "2022-2023"; 
	//$emaildate	 = date("Y-m-d h:i:s",strtotime($_POST["emaildttm"])) ;
	//$fnyr = $_POST["financialyr"];
	$upsienddate = date("Y-m-d",strtotime($_POST["upsienddt"]));
	$obj=new Dbconfig();
	$obj->dbConnect();
	$arr_var = $obj->selectWhere("userdetails","userid","=",$from_empid,"int");
	$p = $arr_var->fetch_assoc();
	$from_name= $p['username'];
	$from_mail= $p['emailid'];
	
	//$arr_var = $obj->selectWhere("userdetails","emailid","like",$mail_to,"char");
	//$p = $arr_var->fetch_assoc();
	//$to_empid = $p['userid'];
	
	$uid = md5(uniqid(time()));
	$filename = basename($file);
		
	if ($file) 
	{     
        move_uploaded_file($_FILES["fileea"]["tmp_name"],  'temp/'.basename($_FILES['fileea']['name']));
		$file = "temp/".$file; // Path to the file
		$file_size = filesize($file);
		$handle = fopen($file, "r");
		$content = fread($handle, $file_size);
		fclose($handle);
		$content = chunk_split(base64_encode($content));
		$fileatt_type = "application/octet-stream"; // File Type 
        
		
		 
		
		// Basic headers
		$header = "From: ".$from_name." <".$from_mail.">".PHP_EOL;
		
		if(!is_null($ccline) && !empty($ccline))
		{
		$header .= "Cc: " . $ccline .PHP_EOL;
		}
		$header .= "Reply-To: ".$from_mail . PHP_EOL;
		$header .= "MIME-Version: 1.0\r\n";
		$header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"";

		// Put everything else in $message
		$message = "--".$uid.PHP_EOL;
		$message .= "Content-Type: text/html; charset=ISO-8859-1".PHP_EOL;
		$message .= "Content-Transfer-Encoding: 8bit".PHP_EOL.PHP_EOL;
		$message .= $messagebody .PHP_EOL;
		$message .= "--".$uid.PHP_EOL;

		$message .= "Content-Type: application/octet-stream; name=\"".$filename."\"".PHP_EOL;
		$message .= "Content-Transfer-Encoding: base64".PHP_EOL;
		$message .= "Content-Disposition: attachment; filename=\"".$filename."\"".PHP_EOL;
		$message .= $content.PHP_EOL;
		$message .= "--".$uid."--";
		//error_reporting(0);
		//if (mail($mail_to, $subject, $message, $header))
		//{
			echo "<h3>Mail Sent</h3> ";
			$emailid=-1;
			foreach($mail_to as $value_mailto)
			{
				$insert_sql="INSERT INTO email_transaction(from_empid, to_emailid, ccline, subject, doctypeid, docvalid_fromdt, docvalid_uptodt, messagebody, attachfilename,  enterby, docdate, emaildate, financialyr, upsienddate) VALUES ($from_empid,'$value_mailto','$ccline','$subject',$doctypeid,'$docvalid_fromdt','$docvalid_uptodt','$messagebody','$attachfilename','$enterby','$docdate','$emaildate','$fnyr','$upsienddate')";
				$emailid = $obj->InsertDataRtId($insert_sql);
				if ($emailid != 0) 
				{
					echo "<h4>email transaction recorded for $value_mailto </h4>";
				}
				else
				{
					echo "<h4>Error: email transaction Not recorded for $value_mailto </h4>";
					echo $insert_sql;
				}
			}
		//} 
		//else
		//{
		//	echo "<h3>Mail Not Sent</h3> ";
		//}
	}
	else
	{
		echo "please select the file for attachment";
	}
$obj->dbDisconnect();	
}

?>
</body>
</html>
