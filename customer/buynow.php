<?php

include_once "../shared/connection.php";
$_SESSION['login_status']=false;
if(isset($_POST['submit3'])){

  $email=$_POST['email'];
  $message=$_POST['Message'];

  $query=mysqli_query($conn,"insert into customer_support(email,message) values('$email','$message')");
  if($query){
    echo"<script> alert('Messsage recorded successfully')</script>";
  }else{
    echo"<script>alert('There is an error')</script>";
  }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!--font awoeme cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!--custom css file link-->
    <link rel="stylesheet" href="style.css?v=59098">
    <style>

    </style>

</head>
<body>
     <!--header sectione start page -->
     <header class="header">
        <a href="#" class="logo"><i class="fa-solid fa-cake-candles"></i>Samidha's cakes</a>
        <nav class="navbar">
            <a href="index2.php">home</a>
        
            <a href="#footer">contact</a>
            
        </nav>

        <div class ="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            
            <a href="viewcart.php"><div id="cart-btn" class="fas fa-shopping-cart"></div></a>
            <a href="register.html"><div id="login-btn" class="fas fa-user"></div></a>
        </div>
     </header>

     <?php

     
include_once "../shared/connection.php";
include_once "../shared/customer-authguard.php";
if(isset($_POST['submit1'])){
 
  $name=$_POST['name'];
 
  $cname=$_POST['cname'];
  $Message=$_POST['Message'];
  $email=$_POST['email'];
  $address=$_POST['address'];
  $quantity=$_POST['quantity'];
 
 

  $query= mysqli_query($conn,"insert into orderdetail (name,cname,email,address,Message,quantity)values('$name',  '$cname','$email','$address','$Message','$quantity')");
  if($query){
    echo"<script>alert('data saved successfully!!!') </script>";
  }
  else{
    echo"<script>alert('There is an error')</script>";
  }
}




$pid=$_GET['pid'];



$result= mysqli_query($conn,"select * from product where pid=$pid");

    


while($row=mysqli_fetch_assoc($result)){
$pid= $row['pid'];
$name= $row['name'];
$price= $row['price'];
$price1kg=$row['price1kg'];
$detail= $row['detail'];
$imgpath= $row['imgpath'];
echo"
<div class='container'>
<form method='POST'> 
<div class='row'>
    <div class='col'>
        <h3 class='title'>Confirm Your  Order</h3>
        <div class='inputBox'><span>full Name :</span>
        <input type='text'  name='cname' class='full_name' placeholder='Enter Your Name'  required >
       </div>
       <div class='inputBox'><span>Email :</span>
        <input type='email' class='email' name='email' placeholder='Enter Your email'  required>
       </div>
       <div class='inputBox'><span>Address :</span>
        <input type='text' class='address' name='address' placeholder='Enter Your address'  required>
       </div>
       <div class='inputBox'><span>City:</span>
        <input type='text' class='city' placeholder='Enter Your City' required>
       </div>
       <div class='inputBox'><span>Pin code :</span>
        <input type='number' class='pin' placeholder='Enter Your pin code' required>
       </div>
       <div class='inputBox'><span>Number :</span>
        <input type='number'  class='number' placeholder='Enter Your number' required>
       </div>
       <div class='inputBox'><span>Quantity :</span>
       <input type='number'  class='quantity' name='quantity'  min='1' max='4' value='1'/>
      </div>
   
    </div>


   

           <div class='col'>

                <h3 class='title'>About Your Cake</h3>

                <div class='imge'>
                    <img name='image' class='image' src=$imgpath width='100' height='100'alt=''>
                </div>
                <div class='inputBox'><span>Cake Name:</span>
            <div>
            <input type='text' class='cake_name' name='name' value='$name' placeholder='$name'>
            </div>
                   </div>
                  
                   <div class='inputBox'><span> Cake Size & Price :</span>
               <select name='size' class='size'>
                     <option>half kg :- $price</option>
                     <option>one kg:-$price1kg</option>
                     <option> two kg</option>
               </select>
             
             </div>
   
             
                   
                   <div class='inputBox'><span>Message on the cake :</span>
                    <input type='text' name='Message' class='message' placeholder='Enter Your Message' required>
                   </div>
                <div class='inputBox'><span> Date:</span>
                    <input type='date' class='date' placeholder='choose your date'  required>
                   </div>
                   <div class='inputBox'><span>Time:</span>
                    <input type='time' class='time' placeholder='choose the time'  required >
                   </div>
                   
                   <button type='button' class='btn' onclick='openPopup()'>Place Your Order</button>

                  
                   
                   
                  

                   

                   <div class='popup' id='popup'>
                    <img src='tick-removebg-preview.png'>
                    <h2>Thank You!!</h2>
                    <p>You're just one step away to place your order..</p>
                    <button type='submit1' name='submit1' onclick='sendwhatsapp();'> OK </button>
                    <button type='button' onclick='closePopup()'> Close </button>
                    
                </div>

            </div> 
         </div>
        </div>     
        </form>
       
   
";
}
?>
<script>
function sendwhatsapp(){
var phonenumber = '+919322352874';

var full_name= document.querySelector('.full_name').value;
var email= document.querySelector('.email').value;
var address= document.querySelector('.address').value;
var city= document.querySelector('.city').value;
var pin= document.querySelector('.pin').value;
var number= document.querySelector('.number').value;
var cake_name= document.querySelector('.cake_name').value;

var quantity= document.querySelector('.quantity').value;
var Cake_Size_Price= document.querySelector('.size').value;
var message= document.querySelector('.message').value;
var date= document.querySelector('.date').value;
var time= document.querySelector('.time').value;


var url='https://wa.me/' + phonenumber + '?text='
+'*full_name :*' +full_name+'%0a'
+'*email :*' +email+'%0a'
+'*address :*' +address+'%0a'
+'*city :*' +city+'%0a'
+'*pin :*' +pin+'%0a'
+'*number :*' +number+'%0a'
+'*cake_name :*' +cake_name+'%0a'

+'*quantity :*' +quantity+'%0a'
+'*Cake_Size_Price :*' +Cake_Size_Price+'%0a'
+'*message :*' +message+'%0a%0a'
+'*date :*' +date+'%0a'
+'*time :*' +time+'%0a'
+'This is your order from the website';

window.open(url, '_blank').focus();




}
</script>


<script>
let popup = document.getElementById('popup');

function openPopup(){
    popup.classList.add('open-popup');
}

function closePopup(){
    popup.classList.remove('open-popup');
}
</script>


<!--Footer section-->
<div id="footer"></div>
  <footer>
  <div class="main-content">
   <div class="left box">
    <h2>Samidha's Cakes</h2>
    <div class="content">
      <p>
      Hope you are enjoying our cakes.
      </p>
           <div class="social">
    
            <a href ="https://wa.me/9322352874"><span class="fab  fa-whatsapp"></span></a>
            <a href ="https://www.instagram.com/samidhas_cakes/?hl=en"><span class="fab  fa-instagram"></span></a>
           
           </div>
    </div>
   </div>

   <div class="center box">
    <h2>Address</h2>
    <div class="content">
      <div class="place">
        <a href="https://www.google.com/maps/place/Om+sai+Regency/@18.9999211,73.136173,17.06z/data=!4m6!3m5!1s0x3be7e92570c6bf45:0xff5ff7deeccc12c!8m2!3d18.9998913!4d73.1409752!16s%2Fg%2F11td45swfx?entry=ttu"><span class="fas fa-map-marker-alt"></span></a>
      <span class="text">Sukhapur,Panvel</span>
      </div>

      <div class="phone">
        <a href="tel:9322352874"><span class="fas fa-phone-alt"></span></a>
        <span class="text">+91-9322352874</span>
      </div>

      <div class="email">
      <a href="mailto:samidhascakes@gmail.com">
      <span class="fa-solid fa-envelope"><a href="mailto:samidhascakes@gmail.com"></span></a>

     <span class="text">samidhascakes@gmail.com</span>
      </div>
    </div>
   </div>

   <div class="right box">
    <h2>Contact Us</h2>
    <div class="content">


   
      <form method="POST">
        <div class="email">
          <div class="text">Email *</div>
          <input type="email" name="email" required>
        </div>
        <div class="msg">
          <div class="text">Message *</div>
           <textarea name="Message" rows="2" cols="25" required></textarea>
           <div>
            <div class="btnss">
             <button type="submit3" name="submit3">Send</button>
           </div>

           </div>
        </div>
      </form>
    </div>
   </div>
   
  <!-- <div class="bottom">
    <div class="center">
      <span class="credit">Created by<a href="#">Dipti Katkar & Siddhi Hinge</a> |</span>
      <span class="far fa-copyright"></span><span> 2020 All rights reserved.</span>
    </div>
   </div>-->


  </div>
 </footer>

 <div class="bottom">
  <div class="center">
    <span class="credit">Created by <a href="#">Dipti Katkar & Siddhi Hinge</a> |</span>
    <span class="far fa-copyright"></span><span> 2020 All rights reserved.</span>
  </div>
 </div>

 













</body>
</html>