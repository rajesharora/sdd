function selectbox(ddlFruits) 
	{
		//alert(ddlFruits.value);
        if (ddlFruits.value == -1)
		{
            //If the "Please Select" option is selected display error.
            alert("Please select an option!");
            return false;
        }
        return true;
    }
function fillcity(state)
		{
			
			var stateid=state.value;
			$("#citydiv").load("Getcities.php?state="+stateid);
			selectbox(state);
		}
	 function validate_mobno(mobno) {
   // var mobno = document.getElementById("MobileNumber1");
     var IndNum = /^[0]?[6789]\d{9}$/;
	 q=mobno.value;
	   var p=q.charAt(0);
	   var letterNumber= /^[0-9a-zA-Z\s]+$/;
	 var format = /^[!@#$%^&*()_ +\-=\[\]{};':"\\|,.<>\/?\s-, 0-9]*$/;
	 var format1 = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z0-9\s-, ]*$/;

if (mobno.value == "") 
	 {
        alert('Please enter Mobile Number');
        return false;
	}	
else if (mobno.value.trim()=="")
	{
	alert("Please enter a valid Mobile Number");
	return false;
	}
     else if((p!=6)&&(p!=7)&&(p!=8)&&(p!=9))
	   {
	   alert("start with 6,7,8,9");
	   return false;
	   }
	 else if(mobno.value.length != 10)
		{
		alert('mobileno should be 10 digit');
		return false;
		}
else if(!mobno.value.match(IndNum))
	{
     if(mobno.value.match(letterNumber))
	{
	alert("only digit is allowed");
	return false;
	}
	else if(mobno.value.match(format))
	{
	alert("special character is not allowed");
	return false;
		}
		else  {
	alert("combination of character and special character is not allowed");
	return false;
		}
	}
   else
   {
 //  alert("successful");
    return true;
   }
	
} 	
	function Validate_name(firstname) 
	{
		var alpha = /^[a-zA-Z\s-, ]+$/;  
		var Number= /^[0-9]+$/;
		var letterNumber= /^[0-9a-zA-Z\s-, ]+$/;
		var format = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z\s-, ]*$/;
		var format1 = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z0-9\s-, ]*$/;
		if (firstname.value == "")
		{
			alert('Please enter Name');
			return false;
		}
		else if (firstname.value.trim()=="")
		{
			alert("Please enter a valid name");
			return false;
		}
		else if (!firstname.value.match(alpha))
		{
			if(firstname.value.match(letterNumber))
			{
				alert("only character is allowed");
				return false;
			}
			else if(firstname.value.match(format))
			{
				alert("only character is allowed");

				return false;
			}
			else
			{
				alert('number and special character is not allowed');
				return false;		
			}
		}
   
		else
		{
			return true;
		}
	}
	function ValidateEmail(emailid)
{
var mailformat = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
if (emailid.value.trim() == "") 
	 {
        alert('Please enter  valid Email Address');
        return false;
	}	
else if(emailid.value == "")
	{
	alert("Please enter a Email Address");
	return false;
	}
 else if(emailid.value.match(mailformat))
{
//alert("You have entered a valid email address ");    //The pop up alert for a valid email address
return true;
}
else
	
{
alert("You have entered an invalid email address!");    //The pop up alert for an invalid email address
return false;
}
}
function checkWordLen(obj){
	   var wordLen = 20; // Maximum word length
	 var obj1 = document.getElementById("desc");
      var len = obj.value.split(/[\s]+/);
	  var len1=obj.value;
	  
       if(len.length > wordLen){
           alert("You cannot put more than "+wordLen+" words in this text area.");
           obj.oldValue = obj.value!=obj.oldValue?obj.value:obj.oldValue;
           obj.value = obj.oldValue?obj.oldValue:"";
           return false;
       }
	else if (obj.value=="")
	{
	 alert("Please enter textarea");
	return false;
	}
else if (obj.value.trim()=="")
	{
	alert("Please enter a valid textarea");
	return false;
	}
	else{
     return true;}
   }
   
   function checkForm(form)
  {
		re1 = /[a-z]/;
		re2 = /[A-Z]/;
		var re = /[0-9]/;
		var re3 = /^[!@#$%^&()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z\s-, ]$/;
		var req=/^[$@]*$/;
		
		if(form.value == "")
		{
			alert("enter the password");
		}
else if(!re.test(form.value)) {
        alert("Error: password must contain at least one number (0-9)!");
        form.focus();
        return false;
      }
	  else if(!re1.test(form.value)) {
        alert("Error: password must contain at least one lowercase letter (a-z)!");
        form.focus();
        return false;
      }
      else if(!re2.test(form.value)) {
        alert("Error: password must contain at least one uppercase letter (A-Z)!");
        form.focus();
        return false;
      }
		else if(form.value.length < 6)
		{
			alert("Error: Password must contain at least six characters!");
			form.focus();
			return false;
		}
		
   
         else{
    
    return true;
}
  
  }
  function req(empt)
{
    //var empt = document.getElementById("text1");
     
//var empt = document.forms["form1"]["text1"].value;
if (empt.value == "")
{
alert("Please input a Value");
return false;
}
else 
{
alert('Code has accepted');
return true; 
}
}
		
function validateUser()
		{
			var uid=document.getElementById("usrnm").value;
			$("#uservaliddiv").load("getUserValidationMsg.php?user="+uid);
		}
		
		function validate_reg()
		{
		 var $p = 
		 Validate_name(vendorname);
		alert(p);
		if(p == false)
		return false;
		else 
		
		return true;
		//return ValidateEmail(emailid);
		//return validate_mobno(ph1);
		//return validate_mobno(ph2);
		//return fillcity(state);
		//return  req(address);
		//return  checkWordLen(vendordesc);
		}