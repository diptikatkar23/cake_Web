<?php
 include_once "../shared/connection.php";
 
 if(isset($_GET['deleteid'])){
    $orderid=$_GET['deleteid'];


    
    $result=mysqli_query($conn,"delete from orderdetail where orderid=$orderid");
    if($result){
       
        header('location:vieworder.php');
        echo"<script>alert('Order deleted successfully!')</script>";
    }else{
       die(mysqli_error($conn));
    }
 }


?>
