<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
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
    $id = $_POST['studentUid'];
    $Sname = $_POST['studentName'];
    $Smobile = $_POST['mobileNo'];
    $course = $_POST['course'];
    $semester = $_POST['sem'];
    $roomNumber = $_POST['roomNo'];
    $Fname = $_POST['fatherName'];
    $Mname = $_POST['motherName'];
    $Pmobile = $_POST['parentMobile'];
    $Cname = $_POST['ccName'];
    $Cemail = $_POST['ccEmail'];
    $Wname = $_POST['WardenName'];
    $Wemail = $_POST['wardenEmail'];
    $LeaveReason = $_POST['purpose'];
    $completeAddress = $_POST['address'];
    $LeaveDate = $_POST['leavingDate'];

    // Insert into the leave_request table
    $query = "INSERT INTO leave_request (ID, Sname, SmobileNumber, course, semester, roomNumber, Fname, Mname, parentmobileNumber, leaveReason, leaveDate, completeAddress, CC_name, CC_email, WardenName, WardenEmail, cc_status, warden_status) 
              VALUES ('$id', '$Sname', '$Smobile', '$course', '$semester', '$roomNumber', '$Fname', '$Mname', '$Pmobile', '$LeaveReason', '$LeaveDate', '$completeAddress', '$Cname', '$Cemail', '$Wname', '$Wemail', 'Pending', 'Pending')";

    if (mysqli_query($conn, $query)) {
        // Send the email to the class coordinator
        $statusMessage = sendLeaveRequestToClassCoordinator($Cemail, $Sname, $id, $Smobile, $course, $semester, $roomNumber, $LeaveDate, $LeaveReason);
        echo "<script>
            alert('$statusMessage');
            window.location.href = 'form.html';
        </script>";
    } else {
        echo "<script>
            alert('Error in inserting data: " . mysqli_error($conn) . "');
            window.location.href = 'form.html';
        </script>";
    }

    mysqli_close($conn);
}
?>
