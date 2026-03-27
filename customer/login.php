<?php   
include_once "../shared/connection.php";
session_start();
$_SESSION['login_status']=false;
$uname=$_POST['username'];
$upass=$_POST['pass1'];
$login_cipher_text=md5($upass);



$query="select * from user_login where userName='$uname'and password='$login_cipher_text'";

     $result=mysqli_query($conn,$query);
    $row_count= mysqli_num_rows($result);
    if( $row_count==0){
        echo"Invalid";
    }
    else{
       
        $row=mysqli_fetch_assoc($result);
        print_r($row);

        $_SESSION['login_status']=true;
    

        $_SESSION['userid']=$row['userid'];
        $_SESSION['userName']=$row['userName'];
        $_SESSION['userType']=$row['userType'];
        if($row['userType']=="vendor"){
            header("location:vhome.php");
        }
        
        else if($row['userType']=="customer") {
           
            header("location:index2.php");
        }

    
    }


?>