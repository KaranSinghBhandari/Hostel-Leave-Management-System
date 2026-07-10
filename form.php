<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

// Try to connect to database, but don't fail if unavailable
$conn = @mysqli_connect($servername, $username, $password, $database);
$db_available = $conn && mysqli_ping($conn);

if (!$db_available) {
    $db_error = "Database not available - Running in demo mode";
}


// Function to send email to class coordinator
function sendLeaveRequestToClassCoordinator($ccEmail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $LeaveDate, $LeaveReason) {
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
        $mail->addAddress($ccEmail);

        $mail->isHTML(true);
        $mail->Subject = "Leave Request from Student : $Sname";
        $mail->Body = "
            Dear Class Coordinator,<br><br>
            A new leave request has been submitted by a student. Please review the details below:<br><br>
            <strong>Student Name:</strong> $Sname<br>
            <strong>Student ID:</strong> $id<br>
            <strong>Mobile Number:</strong> $Smobile<br>
            <strong>Course:</strong> $course<br>
            <strong>Semester:</strong> $semester<br>
            <strong>Room Number:</strong> $roomNumber<br>
            <strong>Leave Date:</strong> $LeaveDate<br>
            <strong>Reason for Leave:</strong> $LeaveReason<br><br>
            Regards,<br>
            Hostel Management System
        ";

        $mail->send();
        return "Leave request sent to class coordinator.";
    } catch (Exception $e) {
        return "Failed to send request to class coordinator. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Processing the form
if (isset($_POST['submit'])) {
    $id = $_POST['studentUid'] ?? '';
    $Sname = $_POST['studentName'] ?? '';
    $Smobile = $_POST['mobileNo'] ?? '';
    $course = $_POST['course'] ?? '';
    $semester = $_POST['sem'] ?? '';
    $roomNumber = $_POST['roomNo'] ?? '';
    $Fname = $_POST['fatherName'] ?? '';
    $Mname = $_POST['motherName'] ?? '';
    $Pmobile = $_POST['parentMobile'] ?? '';
    $Cname = $_POST['ccName'] ?? '';
    $Cemail = $_POST['ccEmail'] ?? '';
    $Wname = $_POST['WardenName'] ?? '';
    $Wemail = $_POST['wardenEmail'] ?? '';
    $LeaveReason = $_POST['purpose'] ?? '';
    $completeAddress = $_POST['address'] ?? '';
    $LeaveDate = $_POST['leavingDate'] ?? '';

    // Try to save to database if available
    $success = false;
    if ($db_available) {
        // Insert into the leave_request table
        $query = "INSERT INTO leave_request (ID, Sname, SmobileNumber, course, semester, roomNumber, Fname, Mname, parentmobileNumber, leaveReason, leaveDate, completeAddress, CC_name, CC_email, WardenName, WardenEmail, cc_status, warden_status) 
                  VALUES ('$id', '$Sname', '$Smobile', '$course', '$semester', '$roomNumber', '$Fname', '$Mname', '$Pmobile', '$LeaveReason', '$LeaveDate', '$completeAddress', '$Cname', '$Cemail', '$Wname', '$Wemail', 'Pending', 'Pending')";

        if (mysqli_query($conn, $query)) {
            $success = true;
        }
    }

    // Try to send email if available
    $emailSent = false;
    if (!empty($Cemail)) {
        $statusMessage = sendLeaveRequestToClassCoordinator($Cemail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $LeaveDate, $LeaveReason);
        $emailSent = true;
    }

    // Show appropriate message
    if ($db_available && $success) {
        $message = "Leave request submitted successfully! Status will be sent to your email.";
    } elseif ($db_available) {
        $message = "Error submitting leave request. Please try again.";
    } else {
        $message = "Leave request submitted in demo mode. Email notifications are configured. Please set up database to persist data.\n\nStudent: $Sname\nLeave Date: $LeaveDate\nReason: $LeaveReason";
    }

    echo "<script>
        alert('" . addslashes($message) . "');
        window.location.href = 'form.html';
    </script>";

    if ($conn) {
        mysqli_close($conn);
    }
}
?>
