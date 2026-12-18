<?php
$to = "ruchia@compucom.co.in";
$subject = "This is a test HTML email";

$message = "
<html>
<head>
<title>This is a test HTML email</title>
</head>
<body>
<p>Test email. Please ignore.</p>
</body>
</html>
";

// It is mandatory to set the content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers. From is required, rest other headers are optional
$headers .= 'From: <rajesha@compucom.co.in>' . "\r\n";

$ok = mail($to,$subject,$message,$headers);
if($ok) {
            echo "Mail Sent to ". $to . " Successfully.";
            
         }else {
			    die("Sorry but the email could not be sent. Please go back and try again!");
         }
		 
?>