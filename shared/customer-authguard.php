
<?php
session_start();
if(!isset($_SESSION['login_status']))
{
    echo"Please Login First";
    die;
}
if($_SESSION['login_status']==false){
      echo"login failed";
      die;
}
if($_SESSION['userType']!='customer'){
    echo"unauthorized user type";
    die;
}
?>