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
   $email=$_REQUEST['mail'];
   $query="INSERT INTO students values('$id','$pass','$email')";
   if (mysqli_query($conn, $query)) {
    header("Location: student-signin.php?error=true");
    exit();
  } else {
      echo "Error in inserting data: " . mysqli_error($conn);
  }
  mysqli_close($conn);
?>