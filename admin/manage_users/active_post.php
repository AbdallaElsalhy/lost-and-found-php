<?php
	session_start();
	include_once("../php_includes/connection_db.php");
	
	if(isset($_POST['ad_id']))
	{

		
		$post_id=mysqli_real_escape_string($connect,$_POST['ad_id']);
		$query_active_post="UPDATE `posts` SET `status`='1' WHERE `id`='{$post_id}' LIMIT 1";
		$perform_query_active_post=mysqli_query($connect,$query_active_post);
		if($perform_query_active_post)
		{
			//true
			echo "تم  تفعيل البوست بنجاح";
		}else
		{
			//false
			echo "حدث مشكلة اثناء إلغاء تفعيل البوست.";

		}

		
	}
?>