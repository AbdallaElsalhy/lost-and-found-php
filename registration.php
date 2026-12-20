
<?php
  
  session_start();
  include "connect.php";

   if( isset($_SESSION['user']))

    {   
         header("Location:recive.php");
         exit();
    }
    

?>





<!DOCTYPE html>
<html lang='en'>

<head>
    <meta class="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>log in</title>
    <link rel='stylesheet' href='css/style2.css' />
</head>

<body>
    <!-- navbar -->
    <div class="navbar">
        <nav class="nav__mobile"></nav>
        <div class="container">
            <div class="navbar__inner">
                <a href="#" class="navbar__logo">Logo</a>
                <div class="navbar__menu-mob"><a href="" id='toggle'><svg role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path fill="currentColor" d="M16 132h416c8.837 0 16-7.163 16-16V76c0-8.837-7.163-16-16-16H16C7.163 60 0 67.163 0 76v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16zm0 160h416c8.837 0 16-7.163 16-16v-40c0-8.837-7.163-16-16-16H16c-8.837 0-16 7.163-16 16v40c0 8.837 7.163 16 16 16z" class=""></path>
                        </svg></a></div>
            </div>
        </div>
    </div>
    <!-- Authentication pages -->
    <div class="auth">
        <div class="container">
            <div class="auth__inner">
                <div class="auth__media">
                    <img src="./images/undraw_selfie.svg">
                </div>
                <div class="auth__auth">
                    <p><?php echo @$_SESSION['Message'];@$_SESSION['Message']="";?></p>
                    <h1 class="auth__title">Create your account</h1>
                    <p>Fill in your email and password to proceed</p>
                    <form action="registration_background.php" method="POST" >

                        <input name="Username" class="fakefield">
                        <label>User-Name</label>

                        <input type="text" name="Username" id='email' placeholder="John-Due" required="required">

                        <input name="Email" class="fakefield">
                        <label>Email</label>
                        <input type="text" name="Email" id='email' placeholder="you@example.com" required="required">
                        <label>Password</label>
                        <input type="password" name="Password1" id='password' placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" autocomplete="off" required="required">
                        <label>Reenter-Password</label>
                        <input type="password" name="Password2" id='password' placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" autocomplete="off" required="required">
                        <!-- <a href="#" class="button button__accent">GO</a> -->
                        <input class="button button__accent" type="submit" value="GO"  name="register">
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
<?php 

    // if($_SERVER['REQUEST_METHOD']=='POST')
    //             { 


    //                 $user =$_POST['Username'];
    //                 $email = $_POST["Email"];

    //                 $pass=$_POST['Password1'];
    //                 $agian=$_POST['Password2'];
                    
                   
    //                 $hashpass =sha1($_POST['Password1']);
                    

    //                 $formErrors = array();

    //                     if(strlen($user) < 3)
    //                         { $formErrors[]='Username Can’t Be Less Than<strong> 3 characters</strong>';}

    //                     if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    //                      {  $formErrors[] = "Invalid email format exmaple aaaa@aa.aa";   }

    //                     if( $pass !== $agian ) 
    //                         {  $formErrors[]='Password <strong> Not Identical</strong>'; }

    //                     foreach( $formErrors as $error )
    //                     {
    //                         echo "<div class='container'>" ;
    //                         echo '<div class="alert alert-danger">'. $error .'</div>' ;
                            
    //                         echo "</div>";
    //                     }

    //                     if( empty($formErrors))
    //                     {       
    //                             $statment=$con->prepare("SELECT Email FROM users where Email=? ");
    //                             $statment->execute(array($user));
    //                             $count=$statment->rowCount();
                           

                                
    //                             if($count < 0)
    //                             {
    //                                 echo "<div class='conatiner'>";
    //                                 echo "<div class='alert alert-danger'>Sorry This User Is Existing </div>";
    //                                 echo "</div>";
    //                             }else
    //                             {
    //                                 $stmt = $con->prepare("INSERT INTO
    //                                                      users(Username ,Password , Email) 
    //                                                      VALUE( :zuser, :zhashpass, :zemail)");

    //                                 $stmt->execute( $arrayName = array(
    //                                                                     ':zuser' => $user , 
    //                                                                     ':zhashpass' => $hashpass ,
    //                                                                     ':zemail'=> $email ,
                                                                        
    //                                                                     )); 
    //                                 $_SESSION['user'] = $user ;

    //                                 header("Location:index.php");
    //                                   exit();
    //                                 echo "<div class='container'>" ;
                                    
    //                                  echo "<div class='alert alert-success'>Successful Registration</div>";
                                    

    //                                 echo "</div>" ;
    //                             }

                            
    //                     }
    //                 }


   

?>
<script type="text/javascript">

</script>
</html>
