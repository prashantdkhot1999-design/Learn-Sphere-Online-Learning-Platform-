function formValidate()
{
	  var namepattern =/^[A-Za-z\s]+$/;
	  
	  var emailpattern=/^[A-Za-z0-9._]{3,}@[A-Za-z]{3,}[.]{1}[A-Za-z.]{2,6}$/;	
	  var numberpattern = /^[0-9]+$/;
	  var collegepattern =/^[A-Za-z\s]+$/;
	  
	  var passpattern=/^(?=.*[0-9])(?=.*[- ?!@#$%^&])(?=.*[A-Z])(?=.*[a-z])[a-zA-Z0-9- ?!@#$%^&]{8,20}$/; 
      var hintpattern =/^[A-Za-z\s]+$/;
      
	  
	     var name = document.getElementById('username').value;
	     var email = document.getElementById('email').value;
	     var mobile = document.getElementById('mobile').value;
	     var date = document.getElementById('dob').value;
	     var college = document.getElementById('college').value;
	     var pass = document.getElementById('password').value;
	     var hint = document.getElementById('hint').value;



	 //username validation code
         if(name=="" || name.length<3 || name.length>15)
		 {
			  alert("Please provide a valid name");
			  document.myForm.name.focus();
			  document.myForm.name.style.border="solid 1.5px red";
			  return false;
		 }
         if(!name.match(namepattern))
		 {

			alert( "Please provide your username!" );
            document.myForm.name.focus();
			document.myForm.name.style.border="solid 1.5px red";
            return false;
		 }
		 //username validation code end here
		
        
		//email validation code 
	if(email=="")
		{
			alert( "Please enter valid email" );
            document.myForm.email.focus();
			document.myForm.email.style.border="solid 1.5px red";
            return false;
		}
		if(!email.match(emailpattern))
		{
			alert( "Please enter valid email" );
            document.myForm.email.focus();
			document.myForm.email.style.border="solid 1.5px red";
            return false;
		}
		
		//mobile number validation
		if(mobile=="")
		{
			alert( "No blank mobile number is allowed" );
            document.myForm.mobile.focus();
			document.myForm.mobile.style.border="solid 1.5px red";
            return false;
		}
		if(mobile.length<10 || mobile.length>=11)
		{
			alert( "Please provide 10 digit mobile number" );
            document.myForm.mobile.focus();
			document.myForm.mobile.style.border="solid 1.5px red";
            return false;
		}
		if(!mobile.match(numberpattern))
		{
			alert( "Please enter valid mobile number" );
            document.myForm.mobile.focus();
			document.myForm.mobile.style.border="solid 1.5px red";
            return false;
		}
		
		
		//mobile Validation ended here.

		//Dob validation
			

			var varDate= new Date(date); //dd-mm-yy
			var tod= new Date();
			var today= new Date(tod.toDateString());
			
			if(varDate >= today){
				alert("Please enter valid DOB");
				return false;
			}
   
		//Dob validation
		
		
		//college validation	

	 if(college=="" || college.length<5 || college.length>50)
		 {
			  alert("Please provide a valid college name");
			  document.myForm.college.focus();
			  document.myForm.college.style.border="solid 1.5px red";
			  return false;
		 }
         if(!name.match(collegepattern))
		 {

			alert( "Please provide your college name" );
            document.myForm.college.focus();
			document.myForm.college.style.border="solid 1.5px red";
            return false;
		 }
		 
		 
		//college validation end here	
		
		//password validation
		if(pass=="")
		{
			alert( "No blank password is allowed" );
            document.myForm.password.focus();
			document.myForm.password.style.border="solid 1.5px red";
            return false;
		}
	
		if(!pass.match(passpattern))
		{
			alert( "Please enter valid password" );
            document.myForm.password.focus();
			document.myForm.password.style.border="solid 1.5px red";
            return false;
		}
		
		//password validation end here
		
			 //hint validation code
         if(hint=="" || hint.length<3 || hint.length>15)
		 {
			  alert("Please provide a valid hint");
			  document.myForm.hint.focus();
			  document.myForm.hint.style.border="solid 1.5px red";
			  return false;
		 }
         if(!hint.match(hintpattern))
		 {

			alert( "Please provide your username!" );
            document.myForm.hint.focus();
			document.myForm.hint.style.border="solid 1.5px red";
            return false;
		 }
		 //username validation code end here
		
		//confirm password validation
		/*if(cpass!=pass)
		{
			alert( "Passwords are not matched" );
            document.myForm.cpassword.focus();
			document.myForm.cpassword.style.border="solid 3px red";
            return false;
		}
		
		//address validation
        if(address="" || address.length<5 || address.length>50)
		{
			alert( "Please enter valid address" );
            document.myForm.address.focus();
			document.myForm.address.style.border="solid 3px red";
            return false;
		}
		//birthplace validation
        if(birthplace="" || birthplace.length<5 || birthplace.length>20)
		{
			alert( "Please enter valid birthplace" );
            document.myForm.birthplace.focus();
			document.myForm.birthplace.style.border="solid 3px red";
            return false;
		}
		
		//gender validation or radio button validation
		var valid=false;
		
		for(var i=0; i<gender.length; i++)
		{
			if(gender[i].checked)
			{
				valid=true;
				break;
			}
		}
		if(valid==false)
		{
			alert( "Please select Gender");
            return false;
		}*/
	
} 




//Admin login validation

function form1Validate()
{
	 var name = document.getElementById('username').value;
	 var pass = document.getElementById('password').value;

	// adminname validation
	  if(name=="")
	  {
		  alert("please enter name");
		  return false;
	  }
	  
	// password validation
	  if(pass=="")
	  {
		  alert("please enter password");
		  return false;
	  }
}



//user login validation

function form2Validate()
{
	 var mobile = document.getElementById('mobile').value;
	 var pass = document.getElementById('password').value;

	// mobile number validation
	  if(mobile=="")
	  {
		  alert("please enter mobile number");
		  return false;
	  }
	  
	// password validation
	  if(pass=="")
	  {
		  alert("please enter password");
		  return false;
	  }
}