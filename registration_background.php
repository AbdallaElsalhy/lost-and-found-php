<?php
	session_start();
  	include "connection_db.php";

  	if(isset($_POST['register']))
  	{
  		$user_name=mysqli_real_escape_string($connect,$_POST['Username']);
  		$email=mysqli_real_escape_string($connect,$_POST['Email']);
  		$password1=mysqli_real_escape_string($connect,$_POST['Password1']);
  		$password2=mysqli_real_escape_string($connect,$_POST['Password2']);
  		

  		

  		if(!empty($user_name)&&!empty($email)&&!empty($password1)&&!empty($password2))
  		{
  			echo "<br/>".$user_name."/".$email."/".$password1."/".$password2;	

  			if(!filter_var($email, FILTER_VALIDATE_EMAIL))
  			{
  				$_SESSION['Message']="Not Valid Email";
  				header("Location: registration.php");
  			}

  			if($password1==$password2)
  			{
  					$query_check_email="SELECT `id` FROM `users` WHERE `Email`='{$email}'";
		  			$perform_check_email=mysqli_query($connect,$query_check_email);
		  			$number_email=mysqli_num_rows($perform_check_email);
		  			if($number_email>0)
		  			{
		  				$_SESSION['Message']="This Email Already Exists.";
		  				header("Location: registration.php");
		  			}else
		  			{

		  				//inserts
		  				$query_register="INSERT INTO `users`(`username`, `password`, `Email`) VALUES ('{$user_name}','{$password1}','{$email}')";
		  				$perform_query_register=mysqli_query($connect,$query_register);
		  				if($perform_query_register)
		  				{
		  					$_SESSION['Message']="Successful Registeration process.";
		  					header("Location: login.php");
		  				}else
		  				{
		  					$_SESSION['Message']="Registeration process Failed.";
		  					header("Location: registration.php");
		  				}

		  			}
  			}else
  			{
  				$_SESSION['Message']="passwords should be matched.";
		  					header("Location: registration.php");
  			}
  			
  		}else
  		{
  			$_SESSION['Message']="All Values Must Be Inserted";
			header("Location: registration.php");

  		}
  		


  	}
?>