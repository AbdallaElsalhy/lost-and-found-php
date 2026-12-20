<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>F-Lost</title>
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" type="text/css" href="css/normalize.css" />
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css" />
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link href="https://fonts.googleapis.com/css?family=Karla" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Rubik" rel="stylesheet">
</head>

<body>
    <!-- start navbar--->
    <nav class="navbar navbar-fixed-top ">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#Axit-nav" aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse navbar-left" id="Axit-nav">
                <?php
                    if( isset($_SESSION['user']))
                    {
                        echo "<ul class=\"nav navbar-nav\">";
                        echo "<li><a href=\"#\" class=\"home\">Home </a></li>";
                        echo "<li><a href=\"people.php\" class=\"menu\">People</a></li>";

                        echo "</ul>";
                    }else
                    {
                       echo "<ul class=\"nav navbar-nav\">";
                        echo "<li><a href=\"#\" class=\"home\">Home </a></li>";
                        echo "</ul>"; 
                    }
                ?>
                
            </div>
            <div class="collapse navbar-collapse navbar-right log" id="Axit-nav">
                <ul class="nav navbar-nav">
                    <?php
                        if( isset($_SESSION['user']))
                        {   ?>
                             <li style="margin-top:12px;"><span  class="sign-in"><?php echo @$_SESSION['user']?></span><a href="signup.php" style="display:inline;" class="sign-in"> Logout</a></li>
                 <?php       }else{ ?>

                             <li><a href="login.php" class="sign-in"> Log in</a></li>
                             <li><a href="registration.php" class="sign-up"> Registration</a></li>
           <?php      }

                    ?>
                    
                </ul>
            </div>
        </div>
    </nav>
    <!-- end navbar -->
    <!-- start header -->
    <section id="header">
        <div class="container">
            <img src="images/undraw_fatherhood_7i19.png">
            <h1>This is the first web site in egypt to<br> find what you`re lost</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu</p>
        </div>
    </section>
    <!-- end header -->
    <script src="js/jquery-1.12.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>
