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
                border: 1px solid black;
                border-spacing: 6px 6px;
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
<h2>Your Orders</h2>



<table class='table'>
    <thead class='text-center'>
        <tr>
           
           
            <th scope='col'>Name</th>
            <th scope='col'>Order ID</th>
            
            <th scope='col'>Customer Name</th>
            <th scope='col'>Quantity</th>
            
            <th scope='col'>Email</th>
            <th scope='col'>Address</th>
            <th scope='col'>Message</th>
            
            <th scope='col'></th>
        </tr>
    </thead>

<tbody class='text-center'>

<?php     
 include_once "../shared/connection.php";
 include_once "../shared/authgaurd.php";

$total =0;
$serialno=0;
$result=mysqli_query($conn,"select * from orderdetail");
while($row=mysqli_fetch_assoc($result)){
$name=$row['name'];
$orderid=$row['orderid'];

$cname=$row['cname'];
$quantity=$row['quantity'];

$email=$row['email'];
$address=$row['address'];
$Message=$row['Message'];

//$quantity=$row['quantity'];
//$order_status=$row['status'];

//$serialno=$serialno+1;

echo"

<tr>
<td>'$name'</td>
<td>'$orderid'</td>

<td>'$cname'</td>
<td>'$quantity'</td>

<td>'$email'</td>
<td>'$address'</td>
<td>'$Message'</td>
<td> <button  class='btn btn-danger'><a href='delete.php? deleteid=$orderid  '>Delete</a></button></td>


  ";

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