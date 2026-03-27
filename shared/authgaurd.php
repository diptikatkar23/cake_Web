
<?php
session_start();
if(!isset($_SESSION['login_status']))
{
    echo"illigal attempt";
    die;
}
if($_SESSION['login_status']==false){
      echo"login failed";
      die;
}
if($_SESSION['userType']!='vendor'){
    echo"unauthorized user type";
    die;
}
?>