<?php
 session_start();

 include "connect.php" ;



?>

<html>

<head>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <link href="css/login.css" rel="stylesheet" />
    <script src="js/jquery-1.12.1.min.js"></script>
    <script src="js/form.js"></script>
    <meta class="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>log in</title>
    <link rel='stylesheet' href='css/style2.css' />
</head>

<body>
<?php

  

   ?>
   <form class="login" action="login_background.php" method="POST">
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
                    <h1 class="auth__title">Access your account</h1>
                    <p><?php echo @$_SESSION['message'];?></p>
					<!--<p>Fill in your Username and password to proceed</p> -->
                    <form method='post' action="login_background.php" autocompelete="new-password" role="presentation" class="form">
                        <input name="username" class="fakefield">
                        <label>Username</label>
                        <input type="text" name="username" id='username' placeholder="Username">
                        <label>Password</label>
                        <input type="password" name="password" id='password' placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" autocomplete="off">
                        <!-- <a href="#" class="button button__accent">Log in</a> -->
                        <input class="button button__accent" type="submit" value="Login" name="login" >
                        <!-- <a href="">
                            <h6 class="left-align">Forgot your password?</h6>
                        </a> -->
                    </form>
                </div>
            </div>
        </div>
    </div>   
    </form>   
 <?php   
/*
   if( $_SERVER['REQUEST_METHOD'] == 'POST')
   {
      $username = $_POST['username'];
      $password = $_POST['password'];
      $hashpass = sha1($password) ;


      $stmt = $con->prepare("SELECT id ,username ,password FROM users where username =? AND password =? LIMIT 1");

      $stmt->execute(array($username , $hashpass));
      $row   = $stmt->fetch();
      $count = $stmt->rowCount();

      if( $count > 0)
      {
        $_SESSION['user'] = $username ;
        
         header("Location:index.php");
         exit();
        echo "<div class='container'>";
              echo "<div class='alert alert-success search'> Success Login </div>"; 
            echo "</div>";
      }else
      {
            echo "<div class='container'>";
              echo "<div class='alert alert-success search'> Sorry Username Or Password Is NotCorrect </div>"; 
            echo "</div>";
      }




    
   }

   

  */

  ?>




</body>

</html>