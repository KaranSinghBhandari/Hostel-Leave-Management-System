<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendOutingRequestToWarden($wardenEmail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $Date) {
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
        $mail->addAddress($wardenEmail);

        $mail->isHTML(true);
        $mail->Subject = "Outing Request from Student : $Sname";
        $mail->Body = "
            Dear Warden,<br><br>
            A new outing request has been submitted by a student. Please review the details below:<br><br>
            <strong>Student Name:</strong> $Sname<br>
            <strong>Student ID:</strong> $id<br>
            <strong>Mobile Number:</strong> $Smobile<br>
            <strong>Course:</strong> $course<br>
            <strong>Semester:</strong> $semester<br>
            <strong>Room Number:</strong> $roomNumber<br>
            <strong>Outing Date:</strong> $Date<br>
            Regards,<br>
            Hostel Management System
        ";

        $mail->send();
        return "Outing request sent successfully.";
    } catch (Exception $e) {
        return "Failed to send request. Mailer Error: {$mail->ErrorInfo}";
    }
}

if (isset($_POST['submit'])) {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "project";

    $conn = mysqli_connect($servername, $username, $password, $database);
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    $id = $_REQUEST['StudentId'];
    $Sname = $_REQUEST['Sname'];
    $Smobile = $_REQUEST['mobileNo'];
    $Date = $_REQUEST['date'];
    $course = $_REQUEST['course'];
    $semester = $_REQUEST['sem'];
    $roomNumber = $_REQUEST['roomNo'];
    $ParentName = $_REQUEST['family'];
    $ParentMobileNumber = $_REQUEST['FmobileNo'];
    $Purpose = $_REQUEST['purpose'];
    $wardenName = $_REQUEST['WardenName'];
    $wardenEmail = $_REQUEST['WardenEmail'];

    $query = "INSERT INTO `outing_request` 
              (`outing_id`, `ID`, `Sname`, `Smobile`, `Date`, `Course`, `Semester`, `RoomNo`, `ParentName`, `ParentMobileNumber`,`leaveReason` ,`WardenName`, `WardenEmail`) 
              VALUES 
              (NULL, '$id','$Sname','$Smobile','$Date','$course','$semester','$roomNumber','$ParentName','$ParentMobileNumber','$Purpose','$wardenName','$wardenEmail')";

    if (mysqli_query($conn, $query)) {
        $statusMessage = sendOutingRequestToWarden($wardenEmail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $Date);
        echo "<script>
                alert('$statusMessage');
                window.location.href = 'index.html';
              </script>";
    } else {
        echo "<script>
                alert('Error in inserting data: " . mysqli_error($conn) . "');
                window.location.href = 'outingForm.html';
              </script>";
    }

    mysqli_close($conn);
} else {
    header('location: index.html');
    exit(0);
}
?>
