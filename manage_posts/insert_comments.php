<?php
	include_once("../connection_db.php");

	if(!empty($_POST['user_id'])&&!empty($_POST['post_id'])&&!empty($_POST['Post_text_value']))
	{
		$user_id=mysqli_real_escape_string($connect,$_POST['user_id']);
		$post_id=mysqli_real_escape_string($connect,$_POST['post_id']);
		$Post_text_value=mysqli_real_escape_string($connect,$_POST['Post_text_value']);
		$query_comment="INSERT INTO `comments`(`user_id`, `post_id`, `comment_txt`) VALUES ('{$user_id}','{$post_id}','{$Post_text_value}')";
		$perform_query_comment=mysqli_query($connect,$query_comment);
		if($perform_query_comment)
		{
			echo "تم إرسال التعليق بنجاح";
		}else
		{
			echo "حدث خطا أثناء إرسال الكومنت ";
		}
	}

?>