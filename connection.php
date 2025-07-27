<?php
   $con=mysqli_connect("localhost","root","Rutu@123","testing");
   
   if(mysqli_connect_error())
   {
       echo"<script>alert('Cannot Connect');</script>";
       exit();
   }

?>