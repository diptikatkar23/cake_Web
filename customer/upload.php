<?php

include "../shared/authgaurd.php";
$userType=$_SESSION['userType'];


echo "FIle receive data = ";
print_r($_FILES);

echo "<br>POST receive data = ";
print_r($_POST);

$file_name=$_FILES['pdtimg']['name'];
$file_path="../shared/images/".$file_name;

move_uploaded_file($_FILES['pdtimg']['tmp_name'],$file_path);


$name=$_POST['name'];
$price=$_POST['price'];
$price1kg=$_POST['price1kg'];
$detail=$_POST['details'];

include_once "../shared/connection.php";

$status=mysqli_query($conn,"insert into product(name,price,price1kg,detail,imgpath,uplodedBy) values('$name',$price,$price1kg,'$detail','$file_path','$userType')");
if($status)
{
    echo "product uploaded successfully";
    header("location:view.php");
}
else{

    echo "failed to upload product!<br>";
    echo mysqli_error($conn);
}

?>
