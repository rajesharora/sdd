function validateName(name) 
{
	var alpha = /^[a-zA-Z\s-, ]+$/;  
	var Number= /^[0-9]+$/;
	var letterNumber= /^[0-9a-zA-Z\s-, ]+$/;
	var passat = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z\s-, ]*$/;
	var passat1 = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z0-9\s-, ]*$/;
	if (name.value == "")
	{
		alert('Please enter Name');
		return false;
	}
	else if (name.value.trim()=="")
	{
		alert("Please enter a valid name");
		return false;
	}
	else if (!name.value.match(alpha))
	{
		if(name.value.match(letterNumber))
		{
			alert("only character is allowed");
			return false;
		}
		else if(name.value.match(passat))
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
function validateMobNo(mobno) 
{
     var IndNum = /^[0]?[6789]\d{9}$/;
	  q=mobno.value;
	   var p=q.charAt(0);
		 var letterNumber= /^[0-9a-zA-Z\s]+$/;
	 var passat = /^[!@#$%^&*()_ +\-=\[\]{};':"\\|,.<>\/?\s-, 0-9]*$/;
	 var passat1 = /^[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z0-9\s-, ]*$/;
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
		else if(mobno.value.match(passat))
		{
			alert("special character is not allowed");
			return false;
		}
		else 
		{
			alert("combination of character and special character is not allowed");
			return false;
		}
	}
   else
   {
     return true;
   }
	
} 	
function validateSelectBox(text1) 
{
		
        if (text1.value == -1)
		{
            alert("Please select an option!");
            return false;
        }
        return true;
}
function fillcity(state)
{
			
			var stateid=state.value;
			$("#citydiv").load("Getcities.php?state="+stateid);
			validateSelectBox(state);

}
function validateListBox(ListBoxwordvalueect)
{
	var tot=0;
	if (ListBoxwordvalueect.value==-1)    
	{
	   alert('Please select valid value from a list');
		return false;
   }
	for (var i = 0;i < ListBoxwordvalueect.length; i++)
    {
		if (ListBoxwordvalueect.options[i].selected == false)
		{
			tot=tot+1;
		}
	}
	if (ListBoxwordvalueect.length==tot)    
   {
	   alert('Please select  from a list');
		return false;
   }
}
function validateEmail(emailid)
{
	var mailpassat = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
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
	else if(emailid.value.match(mailpassat))
	{
		return true;
	}
	else
	{
		alert("You have entered an invalid email address!");    
		return false;
	}
}
function validatePassword(pass)
{
	re1 = /[a-z]/;
	re2 = /[A-Z]/;
	var re = /[0-9]/;
	var re3 = /^[!@#$%^&()_+\-=\[\]{};':"\\|,.<>\/?a-zA-Z\s-, ]$/;
	var req=/^[$@]*$/;
	if(pass.value == "")
	{
		alert("enter the pass");
	}
	else if(!re.test(pass.value))
	{
      alert("Error: pass must contain at least one number (0-9)!");
       return false;
	   
     }
	 else if(!re1.test(pass.value))
	 {
        alert("Error: pass must contain at least one lowercase letter (a-z)!");
        return false;
     }
      else if(!re2.test(pass.value))
	  {
        alert("Error: pass must contain at least one uppercase letter (A-Z)!");
        return false;
      }
	else if(pass.value.length < 6)
	{
		alert("Error: pass must contain at least six characters!");
		return false;
	}
	 else
	 {
        return true;
	}
}

function validateRequired(text)
{
    if (text.value == "")
	{
		alert("Please input a Value");
		return false;
	}
	else 
	{
		return true; 
	}
}
function validateCheckBox()
{
    var form_data = new FormData(document.querySelector("form"));
    if(!form_data.has("proid[]"))
    {
        document.getElementById("chk_option_error").style.visibility = "visible";
      return false;      
    }
    else
    {
        document.getElementById("chk_option_error").style.visibility = "hidden";
      return true;
    }

}
function validateDate() {
			var date =
				document.getElementById('date').value;
			
			var inpDate = new Date(date);
			var currDate = new Date();
			
			if(inpDate.setHours(0, 0, 0, 0) >
					currDate.setHours(0, 0, 0, 0))
			{
				 document.getElementById("chk_option_error").style.visibility = "hidden";
      return true;
			}
			else {
			alert("please select upcoming date");
			
      return false;  
			}		
		}
function checkWordLen(obj){
	   var wordLen = 5; // Maximum word length
	 var obj1 = document.getElementById("t1");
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