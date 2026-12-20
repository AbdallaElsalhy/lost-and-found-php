<?php
	session_start();
  	include "connection_db.php";

  	if(isset($_POST['post_nor']))
  	{
      // echo "oki";
  		$caprion=mysqli_real_escape_string($connect, $_POST['caption_post']);
  		    	//image
    	$fileName = $_FILES["image_1"]["name"]; // The file name
  		$fileTmpLoc = $_FILES["image_1"]["tmp_name"]; // File in the PHP tmp folder
  		$fileType = $_FILES["image_1"]["type"]; // The type of file it is
  		$fileSize = $_FILES["image_1"]["size"]; // File size in bytes
  		$fileErrorMsg = $_FILES["image_1"]["error"]; // 0 = false | 1 = true
  		$value=explode('.',$_FILES["image_1"]["name"]);
  		$ext= end($value);//get uploaded file extention
  		$user_id=$_SESSION['id'];
      
        if(!empty($caprion)&&!empty($fileName)&&!empty($user_id))
        {
            // echo $user_id;
            $uploaded_name=date("hisa").''.md5(rand()).'.'.$ext;

            
            $query_add_user="INSERT INTO `posts`(`u_id`, `caption`, `images`) VALUES ('{$user_id}','{$caprion}','{$uploaded_name}')";
            // echo $query_add_user;
            $perform_query_add_user=mysqli_query($connect,$query_add_user);
            $post_id=mysqli_insert_id($connect);
            if($perform_query_add_user)
            {
              // echo "a7a";

              if (!file_exists("images/posts/$user_id/$post_id")) {
                mkdir("images/posts/$user_id/$post_id", 0777,true);
              }

              $kaboom = explode(".", $fileName); // Split file name into an array using the dot
              $fileExt = end($kaboom); // Now target the last array element to get the file extension 

              //image error handling
              if (!$fileTmpLoc) 
              { 
                // if file not chosen
                // header("location: cars.php");
              }
               else if($fileSize > 5242880) 
               { 
                // if file size is larger than 5 Megabytes
                unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
                // header("location: cars.php");

              } 
              else if (!preg_match("/.(jpg|png|jpeg)$/i", $fileName) )
               {
                  
                  // This condition is only if you wish to allow uploading of specific file types    
                  
                unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
                // header("location: cars.php");
              } 
              else if ($fileErrorMsg == 1)
               { 
                // if file upload error key is equal to 1
                  // header("location: cars.php");
              }

              $moveResult = move_uploaded_file($fileTmpLoc, "images/posts/$user_id/$post_id/$uploaded_name");

              if ($moveResult != true) {
                  unlink($fileTmpLoc); // Remove the uploaded file from the PHP temp folder
                  // header("location: cars.php");
              }else
              {
                //success message will be redirected
                unlink($fileTmpLoc); 
                header("location: cars.php");
        
              }

            	// header("Location: cars.php");
            }else
            {
         		header("Location: cars.php");  	
            }
        }
    	
  	}
?>