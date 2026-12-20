<?php
 session_start();

 include "connection_db.php" ;

 if(isset($_POST['login']))
 {
	 $username = $_POST['username'];
     $password = $_POST['password'];
	 
	 if(!empty($username)&&!empty($password))
	 {
		 $query_login="SELECT id ,username ,password FROM users where username ='{$username}' AND password ='{$password}' LIMIT 1";
		 //echo $query_login;
		 $perform_query_login=mysqli_query($connect,$query_login);
		 $number_row=mysqli_num_rows($perform_query_login);
		 if($number_row>0)
		 {
			 //success login
			 $row_data=mysqli_fetch_assoc($perform_query_login);
			 $_SESSION['id']=$row_data['id'];
			 $_SESSION['user']=$row_data['username'];
			 $_SESSION['message']="successfull login.";
			 header("Location: index.php");
		 }else{
			 //failed
			 $_SESSION['message']="this user doesn't exist";
			 header("Location: login.php");
		 }
	 }else
	 {
		//failed
		 $_SESSION['message']="All Values Required.";
		 header("Location: login.php"); 
	 }
	 
	 
 }else
 {
	 //faield
	  $_SESSION['message']="Error Occured.";
	 header("Location: login.php");
	 
 }



?>