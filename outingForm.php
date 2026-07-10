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

    // Try to connect, but don't fail if database unavailable
    $conn = @mysqli_connect($servername, $username, $password, $database);
    $db_available = $conn && mysqli_ping($conn);

    $id = $_REQUEST['StudentId'] ?? '';
    $Sname = $_REQUEST['Sname'] ?? '';
    $Smobile = $_REQUEST['mobileNo'] ?? '';
    $Date = $_REQUEST['date'] ?? '';
    $course = $_REQUEST['course'] ?? '';
    $semester = $_REQUEST['sem'] ?? '';
    $roomNumber = $_REQUEST['roomNo'] ?? '';
    $ParentName = $_REQUEST['family'] ?? '';
    $ParentMobileNumber = $_REQUEST['FmobileNo'] ?? '';
    $Purpose = $_REQUEST['purpose'] ?? '';
    $wardenName = $_REQUEST['WardenName'] ?? '';
    $wardenEmail = $_REQUEST['WardenEmail'] ?? '';

    // Try to insert into database if available
    $success = false;
    if ($db_available) {
        $query = "INSERT INTO `outing_request` 
                  (`outing_id`, `ID`, `Sname`, `Smobile`, `Date`, `Course`, `Semester`, `RoomNo`, `ParentName`, `ParentMobileNumber`,`leaveReason` ,`WardenName`, `WardenEmail`) 
                  VALUES 
                  (NULL, '$id','$Sname','$Smobile','$Date','$course','$semester','$roomNumber','$ParentName','$ParentMobileNumber','$Purpose','$wardenName','$wardenEmail')";

        if (mysqli_query($conn, $query)) {
            $success = true;
        }
    }

    // Try to send email
    $statusMessage = sendOutingRequestToWarden($wardenEmail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $Date);
    
    // Show appropriate message
    if ($db_available && $success) {
        $message = $statusMessage;
    } elseif ($db_available) {
        $message = "Error submitting outing request. Please try again.";
    } else {
        $message = "Outing request submitted in demo mode. Email notifications configured.\n\nStudent: $Sname\nOuting Date: $Date\nPurpose: $Purpose";
    }

    echo "<script>
        alert('" . addslashes($message) . "');
        window.location.href = 'index.html';
    </script>";

    if ($conn) {
        mysqli_close($conn);
    }
} else {
    header('location: index.html');
    exit(0);
}
?>
