$(document).ready(function(){

	/*validation code*/
	$("#Error_destination").hide();
	$("#Error_trip_date").hide();
	$("#Error_num_day").hide();
	$("#Error_residenece").hide();
	$("#Error_bus_info").hide();
	$("#Error_sub_number").hide();
	$("#Error_shop_description").hide();
	$("#Error_photo").hide();
	
	$("#Error_photo1").hide();
	$("#Error_photo2").hide();
	$("#Error_photo3").hide();
	$("#Error_photo4").hide();
	$("#Error_photo5").hide();
	$("#Error_photo6").hide();

	$("#Error_photo_title1").hide();
	$("#Error_photo_title2").hide();
	$("#Error_photo_title3").hide();
	$("#Error_photo_title4").hide();
	$("#Error_photo_title5").hide();
	$("#Error_photo_title6").hide();

	$("#Error_trip_status").hide();
	$("#Error_price").hide();

	var Error_destination=false;
	var Error_trip_date=false;
	var Error_num_day=false;
	var Error_residenece=false;
	var Error_bus_info=false;
	var Error_sub_number=false;
	var Error_shop_description=false;
	var Error_photo=false;
	
	var Error_photo_title1=false;
	var Error_photo_title2=false;
	var Error_photo_title3=false;
	var Error_photo_title4=false;
	var Error_photo_title5=false;
	var Error_photo_title6=false;
	
	var Error_photo1=false;
	var Error_photo2=false;
	var Error_photo3=false;
	var Error_photo4=false;
	var Error_photo5=false;
	var Error_photo6=false;

	var Error_trip_status=false;
	var Error_price=false;


	$("#add_destination").focusout(function(){
        // alert("name");
        fun_add_destination();
	});
	$("#trip_date").focusout(function(){
        // alert("name");
        fun_trip_date();
	});
	$("#add_num_day").focusout(function(){
        // alert("name");
        fun_add_num_day();
	});
	$("#add_residenece").focusout(function(){
        // alert("name");
        fun_add_residenece();
	});
	$("#add_bus_info").focusout(function(){
        // alert("name");
        fun_add_bus_info();
	});
	$("#add_sub_number").focusout(function(){
        // alert("name");
        fun_add_sub_number();
	});
	$("#program_desc").focusout(function(){
        // alert("name");
        add_trip_description();
	});
	$('#add_photo').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update();
    });	
    $('#add_photo1').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update1();
    });
    $('#add_photo2').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update2();
    });
    $('#add_photo3').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update3();
    });
    $('#add_photo4').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update4();
    });
    $('#add_photo5').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update5();
    });
    $('#add_photo6').on('change', function() {
        // alert("add_photo");
        ValidateFileUpload_update6();
    });
    $("#add_price").focusout(function(){
        // alert("name");
         fun_add_price();
	});
	$("#add_trip_status").focusout(function(){
        // alert("name");
         add_trip_status();
	});
	
	$("#add_photo_title1").focusout(function(){
        // alert("name");
         add_trip_photo_title1();
	});
	$("#add_photo_title2").focusout(function(){
        // alert("name");
         add_trip_photo_title2();
	});
	$("#add_photo_title3").focusout(function(){
        // alert("name");
         add_trip_photo_title3();
	});
	$("#add_photo_title4").focusout(function(){
        // alert("name");
         add_trip_photo_title4();
	});
	$("#add_photo_title5").focusout(function(){
        // alert("name");
         add_trip_photo_title5();
	});
	$("#add_photo_title6").focusout(function(){
        // alert("name");
         add_trip_photo_title6();
	});
	

	$("#add_trip_submit").submit(function(){
		
        
		Error_destination=false;
		Error_trip_date=false;
		Error_num_day=false;
		Error_residenece=false;
		Error_bus_info=false;
		Error_sub_number=false;
		Error_shop_description=false;
		Error_photo=false;
		Error_photo1=false;
		Error_photo2=false;
		Error_photo3=false;
		Error_photo4=false;
		Error_photo5=false;
		Error_photo6=false;
		Error_price=false;
		Error_trip_status=false;

		Error_photo_title1=false;
		Error_photo_title2=false;
		Error_photo_title3=false;
		Error_photo_title4=false;
		Error_photo_title5=false;
		Error_photo_title6=false;


		fun_add_destination();
		fun_trip_date();
		fun_add_num_day();
		fun_add_residenece();
		fun_add_bus_info();
		fun_add_sub_number();
		add_trip_description();
		ValidateFileUpload_update();
		ValidateFileUpload_update1();
		ValidateFileUpload_update2();
		ValidateFileUpload_update3();
		ValidateFileUpload_update4();
		ValidateFileUpload_update5();
		ValidateFileUpload_update6();
		add_trip_status();
		fun_add_price();
		
		add_trip_photo_title1();
		add_trip_photo_title2();
		add_trip_photo_title3();
		add_trip_photo_title4();
		add_trip_photo_title5();
		add_trip_photo_title6();

		// alert(555)
		 if(Error_photo_title1==false && Error_photo_title2==false && Error_photo_title3==false && Error_photo_title4==false && Error_photo_title5==false && Error_photo_title6==false && Error_trip_status==false && Error_destination==false && Error_price==false &&Error_photo1==false &&Error_photo2==false&&Error_photo3==false&&Error_photo4==false&&Error_photo5==false&&Error_photo6==false&& Error_trip_date==false  && Error_num_day==false && Error_residenece==false &&Error_bus_info==false &&Error_sub_number==false&&Error_shop_description==false)
		 {
		 	
		 	return true;
		 }else{
		 	return false;
		 }

	});


    
   function fun_add_destination()
    {

        var add_destination=$("#add_destination").val();

		if(add_destination=='')
		{
			$("#Error_destination").html("أدخل وجهة الرحلة .");
			$("#Error_destination").show();
			Error_destination=true;
		}else{
			$("#Error_destination").hide();
		}
    }

 	function ValidateFileUpload_update()
    {       
        var fuData = document.getElementById('add_photo');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo").html("من فضلك أختر صورة");
			       $("#Error_photo").show();
			       Error_photo=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo").show();
			       Error_photo=true;            
                    }
                }
    } 

    function ValidateFileUpload_update1()
    {       
        var fuData = document.getElementById('add_photo1');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo1").html("من فضلك أختر صورة");
			       $("#Error_photo1").show();
			       Error_photo1=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo1").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo1").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo1").show();
			       Error_photo1=true;            
                    }
                }
    } 

    function ValidateFileUpload_update2()
    {       
        var fuData = document.getElementById('add_photo2');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo2").html("من فضلك أختر صورة");
			       $("#Error_photo2").show();
			       Error_photo2=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo2").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo2").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo2").show();
			       Error_photo2=true;            
                    }
                }
    } 

    function ValidateFileUpload_update3()
    {       
        var fuData = document.getElementById('add_photo3');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo3").html("من فضلك أختر صورة");
			       $("#Error_photo3").show();
			       Error_photo3=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo3").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo3").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo3").show();
			       Error_photo3=true;            
                    }
                }
    }

    function ValidateFileUpload_update4()
    {       
        var fuData = document.getElementById('add_photo4');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo4").html("من فضلك أختر صورة");
			       $("#Error_photo4").show();
			       Error_photo4=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo4").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo4").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo4").show();
			       Error_photo4=true;            
                    }
                }
    }

    function ValidateFileUpload_update5()
    {       
        var fuData = document.getElementById('add_photo5');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo5").html("من فضلك أختر صورة");
			       $("#Error_photo5").show();
			       Error_photo5=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo5").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo5").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo5").show();
			       Error_photo5=true;            
                    }
                }
    }

    function ValidateFileUpload_update6()
    {       
        var fuData = document.getElementById('add_photo6');
        var FileUploadPath = fuData.value;

        //To check if user upload any file
                if (FileUploadPath == '') {
                   $("#Error_photo6").html("من فضلك أختر صورة");
			       $("#Error_photo6").show();
			       Error_photo6=true;
                } else {
                    var Extension = FileUploadPath.substring(
                            FileUploadPath.lastIndexOf('.') + 1).toLowerCase();

        //The file uploaded is an image

        if ( Extension == "png" || Extension == "jpeg" || Extension == "jpg") 
        {
            $("#Error_photo6").hide();
                
        } 

        //The file upload is NOT an image
        else {
                   $("#Error_photo6").html("هذه الامتدات المسموح بها  PNG, JPG and JPEG");
			       $("#Error_photo6").show();
			       Error_photo6=true;            
                    }
                }
    }





    function fun_trip_date()
    {
    	var advertisement_duration=$("#trip_date").val();
        var advertisement_duration_length=$("#trip_date").val().length;
        if(advertisement_duration_length==0)
        {
        	$("#Error_trip_date").html("من فضلك أدخل تاريخ بداية الرحلة.");
			$("#Error_trip_date").show();
			Error_trip_date=true;
        }
        else{
                $("#Error_trip_date").hide();
            } 
    }

    function fun_add_num_day()
    {

    	var user_telephone1=$("#add_num_day").val();
        var user_telephone1_length=$("#add_num_day").val().length;
        if(isNaN(user_telephone1)==true)
            {
                 $("#Error_num_day").html("قيمة المدخل غير صحصية.");
			     $("#Error_num_day").show();
			     Error_num_day=true; 
            }else if(user_telephone1_length<1 || user_telephone1_length>2)
            {
                $("#Error_num_day").html("أدخل عدد للايام مناسب.");
			     $("#Error_num_day").show();
			     Error_num_day=true;
            }else{
                $("#Error_num_day").hide();
            }
    }

    function fun_add_residenece()
    {
    	var add_destination=$("#add_residenece").val();

		if(add_destination=='')
		{
			$("#Error_residenece").html("أدخل معلومات الاقامة.");
			$("#Error_residenece").show();
			Error_residenece=true;
		}else{
			$("#Error_residenece").hide();
		}	
    }

    function fun_add_bus_info()
    {
    	var add_destination=$("#add_bus_info").val();

		if(add_destination=='')
		{
			$("#Error_bus_info").html("أدخل معلومات الاقامة.");
			$("#Error_bus_info").show();
			Error_bus_info=true;
		}else{
			$("#Error_bus_info").hide();
		}
    }

    function fun_add_sub_number()
    {
    	var user_telephone1=$("#add_sub_number").val();
        var user_telephone1_length=$("#add_sub_number").val().length;
        if(isNaN(user_telephone1)==true)
            {
                 $("#Error_sub_number").html("قيمة المدخل غير صحصية.");
			     $("#Error_sub_number").show();
			     Error_sub_number=true; 
            }else if(user_telephone1_length<1 || user_telephone1_length>2)
            {
                $("#Error_sub_number").html("أدخل عدد للمشتركين مناسب.");
			     $("#Error_sub_number").show();
			     Error_sub_number=true;
            }else{
                $("#Error_sub_number").hide();
            }
    }

    function fun_add_price()
    {
    	var user_telephone1=$("#add_price").val();
        var user_telephone1_length=$("#add_price").val().length;
        if(isNaN(user_telephone1)==true)
            {
                 $("#Error_price").html("ادخل السعر بالجنيه المصري كرقم.");
			     $("#Error_price").show();
			     Error_price=true; 
            }else if(user_telephone1_length==0)
            {
                $("#Error_price").html("أدخل السعر .");
			     $("#Error_price").show();
			     Error_price=true;
            }else{
                $("#Error_price").hide();
            }
    }


    function add_trip_description()
    {
        var product_des=$("#program_desc").val();
        
		if(product_des=='')
		{
			$("#Error_shop_description").html("من فضلك ادخل البرنامج .");
			$("#Error_shop_description").show();
			Error_shop_description=true;
		}else{
			$("#Error_shop_description").hide();
		}
    }



    function add_trip_status()
    {
    	// alert(55);

        var product_des=$("#add_trip_status").val();
        // alert(product_des);
		if(product_des==null)
		{
			$("#Error_trip_status").html("من فضلك  اختر حالة الرحلة.");
			$("#Error_trip_status").show();
			Error_trip_status=true;
		}else{
			$("#Error_trip_status").hide();
		}
    }


    function add_trip_photo_title1()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title1").val();
        // alert(photo_title1);
		if(photo_title1=='')
		{
			$("#Error_photo_title1").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title1").show();
			Error_photo_title1=true;
		}else{
			$("#Error_photo_title1").hide();
		}
    }

    function add_trip_photo_title2()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title2").val();
        // alert(product_des);
		if(photo_title1=='')
		{
			$("#Error_photo_title2").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title2").show();
			Error_photo_title2=true;
		}else{
			$("#Error_photo_title2").hide();
		}
    }

    function add_trip_photo_title3()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title3").val();
        // alert(product_des);
		if(photo_title1=='')
		{
			$("#Error_photo_title3").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title3").show();
			Error_photo_title3=true;
		}else{
			$("#Error_photo_title3").hide();
		}
    }

    function add_trip_photo_title4()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title4").val();
        // alert(product_des);
		if(photo_title1=='')
		{
			$("#Error_photo_title4").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title4").show();
			Error_photo_title4=true;
		}else{
			$("#Error_photo_title4").hide();
		}
    }

    function add_trip_photo_title5()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title5").val();
        // alert(product_des);
		if(photo_title1=='')
		{
			$("#Error_photo_title5").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title5").show();
			Error_photo_title5=true;
		}else{
			$("#Error_photo_title5").hide();
		}
    }

    function add_trip_photo_title6()
    {
    	// alert(55);

        var photo_title1=$("#add_photo_title6").val();
        // alert(product_des);
		if(photo_title1=='')
		{
			$("#Error_photo_title6").html("من فضلك أكتب عنوان الصورة.");
			$("#Error_photo_title6").show();
			Error_photo_title6=true;
		}else{
			$("#Error_photo_title6").hide();
		}
    }


});