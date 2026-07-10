<?php
  $servername="localhost";
  $username="root";
  $password="";
  $database="project";

  $conn=mysqli_connect($servername, $username, $password, $database);
  if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
   }
  
   $ccId=$_REQUEST['cc-id'];
   $pass=$_REQUEST['password'];

   $query="SELECT * FROM cc_login WHERE cc_id='$ccId' && cc_pass='$pass'";
   $data=mysqli_query($conn,$query);
   $total=mysqli_num_rows($data);
   if($total>0){
    header("Location: ccDashboard.php");
    exit();
   }
   else{
    header("Location: class-coordinator.php?error=true");
    exit();
   }
   $conn->close();
?>