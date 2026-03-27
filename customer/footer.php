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
    <title>  </title>
          <!--font awoeme cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!--custom css file link-->
    <link rel="stylesheet" href="style.css?v=54">
  
</head>
<body>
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