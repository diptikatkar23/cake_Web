<?php

$uname=$_POST['username'];
$upass=$_POST['pass1'];
$utype=$_POST['userType'];


$cipher_text=md5($upass);

include_once "../shared/connection.php";

 $status= mysqli_query($conn,"insert into user_login(userName,password,userType)values('$uname','$cipher_text','$utype')");
   if($status){
    echo"registration succesfulll...";
    
   }
   else{
    echo"registration failed..<br>";
    echo mysqli_error($conn);
   }

?>