<?php
	session_start();
	include_once("../connection_db.php");
	include_once("../funtions.php");
	/**
	echo $_POST['user_id'];
	echo $_POST['Post_text_value'];
	echo $_FILES['image_view']["name"];
**/
	if(!empty($_POST['user_id'])&&!empty($_POST['Post_text_value']))
	{
		$user_id=mysqli_real_escape_string($connect,$_POST['user_id']);
		$Post_text_value=mysqli_real_escape_string($connect,$_POST['Post_text_value']);
		//image
    	$fileName = $_FILES["image_view"]["name"]; // The file name
		$fileTmpLoc = $_FILES["image_view"]["tmp_name"]; // File in the PHP tmp folder
		$fileType = $_FILES["image_view"]["type"]; // The type of file it is
		$fileSize = $_FILES["image_view"]["size"]; // File size in bytes
		$fileErrorMsg = $_FILES["image_view"]["error"]; // 0 = false | 1 = true
		$temp=explode('.',$_FILES["image_view"]["name"]);
		$ext= end($temp);//get uploaded file extention


		$uploaded_name=date("hisa").''.md5(rand()).'.'.$ext;
		if(!empty($_FILES["image_view"]["name"]))
		{
			$query_post_insert="INSERT INTO `posts`(`u_id`, `caption`, `images`,`type`) VALUES ('{$user_id}','{$Post_text_value}','{$uploaded_name}','people')";
		}else
		{
			$query_post_insert="INSERT INTO `posts`(`u_id`, `caption`, `type`) VALUES ('{$user_id}','{$Post_text_value}','people')";
		}
		
		
		$perform_query_post_insert=mysqli_query($connect,$query_post_insert);
		echo $query_post_insert;
		$post_id=mysqli_insert_id($connect);
		if($perform_query_post_insert)
		{



			//sucess
			/* check if there's an error with image */
			
			if(!empty($_FILES["image_view"]["name"]))
			{
				/********************************************************************************/
				if (!file_exists("../images/posts/$user_id/$post_id")) {
					mkdir("../images/posts/$user_id/$post_id", 0755);
				}

				$kaboom = explode(".", $fileName); // Split file name into an array using the dot
				$fileExt = end($kaboom); // Now target the last array element to get the file extension	

				//image error handling
				if (!$fileTmpLoc) 
				{ 
					
					$_SESSION['Success_people_check']="false";
					$message="أختر صورة من فضلك.";
					$_SESSION['message_shop']=$message;
					header("location: ../people.php");
					
				}
				 else if($fileSize > 5242880) 
				 { 
					// if file size is larger than 5 Megabytes
					// if file not chosen
					$_SESSION['Success_people_check']="false";
					$message="يجب ان لا يزيد حجم الصورة عن 5 ميجا بايت.";
					$_SESSION['message_shop']=$message;
					// header("location: ../people.php");
					
				} 
				else if (!preg_match("/.(jpg|png|jpeg)$/i", $fileName) )
				 {
					
					// This condition is only if you wish to allow uploading of specific file types    
					$_SESSION['Success_people_check']="false";
					$message="يجب ان تكون الصورة بهذه الامتدادات .jpg,jpeg or .png.";
					$_SESSION['message_shop']=$message;
					header("location: ../people.php");
					
				} 
				else if ($fileErrorMsg == 1)
				 { 
					// if file upload error key is equal to 1
				   
					$_SESSION['Success_people_check']="false";
					$message="حدث خطا اثناء معالجة الصورة حاول مرة اخري.";
					$_SESSION['message_shop']=$message;
					header("location: ../people.php");
					
				}

				$moveResult = move_uploaded_file($fileTmpLoc, "../images/posts/$user_id/$post_id/$uploaded_name");
				// Check to make sure the move result is true before continuing
				if ($moveResult != true) {
				
					$_SESSION['Success_people_check']="false";
					$message="حدث خطا اثناء معالجة الصورة حاول مرة اخري.";
					$_SESSION['message_shop']=$message;
					header("location: ../people.php");
					
				}else
				{
					//success message will be redirecte
					$_SESSION['Success_people_check']="false";
					$message="تمت إضافة البوست بنجاح.";
					$_SESSION['message_shop']=$message;
					header("location: ../people.php");
					
				}
				/********************************************************************************/
			}else{
				
				//success message will be redirecte
				$_SESSION['Success_people_check']="false";
				$message="تمت إضافة البوست بنجاح.";
				$_SESSION['message_shop']=$message;
				header("location: ../people.php");
			}


		}else
		{
			
			$_SESSION['Success_people_check']="false";
		    $message="حدث خطا أثناء رفع البوست ..";
			$_SESSION['message_shop']=$message;
			// header("location: ../people.php");
		}

	}

	


?>