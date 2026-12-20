<?php
//start session
session_start();
include_once("../php_includes/connection_db.php");
include_once("../php_includes/funtions.php");
if( isset($_POST['login_sub']) )
{
    //getting email 
    $unique_name=mysqli_real_escape_string($connect, $_POST['unique_name']);
	//getting password
    $password=$_POST['password'];
    
    //query check the validation of the account 
    $query="SELECT  `id`,`username`, `Email`, `password` FROM `users` WHERE `username`='$unique_name'  LIMIT 1";
//    echo $query;
    $perform_check=mysqli_query($connect,$query);
    $row = mysqli_fetch_assoc($perform_check);
    $check_unique_name=mysqli_num_rows($perform_check);
    
    //check validaty
    if($check_unique_name>0)
    {

        //setting values 
        $admin_id=$row['id'];
        $unique_name=$row['username'];
        $Email=$row['Email'];
        $password=$row['password'];
        
        //setting password
        $hashed_password=cryptPass($password);
        
        if(crypt($password, $hashed_password) == $hashed_password )
        {
            
            //setting the sessions
            $_SESSION['user_id']=$admin_id;
            $_SESSION['user_name']=$unique_name;
            $_SESSION['Email']=$Email;
            $_SESSION['password']=$password;
            
            
            header("location: ../manage_users.php");    
            
            
        }else
        {

            //error password
            $message="<div class=\"error_login\">كلمة مرور غير صحيحة</div> ";
 			$_SESSION['Message_login']=$message;
 			header("location: login.php");
            
        }
    }else
    {
        //error email
        $message="<div class=\"error_login\">أسم المستخدم غير صحيح.</div> ";
        $_SESSION['Message_login']=$message;
        header("location: login.php");
    }
    
    
}else
{
    //error email
    $message="<div class=\"error_login\">حدث خطا أثنا تسجيل الدخول.</div> ";
    $_SESSION['Message_login']=$message;
    header("location: login.php");
}
    
?>