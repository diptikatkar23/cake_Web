<?php
session_start();

if(!isset($_SESSION['login_status'])){
     echo"<a href='register.html'><div id='login-btn' class='fas fa-user'></div></a>";
}


?>