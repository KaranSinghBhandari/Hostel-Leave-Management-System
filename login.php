<?php
   $servername="localhost";
   $username="root";
   $password="";
   $database="project";

   $conn=mysqli_connect($servername,$username,$password,$database);
   if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
   }
   $id=$_REQUEST['id'];
   $pass=$_REQUEST['pass'];
   $query="select * from students where ID='$id' && Password = '$pass' ";
   $data=mysqli_query($conn,$query);
   $total=mysqli_num_rows($data);
   if($total>0){
    header("Location: form.html");
    exit();
   }
   else{
      header("Location: student-login.php?error=true");
      exit();
   }
   $conn->close();
?>