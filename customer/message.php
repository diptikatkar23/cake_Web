<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <script>
            function confirmDelete(orderid)
            {
                res=confirm("Are you sure want to cancel the product?");
                if(res)
                {
                    window.location=`deleteorder.php?orderid=${orderid}`;
                }
            }
        </script>
          <style>
            .view{
                margin-top: 50px;
            }
            table,th,td{
                border: 2px solid black;
                border-spacing: 2px 2px;
            }
            @media (min-width: 0px) and (max-width: 568px) {
    .container{
        width: 82%;
        margin: 0;
    }
    .product{
        display: none;
    }
    .col-lg-12{
      font-size: 10px;
    }
    .remove{
        width: 30px;
        font-size: 7px;
        padding: 2px;
    }
    .quantity{
        width: 10px;
    }
    td{
        padding: 0.2rem;
    }
    .sno{
        width: 6px;
    }
  }
  .card{
    display: flex;
    
    justify-content: center;
    align-items: center;
  }
  .vieworder1 {
    border: 2px solid white;
  }
        </style>
    </head>
</head>
<body>
    <?php
    include_once "../shared/connection.php";
    include_once "../shared/authgaurd.php";
    include "menu.html";
    ?>
<div class='view'>
<h2>Your Messages</h2>



<table class='table'>
    <thead class='text-center'>
        <tr>
           
           
            <th scope='col'>email</th>
            <th scope='col'>message</th>
            
        </tr>
    </thead>

<tbody class='text-center'>

<?php     
 include_once "../shared/connection.php";
 include_once "../shared/authgaurd.php";


$result=mysqli_query($conn,"select * from customer_support");
while($row=mysqli_fetch_assoc($result)){
$mesgid=$row['mesgid'];
$email=$row['email'];

$message=$row['message'];


echo  "

<tr>

<td>$email</td>

<td>$message</td>

<td> <button  class='btn btn-danger'><a href='deletemesg.php? mesgid=$mesgid'>Delete</a></button></td>


";
  
//   mysqli_query($conn,"insert into cart(quantity) value() ")
}


?>
</tbody>
</table>
</div>


</div>
</div>
</form>
</div>


</body>
</html>