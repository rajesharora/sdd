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
	</style>
	</head>
<body>

<?php
include("header_menu.php");
include ("Dbconfig.php");
?>
    <div class="container-fluid">
        <form method="post" action="<?php echo $_SERVER['PHP_SELF'];?>">
		<?php 
			echo "<h5>Welcome ";
			if(isset($_SESSION['loginid']) && !empty($_SESSION['loginid']))
			{ 
				echo strtok($_SESSION["loginid"], "-");
			}
			echo "</h5>"; 
		?>
		<h3>----> Add Employee Details  </h3>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Name:</label></div>  
				<div class="col-md-6"><input class="input_small" type="text" name="emplname" placeholder="first name" required></div>
			</div><br>
		</div>
		
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Email ID:</label></div>
				<div class="col-md-6"><input class="input-small" type="email" name="emailid" required></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Company/Firm:</label></div>  
				<div class="col-md-6"><input class="input_small" type="text" name="companyname" placeholder="Company/Firm name" ></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Designation</label></div>
				<div class="col-md-6">
				<select name="designation">
				<option value="0">select designation</option>
				<?php
					$obj=new Dbconfig();
					$obj->dbConnect();
					$arr_var = $obj->selectAll("designationmaster");
					while ($p = $arr_var->fetch_assoc())
					{
						echo  "<option value=". $p['designationid']. ">". $p['designation'] . "</option>";
					}
					$obj->dbDisconnect();			
					?>
				</select></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Date Of Birth</label></div>
				<div class="col-md-6"><input class="input-small" type="date" name="dob"></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Address</label></div>
				<div class="col-md-6"><textarea name="address" id="address" rows="3" cols="10"></textarea></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Mobile No.:</label></div>
				<div class="col-md-6"><input class="input-small" type="tel" name="mobileno" maxlength="10"></div>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-3"><label>Aadhar No:</label></div> 
			<div class="col-md-6"><input class="input_xsmall" type="text" name="aadharno" ></div><br><br>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-3"><label>PAN No:</label></div> 
			<div class="col-md-6"><input class="input_xsmall" type="text" name="panno" ></div><br><br>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-3"><label>DP ID:</label></div> 
			<div class="col-md-6"><input class="input_xsmall" type="number" name="dpid" ></div><br><br>
			</div><br>
		</div>
		<div class="form-group1">
			<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-3"><label>Client ID:</label></div> 
			<div class="col-md-6"><input class="input_xsmall" type="number" name="clientid" ></div><br><br>
			</div><br>
		</div>
	
		<br>
		<div class="form-group1">
			<div class="row">
				<div class="col-md-2"></div>
				<div class="col-md-3"><label>Enter Password:</label></div>
				<div class="col-md-6"><input class="input_small" type="password" name="passwd" required></div>
			</div>
		</div>		
		<div class="form-group1">
			<div class="row">
				<div class="col-md-10" style="margin-top:20px;"><center><input type="submit"> <input type="reset"></center>	</div>
			</div>
		</div>
    </form>
	</div>
	
	<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	echo "<h2>Thanks</h2>";
	
		$obj=new Dbconfig();
		$obj->dbConnect();

	$usertype = 2;	
	$usrid = -1;
	$emplname=$_POST['emplname'];
	$emailid = $_POST['emailid'];
	$company = $_POST['companyname'];
	$designation = $_POST['designation'];
	$address = $_POST['address'];
	$dob = date("Y-m-d",strtotime($_POST['dob']));
	$mobileno=$_POST['mobileno'];
	$aadharno=str_replace(" ","",$_POST['aadharno']);
	$panno=$_POST['panno'];
	$dpid=$_POST['dpid'];
	$clientid=$_POST['clientid'];
	$passwd=$_POST['passwd'];
	$enpwd = password_hash($passwd,PASSWORD_DEFAULT);
	$loginid = strtok($emplname, " ");
	
	$reg_sql = "INSERT INTO userdetails(username, emailid, companynm, designation, address, dob, aadharno, panno, mobileno, dpid, clientid) VALUES ( '$emplname','$emailid', '$company', $designation,'$address','$dob','$aadharno','$panno','$mobileno','$dpid','$clientid' )";
	$usrid = $obj->InsertDataRtId($reg_sql);
	if ($usrid != -1) 
	{
		echo " <br> User Registration Details inserted successfully";
	} 
	else 
	{
		echo "<br> Error: User Registration Details " ;
	}
	$loginid .= "-".$usrid ;
	$login_sql="insert into userlogindetails (userid,loginid,password,usertypeid) values ($usrid, '$loginid' , '$enpwd',$usertype)";
	$res= $obj->InsertData($login_sql);
	if ($res) 
	{
    echo "Login created for ". $loginid;
	} 
	else 
	{
    echo "Error:login" ;
	}
}
?>
</body>
</html>