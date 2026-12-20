$(document).ready(function(){

	/*validation code*/
	$("#Error_Name").hide();
	$("#Error_Pass").hide();
	$("#Error_gender").hide();
	$("#Error_tele1").hide();
	
	var Error_Name=false;
	var Error_Pass=false;
	var Error_gender=false;
	var Error_tele1=false;
	

	$("#add_name").focusout(function(){
        // alert("name");
        check_user_name();
	});
	$("#add_pass").focusout(function(){
        // alert("pass");
        check_add_user_password();
	});
	$("#add_gender").focusout(function(){
        // alert("gender");
        add_user_gender();
	});
	$("#add_tele1").focusout(function(){
        // alert("tele1");
        add_telephone1();
	});
	

	$("#add_user_submit").submit(function(){
		
        
		Error_Name=false;
		Error_Pass=false;
		Error_gender=false;
		Error_address=false;
		Error_tele1=false;
		Error_tele2=false;

		check_user_name();
		check_add_user_password();
		add_user_gender();
		add_telephone1();
		
		 if(Error_Name==false && Error_Pass==false  && Error_gender==false && Error_tele1==false)
		 {
		 	return true;
		 }else{
		 	return false;
		 }

	});


	function check_user_name()
    {
        
         
        var user_name_length=$("#add_name").val().length;
        var user_name=$("#add_name").val();
		if(user_name_length<3 || user_name_length>20)
		{
			$("#Error_Name").html("* يجب أن يكون الأسم ما بين ال 3 إلي 20 حرف");
			$("#Error_Name").show();
			Error_Name=true;
		}else if(isNaN(user_name)==false)
        {
            $("#Error_Name").html("* الأسم غير صحيح");
			$("#Error_Name").show();
			Error_Name=true;
        }else if(isNaN(user_name[0])==false)    
        {
          $("#Error_Name").html("* الأسم لا يبدء برقم");
			$("#Error_Name").show();
			Error_Name=true;  
        }
        else{
                $("#Error_Name").hide();
         }
			
    }

    
    function check_add_user_password()
    {
        	var password_length=$("#add_pass").val().length;
            if(password_length<8)
                {
                    $("#Error_Pass").html("* يجب أن تكون كلمة المرور علي الأقل ثمانية أحرف ");
                    $("#Error_Pass").show();
                    Error_Pass=true;
                }else{
                    $("#Error_Pass").hide();

                }

    }



    function add_user_gender()
    {
        var gender=$("#add_gender").val();

		if(gender==null)
		{
			$("#Error_gender").html("أختر الرتبة.");
			$("#Error_gender").show();
			Error_gender=true;
		}else{
			$("#Error_gender").hide();
		}
    }

    function add_telephone1()
    {
        var user_telephone1=$("#add_tele1").val();
        var user_telephone1_length=$("#add_tele1").val().length;
        if(isNaN(user_telephone1)==true)
            {
                 $("#Error_tele1").html("رقم تليفون غير صحيح.");
			     $("#Error_tele1").show();
			     Error_tele1=true; 
            }else if(user_telephone1_length<10 || user_telephone1_length>12)
            {
                $("#Error_tele1").html(" رقم التليفون غير صحيح.");
			     $("#Error_tele1").show();
			     Error_tele1=true;
            }else{
                $("#Error_tele1").hide();
            }
    }


});