<?php
    session_start();
    include_once("php_includes/connection_db.php");
    include_once("php_includes/funtions.php");
    check_login("login/login.php","يجب أن تسجل الدخول أولا");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- for arabic language -->
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <!--IE compatibility Meta -->
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- first mobile meta --> 
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
        <title>f_lost</title>

        <!-- Bootstrap -->
        <link href="css/bootstrap.css" rel="stylesheet"/>
        <!-- fontawsome  -->
        <link rel="stylesheet" href="css/font-awesome.min.css" />
        <!-- My Css style -->
        <link rel="stylesheet" href="css/style.css" />
        <link rel="stylesheet" href="css/pop_up.css" />
        <!-- My Media style -->
        <link  rel="stylesheet" href="css/media.css" />
        
        <!-- [if it ie 9] -->
            <script src="javascript/html5shiv.min.js"></script>
            <script src="javascript/respond.min.js"></script>
        <!-- [end if] -->
        
    </head>
    <body>
        <!-- start section header -->
        <div class="header">
            <div class="container">
                <div class="logo">
                    <i class="fa fa-shopping-basket fa-x3"></i>
                    <span>المفقودين</span>
                </div>
                <div class="settings">
                   
                    <a href="#" id="logout">...</a>
                </div>
            </div>
        </div>
        <!-- end section header -->
        <!-- start section body -->
        <div class="clear"></div>
        <div class="body_content">
                <div class="right_list">
                    <div class="person_information">
                        
                        
                            
                            <h4 class="text-center">المفقودين</h4>";
                       
                    </div>
                    <hr/>
                    <div class="panel_links">
                        <ul class="list-unstyled ">
                            <li><a href="index.php"><i class="fa fa-bell "></i> <span>لوحة تحكم المفقودين</span></a></li>
                            <li class="active"><a href="manage_users.php"><i class="fa fa-bell "></i> <span>إدارة المستخدمين</span></a></li>
                            <li><a href="manage_posts.php"><i class="fa fa-bell "></i> <span>إدارة البوستات</span></a></li>
                            
                        </ul>
                    </div>
                    <hr/>
                </div>
                 
                <div class="left_content">
                    
                    <h4>لوحة تحكم المفقودين<span>/&nbsp;&nbsp;إدارة المستخدمين</span> </h4>
                    
                   

                     <!-- Table -->
                      <table class="table table-bordered statistic_tbl" id="statistic_tbl_user">
                          <tbody>
                              <tr class="active">
                                <td>رقم المسلسل</td>
                                <td>إسم المستخدم</td>
                                <td>البريد الألكتروني</td>
                                <td>كلمة المرور</td>
                                <td>الصلاحيات</td>
                              </tr>
                              <?php 
                                $query_users="SELECT `id`, `username`, `password`, `Email` FROM `users`";
                                $perform_query_users=mysqli_query($connect,$query_users);
                                while($user_row=mysqli_fetch_assoc($perform_query_users))
                                {
                                    
                                    echo "<tr>";
                                    
                                    echo "<td>".$user_row['id']."</td>";
                                    
                                    echo "<td>".$user_row['username']."</td>";
                                    
                                    echo "<td>".$user_row['Email']."</td>";
                                    
                                    echo "<td>".$user_row['password']."</td>";
                                    
                                   echo "<input type='hidden' class='user_id' value='".$user_row['id']."'/>";
                                    echo "<td>
                                    
                                    <a  class=\"delete_user ancor\">
                                    <i class=\"fa fa-trash-o\"></i>
                                    </a>
                                    
                                    </td>";

                                    
                                    echo "</tr>";
                                }
                              ?>        
                             
                              
                          </tbody>
                          
                      </table>
                   
                      <!-- end table -->

                </div>
            
        </div>
        <!-- end section body -->
        <div class="clear"></div>
        <!-- start section footer -->
        <div class="footer">
            <h4 class="text-center">جميع الحقوق محفوظة 2017 &copy;</h4>
        </div>
        <!-- end section footer -->

        
        <!-- pop up of logout model -->
        <!-- Modal -->
        <div class="modal fade fading_opacity" id="Message" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <button type="button"  class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <div class="modal-dialog mod_dio" role="document">

            <div class="modal-content mod_con">

              <div class="modal-body mod_body">
                <h4 class="text-center">
                    <a href="logout_admin/logout.php">تسجيل الخروج</a>
                    <i class="fa fa-exit"></i>
                </h4> 

              </div>

              <div class="modal-body mod_body cansel">
                <h4 class="text-center h5" data-dismiss="modal"><i class="fa fa-close"></i>&nbsp;&nbsp;إلغاء</h4>

              </div>

            </div>
          </div>
        </div>

        <!-- the end of pop up of logout model -->

        
        
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="javascript/jquery-2.1.1.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="javascript/bootstrap.min.js"></script>
        <!-- My plugin js       -->
        <script src="javascript/jquery.nicescroll.min.js"></script>
        <script src="javascript/index.js"></script>
        <!-- start logout script-->
        <script type="text/javascript">
		$(document).ready(function(){
            $("#logout").click(function(){
                $('#Message').modal('show');   
            });
        	 
		});
	   </script>
        <!-- end logout script-->
        <!-- script delete user-->



        <!-- start search handling -->
        <script type="text/javascript">
            

            $('.delete_user').click(function(){
                
               
                var account_id = $(this).parent().siblings('.user_id').val();
                // alert(account_id);
                if(confirm("هل أنت متاكد ؟")==true)
                {
                    // alert("oki");
                    $(this).parent().parent().hide();
                    delete_person_normal_post(account_id);
                }else
                {
                    alert("لم يتم حذف المستخدم.");
                }
                
            });



            //delete user function
            function delete_person_normal_post(account_id)
            {

                // Create our XMLHttpRequest object
                var hr = new XMLHttpRequest();
                // Create some variables we need to send to our PHP file
                var account_id=account_id;
                var url = "manage_users/delete_user.php";
                var vars = "account_id="+account_id;

                hr.open("POST", url, true);
                
                // Set content type header information for sending url encoded variables in the request
                hr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                
                // Access the onreadystatechange event for the XMLHttpRequest object
                hr.onreadystatechange = function() {
                
                if(hr.readyState == 4 && hr.status == 200) {
                    var return_data = hr.responseText;
                    alert(return_data);  
                    
                }else
                {
                    // alert("i'm not work");
                }
                 };
                // Send the data to PHP now... and wait for response to update the status div
                hr.send(vars); // Actually execute the request

            
            }
        </script>    
        <!-- start search handling -->
        <script>
            

            //search function
            function get_person_search(search)
            {
                
                // Create our XMLHttpRequest object
                var hr = new XMLHttpRequest();
                // Create some variables we need to send to our PHP file    
                var search=search;
                var url = "get_information/get_user_more_details_search.php";
                var vars = "search="+search;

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
                        
                        $("#statistic_tbl_user").html('');
                        $("#statistic_tbl_user").html("<table class=\"table table-bordered statistic_tbl\" id=\"statistic_tbl_user\"><tbody><tr class=\"active\"><td>رقم المسلسل</td><td>إسم المستخدم</td><td>كلمة المرور</td><td>رقم المحمول</td><td>الرتبة</td><td>الصلاحيات</td></tr>");

                        var stringHtml="";
                        $.each( jArraygetpersondetails_search, function( key, value ){

                            
                            stringHtml+="<tr><td>"+value.id+"</td><td>"+value.name+"</td><td>"+value.password+"</td><td>"+value.phone+"</td><td>"+value.rank+"</td>";
                                
                            stringHtml+="<input type='hidden' class='user_id' value='"+value.id+"'/><td><a href=\"manage_users\\edit_user.php?u_id="+value.id+"\" class=\"ancor\"><i class=\"fa fa-edit\"></i></a>&nbsp;&nbsp;<a  class=\"delete_user ancor\"><i class=\"fa fa-trash-o\"></i></a></td></tr>";

                        });

                        $("#statistic_tbl_user").append(stringHtml+"</tbody>");

                        //for more details
                        $(".edit_users").click(function(){
                            var user_id=$(this).siblings(".user_id").val(); 
                            get_person_details(user_id);
                            $('#Message_user').modal('show');   
                        });

                        //for delete users
                        $('.delete_user').click(function(){
                
               
                            var account_id = $(this).parent().siblings('.user_id').val();
                            // alert(account_id);
                            if(confirm("هل أنت متاكد ؟")==true)
                            {
                                // alert("oki");
                                $(this).parent().parent().hide();
                                delete_person_normal_post(account_id);
                            }else
                            {
                                alert("لم يتم حذف المستخدم.");
                            }
                            
                        });            
                    }else{
                            $("#statistic_tbl_user").html("<td colspan='5'><h4 class='text-center' style='color:#ff0000'>There's No Result for Your Query...</h4></td>");
                    }



                }else{
                    $("#statistic_tbl_user").html("<tbody><tr class=\"active\"><td>رقم المسلسل</td><td>الأيميل</td><td>الصورة</td><td>الوظيفة</td><td>التفاصيل</td><td>الصلاحيات</td></tr>");
                    $("#statistic_tbl_user").append("<tr><td colspan='7'><h4 class='text-center'>There's No Result for Your Query...</h4></td></tr></tbody>");
                }

                }
                // Send the data to PHP now... and wait for response to update the status div
                hr.send(vars); // Actually execute the request

            }       





            $("#search_user").on("keyup",function(){
                var search=$(this).val();
                // alert(search);
                get_person_search(search);
            });
        </script>
    </body>
</html>