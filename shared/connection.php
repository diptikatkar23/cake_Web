<?php
$conn=new mysqli("localhost","root","","cakeweb");
if($conn->connect_error){
    echo"connection failed,aborting execution";
    die;
}

?>