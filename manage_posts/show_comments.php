<?php

	include_once("../connection_db.php");
	

	if(!empty($_POST['post_id']))
	{
		$post_id=mysqli_real_escape_string($connect,$_POST['post_id']);
		$query_commnets="SELECT  `comments`.`id`,`user_id`, `username`, `comment_txt` FROM `comments` INNER JOIN `users` ON  `comments`.`user_id`=`users`.`id` WHERE  `comments`.`post_id`='{$post_id}'";
		// echo $query_commnets;
		$perform_query_commnets=mysqli_query($connect,$query_commnets);
		while($result_comments=mysqli_fetch_assoc($perform_query_commnets))
		{
			$comment_id=$result_comments['id'];
			$user_id=$result_comments['user_id'];
			$username=$result_comments['username'];
			$comment_txt=$result_comments['comment_txt'];
			


			$commnets[]=array(
								"comment_id"=>$comment_id,
								"user_id"=>$user_id,
								"username"=>$username,
								"comment_txt"=>$comment_txt							
								);	

		}
		


		echo json_encode($commnets, JSON_FORCE_OBJECT);
	}

	


?>