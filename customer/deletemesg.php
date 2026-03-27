<?php
 include_once "../shared/connection.php";
 
 if(isset($_GET['mesgid'])){
    $mesgid=$_GET['mesgid'];


    
    $result=mysqli_query($conn,"delete from customer_support where mesgid=$mesgid");
    if($result){
       
        header('location:message.php');
        echo"<script>alert('Order deleted successfully!')</script>";
    }else{
       die(mysqli_error($conn));
    }
 }


?>
