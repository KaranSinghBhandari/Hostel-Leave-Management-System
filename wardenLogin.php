<?php
  $servername="localhost";
  $username="root";
  $password="";
  $database="project";

  $conn=mysqli_connect($servername, $username, $password, $database);
  if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
   }
  
   $wardenId=$_REQUEST['warden-id'];
   $pass=$_REQUEST['password'];

   $query="SELECT * FROM wardenlogin WHERE ID='$wardenId' && Password='$pass'";
   $data=mysqli_query($conn,$query);
   $total=mysqli_num_rows($data);
   if($total>0){
    header("Location: wardenDashboard.php");
    exit();
   }
   else{
    header("Location: warden-Login.php?error=true");
    exit();
   }
   $conn->close();
?>