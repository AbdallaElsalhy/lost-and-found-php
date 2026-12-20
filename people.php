<?php
	session_start();
	include_once("connection_db.php");
?>
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>People</title>

    <!-- Stylesheets
    ================================================= -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/ionicons.min.css" />
    <link rel="stylesheet" href="css/font-awesome.min.css" />
    <link href="css/emoji.css" rel="stylesheet">
    <style type="text/css">
    	
    	.container1{
		  width: 20px;
		  padding: 0px;
		}
		.container1 li
		{
			position: relative;
			top: -25px;
			z-index: 1;
		}
		.container1 .select-wrapper {
		  background: url(http://s10.postimg.org/4rc0fv8jt/camera.png) no-repeat;
		  background-size: cover;
		  display: block;
		  position: relative;
		  width: 33px;
		  height: 26px;
		  z-index: 22;
		}
		#image_src {
		  width: 26px;
		  height: 26px;
		  margin-right: 100px;
		  opacity: 0;
		  filter: alpha(opacity=0); /* IE 5-7 */
		}
    </style>

    <!--Google Font-->
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,400i,700,700i" rel="stylesheet">

</head>

<body>

	<input type="hidden" id="user_id" value="<?php echo $_SESSION['id'];?>"/>

    <input type="hidden" id="messgae" value="<?php echo $_SESSION['message_shop'];?>"/>
	<!-- Header
    ================================================= -->
    <header id="header">
        <nav class="navbar navbar-default navbar-fixed-top menu">
            <div class="container">

                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="index-register.html"><span class="h-icon">F-lost</span></a>
                </div>

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav navbar-right main-menu">
                        <li><a href="index.php">HOME </a></li>
                     
                        <li><a href="#" class="people">PEOPLE</a></li>
                  
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div><!-- /.container -->
        </nav>
    </header>
    <!--Header End-->

    <div class="container">

        <!-- Timeline
      ================================================= -->
        <div class="timeline">
            <div class="timeline-cover">



                <!--Timeline Menu for Small Screens-->
                <div class="navbar-mobile hidden-lg hidden-md">
                    <div class="profile-info">
                        <img src="images/users/user-1.jpg" alt="" class="img-responsive profile-photo" />
                        <h4>Ali Abdelrahman</h4>
                        <p class="text-muted">Creative Director</p>
                    </div>
                    <div class="mobile-menu">
                        <ul class="list-inline">
                            <li><a href="timline.html" class="active">Timeline</a></li>
                            <li><a href="timeline-about.html">About</a></li>
                            <li><a href="timeline-album.html">Album</a></li>
                            <li><a href="timeline-friends.html">Friends</a></li>
                        </ul>
                        <button class="btn-primary">Add Friend</button>
                    </div>
                </div>
                <!--Timeline Menu for Small Screens End-->

            </div>
            <div id="page-contents">
                <div class="row">
                    <div class="col-md-3"></div>
                    <div class="col-md-7">

                        <!-- Post Create Box
              ================================================= -->
                        <div class="create-post">
                        	<form action="manage_posts/insert_posts.php" method="post" enctype="multipart/form-data">
                        		<div class="row">
	                                <div class="col-md-7 col-sm-7">
	                                    <div class="form-group">
	                                        <img src="images/users/user-1.jpg" alt="" class="profile-photo-md" />
	                                        <textarea name="Post_text_value" id="exampleTextarea" cols="30" rows="1" class="form-control" placeholder="Write what you wish"></textarea>
	                                    </div>
	                                </div>
	                                <div class="col-md-5 col-sm-5">
	                                    <div class="tools">
	                                        <ul class="publishing-tools list-inline">
	                                        	<div class="container1">
												  <span class="select-wrapper">
												    <input type="file" name="image_view" id="image_src" />
												  </span>
												  <li><a href="#"><i class="ion-images"></i></a></li>
												</div>
	                                            
	                                        </ul>
	                                        <input type="hidden" id="user_id" name="user_id" value="<?php echo $_SESSION['id'];?>"/>
	                                        <input type="submit" class="btn btn-primary pull-right" id="publish_btn" value="Publish"/>
	                                    </div>
	                                </div>
	                            </div>
                        	</form>
                            
                        </div><!-- Post Create Box End-->

                        <div id="posts_container">

                        	<?php
                        		$query_posts="SELECT `posts`.`id`, `u_id`,`username`, `caption`, `images`, `date_now`, `type` FROM `posts` INNER JOIN `users` ON `posts`.`u_id`=`users`.`id` WHERE `posts`.`status`='1' ORDER BY `posts`.`id` ASC";
                        		$perform_query_posts=mysqli_query($connect,$query_posts);
                        		while ($row_posts=mysqli_fetch_assoc($perform_query_posts))
                        		{
                        			echo "<div class=\"post-content\">";

			                            // <!--Post Date-->
			                        echo "<div class=\"post-date hidden-xs hidden-sm\">";
			                        echo "<h5>".$row_posts['username']."</h5>";
			                        echo "<p class=\"text-grey\">".$row_posts['date_now']."</p>";
			                        echo "</div>";
			                        //    <!--Post Date End-->

			                        echo "<img src=\"images/posts/".$row_posts['u_id']."/".$row_posts['id']."/".$row_posts['images']."\" alt=\"post-image\" class=\"img-responsive post-image\" />";
			                        echo "<div class=\"post-container\">";
			                        echo "<img src=\"images/users/default-person.jpg\" alt=\"user\" class=\"profile-photo-md pull-left\" />";
			                        echo "<div class=\"post-detail\">";
			                        echo "<div class=\"user-info\">";
			                        echo "<h5><a href=\"timeline.html\" class=\"profile-link\">".$row_posts['username']."</a></h5>";
			                        echo "<p class=\"text-muted\">Published a photo about ".$row_posts['date_now']."</p>";
			                        echo "</div>";
			                        echo "<div class=\"reaction\">";
			                        echo "<a class=\"btn text-green\"><i class=\"icon ion-thumbsup\"></i> 13</a>";
			                        echo "<a class=\"btn text-red\"><i class=\"fa fa-thumbs-down\"></i> 0</a>";
			                        echo "</div>";
			                        echo "<div class=\"line-divider\"></div>";
			                        echo "<div class=\"post-text\">";
			                        echo "<p>".$row_posts['caption']."</p>";
			                        echo "</div>";
			                        echo "<div class=\"line-divider\"></div>";
			                        
			                        
			                        $query_get_comment="SELECT  `comments`.`id`,`username`, `comment_txt` FROM `comments` INNER JOIN `users` ON `users`.`id`= `comments`.`user_id` WHERE `post_id`='{$row_posts['id']}' ";
			                        $perform_query_get_comment=mysqli_query($connect,$query_get_comment);
			                        echo "<div class=\"Comment_container".$row_posts['id']."\">";
			                        while($row_comment=mysqli_fetch_assoc($perform_query_get_comment))
			                        {
			                        	echo "<div class=\"post-comment\">";
				                        echo "<img src=\"images/users/default-person.jpg\" alt=\"\" class=\"profile-photo-sm\" />";
				                        echo "<p><a href=\"timeline.html\" class=\"profile-link\">".$row_comment['username']."</a> ".$row_comment['comment_txt']." </p>";
				                        echo "</div>";
			                        }
			                        echo "</div>";

			                        echo "<a class=\"see_more\" style=\"cursor:pointer\">See More Comments</a>";
			                        echo "<input type=\"hidden\" class=\"post_id\" value=\"{$row_posts['id']}\"/>";
			                        echo "<div class=\"post-comment\">";
			                        echo "<img src=\"images/users/user-1.jpg\" alt=\"\" class=\"profile-photo-sm\" />";
			                        echo "<input type=\"text\" class=\"form-control commnet_body\" placeholder=\"Post a comment\"/>&nbsp;&nbsp;";
			                        echo "<button class=\"comment\" style=\"height:30px;margin-top:6px;border-radius:3px;border:1px solid #ccc;\">Comment</button>";
			                        echo "<input type=\"hidden\" class=\"post_id\" value=\"{$row_posts['id']}\"/>";
			                        echo "<input type=\"hidden\" class=\"u_id\" value=\"{$row_posts['u_id']}\"/>";
			                        echo "</div>";
			                        echo "</div>";
			                        echo "</div>";
			                        echo "</div>";
	
                        		}
                        	?>
                        	
    	                        <!-- Post Content  -->

		                        
		                  <!-------------------------End post Content------------------------------------------->

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer
    ================================================= -->
    <footer id="footer">
        <div class="container">
            <div class="row">
                <div class="footer-wrapper">
                    <div class="col-md-3 col-sm-3">
                        <a href="#"><span class="f-icon">F-lost</span></a>
                        <ul class="list-inline social-icons">
                            <li><a href="#"><i class="icon ion-social-facebook"></i></a></li>
                            <li><a href="#"><i class="icon ion-social-twitter"></i></a></li>
                            <li><a href="#"><i class="icon ion-social-googleplus"></i></a></li>
                            <li><a href="#"><i class="icon ion-social-pinterest"></i></a></li>
                            <li><a href="#"><i class="icon ion-social-linkedin"></i></a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-sm-2">
                        <h5>For members</h5>
                        <ul class="footer-links">
                            <li><a href="#">Signup</a></li>
                            <li><a href="#">login</a></li>
                            <li><a href="#">Explore</a></li>

                        </ul>
                    </div>

                    <div class="col-md-3 col-sm-2">
                        <h5>About</h5>
                        <ul class="footer-links">
                            <li><a href="#">About us</a></li>
                            <li><a href="#">Contact us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms</a></li>
                            <li><a href="#">Help</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-sm-3">
                        <h5>Contact Us</h5>
                        <ul class="contact">
                            <li><i class="icon ion-ios-telephone-outline"></i>+02 (123) 45607</li>
                            <li><i class="icon ion-ios-email-outline"></i>info@example.com</li>
                            <li><i class="icon ion-ios-location-outline"></i>El-Arich City</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <p>SU project © 2018. All rights reserved</p>
        </div>
    </footer>



    <!-- Scripts
    ================================================= -->
    <script src="js/jquery-3.1.1.min.js"></script>
    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.sticky-kit.min.js"></script>
    <script src="js/jquery.scrollbar.min.js"></script>
    <script src="js/script.js"></script>

    <!-- custom jequry -->
    <script>


    	
    	$(".see_more").click(function(){
    		$(".Comment_container").html( "" );
    		var post_id=$( this).siblings( ".post_id" ).val();
    		var stringHtml="";
    		show_commnets(post_id)
    		// $( this).siblings(".Comment_container").html( "45"+show_commnets(post_id));
    	});
    	
    	//ajax_funtion to insert data to database
    	function show_commnets(post_id)
    	{
    		// Create our XMLHttpRequest object
                var hr = new XMLHttpRequest();
                // Create some variables we need to send to our PHP file    
            
                var url = "manage_posts/show_comments.php";
                var vars = "post_id="+post_id;
                // alert(vars);
                hr.open("POST", url, true);

                // Set content type header information for sending url encoded variables in the request
                hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                
                // Access the onreadystatechange event for the XMLHttpRequest object
                hr.onreadystatechange = function() {
                
                if(hr.readyState == 4 && hr.status == 200) {
                    var return_data = hr.responseText;
                    
                    var jArraygetpersondetails_search=return_data;

                    // console.log(jArraygetpersondetails_search);
                    if(jArraygetpersondetails_search!=null)
                    {
                        jArraygetpersondetails_search=JSON.parse(jArraygetpersondetails_search);    
                        
                      
                        var stringHtml="";
                        $.each( jArraygetpersondetails_search, function( key, value ){

                            stringHtml+="<div class=\"post-comment\">";
				            stringHtml+="<img src=\"images/users/default-person.jpg\" alt=\"\" class=\"profile-photo-sm\" />";
				            stringHtml+="<p><a href=\"timeline.html\" class=\"profile-link\">"+value.username+"</a> "+value.comment_txt+" </p>";
				            stringHtml+="</div>";
                        
                        });

                         $(".Comment_container"+post_id).html( ""+stringHtml ); 
                         console.log(stringHtml);
                          
                    }else{
                    		//error
                            stringHtml="some thing went wrong ";
                    		 $(".Comment_container"+post_id).html( ""+stringHtml ); 
                    
                    }



                }else{
                   	//no commnets
                   	stringHtml="there's no comments to show...";
                    $(".Comment_container"+post_id).html( ""+stringHtml ); 
                      // alert("5555")
              
                }

                }
                // Send the data to PHP now... and wait for response to update the status div
                hr.send(vars); // Actually execute the request

    	}



    	$(".comment").click(function(){

    		//ValidateFileUpload_update();
    	
    		var post_id=$( this).siblings( ".post_id" ).val();
    		var user_id=$( this ).siblings( ".u_id" ).val();
    		var Post_text_value=$( this ).siblings(".commnet_body").val();
    		// alert(Post_text_value);
    		insert_comment(Post_text_value,user_id,post_id);
    	});
    	
    	

    	//ajax_funtion to insert data to database
    	function insert_comment(Post_text_value,user_id,post_id)
    	{
    		// Create our XMLHttpRequest object
                var hr = new XMLHttpRequest();
                // Create some variables we need to send to our PHP file    
            
                var url = "manage_posts/insert_comments.php";
                var vars = "user_id="+user_id+"&post_id="+post_id+"&Post_text_value="+Post_text_value;
                // alert(vars);
                hr.open("POST", url, true);

                // Set content type header information for sending url encoded variables in the request
                hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                // Access the onreadystatechange event for the XMLHttpRequest object
                hr.onreadystatechange = function() {

                if(hr.readyState == 4 && hr.status == 200) {
                    var return_data = hr.responseText;

                  alert(return_data);
                  // console.log(return_data)



                }else{
                    //alert("i'm working");
                }
                };
                // Send the data to PHP now... and wait for response to update the status div
                hr.send(vars); // Actually execute the request
    	}


    	if($("#messgae").val().length!=0)
    	{
    		alert($("#messgae").val());

    	}

    </script>

</body>

</html>
