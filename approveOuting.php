<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendResponseToStudent($studentName, $studentEmail, $status){
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'hostelleavemanagement@gmail.com'; 
        $mail->Password = 'piiq egyr uzwy cuzv'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port = 587;

        $mail->setFrom('hostelleavemanagement@gmail.com', 'Hostel Management System');
        $mail->addAddress($studentEmail);

        $mail->isHTML(true);
        $mail->Subject = "Outing Request Status Update";
        $mail->Body = "
            Dear $studentName,<br><br>
            Your Outing request has been $status.<br><br>
            Thank you,<br>
            Hostel Management";
        
        $mail->send();
        return "Outing request has been $status successfully. Email sent to the student.";
    } catch (Exception $e) {
        return "Failed to send response. Mailer Error: {$mail->ErrorInfo}";
    }
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$outing_id = $_POST['outing_id'];
$action = $_POST['action']; 

if ($action == 'approve') {
    $status = 'Approved';
} elseif ($action == 'deny') {
    $status = 'Rejected';
} else {
    die("Invalid action.");
}

$sql = "UPDATE outing_request SET status='$status' WHERE ID='$outing_id'";
if (mysqli_query($conn, $sql)) {
    $query = "SELECT outing_request.Sname, students.email   
              FROM outing_request         
              INNER JOIN students ON outing_request.id = students.id         
              WHERE outing_request.ID='$outing_id'";

        $studentResult = mysqli_query($conn, $query);

        if(mysqli_num_rows($studentResult)>0){
            $studentData = mysqli_fetch_assoc($studentResult);
            $studentName = $studentData['Sname'];
            $studentEmail = $studentData['email'];

            $statusMessage = sendResponseToStudent($studentName, $studentEmail, $status);
        
            echo "<script>
            alert('$statusMessage');
            window.location.href = 'wardenDashboard.php';
            </script>";
        }
        else{
            echo "<script>
            alert('Failed to retrieve student information.');
            window.location.href = 'wardenDashboard.php';
            </script>";
        }
    } 
    else {
        echo "<script>
            alert('Error updating record: " . mysqli_error($conn) . "');
            window.location.href = 'wardenDashboard.php';
        </script>";
    }

mysqli_close($conn);
?>
