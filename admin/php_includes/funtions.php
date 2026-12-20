<?php
    function cryptPass($input,$round=9)
    {
        $salt="";
        $saltChars=array_merge(range('A','Z'),range('a','z'),range(0,9));

        for($i=0;$i<22;$i++)
        {
            $salt .=$saltChars[array_rand($saltChars)];	
        }

        return crypt($input,sprintf('$2y$%02d$',$round).$salt);
    }

    function force_logout($path,$message)
    {
        $_SESSION['user_id']=null;
        $_SESSION['user_name']=null;
        $_SESSION['password']==null;
        $_SESSION['Message_login']=$message;            
        header("location: {$path}");
    }

    function check_login($path,$message)
    {
        

        $admin_id=$_SESSION['user_id'];
        $unique_name=$_SESSION['user_name'];
        $password=$_SESSION['password'];

        if(empty($admin_id)||empty($unique_name)||empty($password))
        {
            $_SESSION['id']=null;
            $_SESSION['user_name']=null;
            $_SESSION['password']==null;
            $_SESSION['Message_login']=$message;            
            header("location: {$path}");
            // echo $admin_id;
            // echo $unique_name;
            // echo $password;

        }


    }


    
function generateRandomString() 
{
    $length = 14;
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

?>