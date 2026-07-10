<?php
require 'vendor/autoload.php'; // Adjust the path to PHPMailer's autoload file
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection variables
$servername = "localhost";
$username = "root";
$password = "";
$database = "project";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to send email to the warden
function sendEmailToWarden($wardenEmail, $status, $studentName, $leaveDate, $leaveReason) {
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Change this if you're using a different SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'hostelleavemanagement@gmail.com'; // Your email address
        $mail->Password = 'piiq egyr uzwy cuzv'; // Your email password (use App Password if 2FA is enabled)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('hostelleavemanagement@gmail.com', 'Hostel Management System');
        $mail->addAddress($wardenEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Leave Request Status Update';
        $mail->Body    = "Dear Warden,<br><br>The leave request from student <strong>$studentName</strong> has been <strong>$status</strong> by the Class Coordinator.<br><strong>Leave Date:</strong> $leaveDate<br><strong>Reason:</strong> $leaveReason<br><br>Regards,<br>Hostel Leave Management System";

        // Send the email
        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Error: {$mail->ErrorInfo}";
    }
}

// Handling approval or rejection of leave request
if (isset($_POST['leave_id']) && isset($_POST['action'])) {
    $leave_id = $_POST['leave_id'];
    $action = $_POST['action'];

    // Determine the status based on the action
    $cc_status = ($action == 'approve') ? 'Approved' : 'Rejected';
    $warden_status = ($action == 'approve') ? 'Pending' : 'Rejected';

    // Update the class coordinator's status and warden's status in the database
    $update_sql = "UPDATE leave_request SET cc_status='$cc_status', warden_status='$warden_status' WHERE leave_id='$leave_id'";

    if (mysqli_query($conn, $update_sql)) {
        // Retrieve the warden's email and student details
        $select_sql = "SELECT * FROM leave_request WHERE leave_id='$leave_id'";
        $result = mysqli_query($conn, $select_sql);
        $row = mysqli_fetch_assoc($result);
        $wardenEmail = $row['WardenEmail'];
        $studentName = $row['Sname'];
        $leaveDate = $row['leaveDate'];
        $leaveReason = $row['leaveReason'];

        // Send an email to the warden about the leave request status
        $emailStatus = sendEmailToWarden($wardenEmail, $cc_status, $studentName, $leaveDate, $leaveReason);

        if ($emailStatus === true) {
            echo "<script>
                    alert('Leave request has been $cc_status. Warden has been notified.');
                    window.location.href = 'ccDashboard.php'; 
                  </script>";
        } else {
            echo "<script>
                    alert('Error: $emailStatus');
                  </script>";
        }
    } else {
        echo "<script>
                alert('Error in updating status: " . mysqli_error($conn) . "');
              </script>";
    }
}


// Fetching pending leave requests
$sql = "SELECT * FROM leave_request WHERE cc_status='Pending'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Coordinator Dashboard</title>
    <link rel="stylesheet" href="wardenDashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script>
        function showMessage() {
            var message = '<?php echo isset($_GET['message']) ? $_GET['message'] : ''; ?>';
            if (message) {
                alert(message);
            } else {
                alert("Welcome to Dashboard");
            }
        }
    </script>
</head>
<body onload="showMessage()">
    <div class="dashboard">
        <header>
            <h1>Class Coordinator Dashboard</h1>
        </header>
        <ul class="nav nav-tabs custom-nav">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="index.html">Go to Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="wardenDashboard.php">Refresh</a>
            </li>
        </ul>

        <div class="card">
            <h2>Pending Leave Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Leave / Outing</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Leave Date</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . "Leave" . "</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['course'] . "</td>";
                            echo "<td>" . $row['semester'] . "</td>";
                            echo "<td>" . $row['leaveDate'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>
                                    <form method='post'>
                                        <input type='hidden' name='leave_id' value='" . $row['leave_id'] . "'>
                                        <button type='submit' name='action' value='approve' class='btn btn-success'>Approve</button>
                                        <button type='submit' name='action' value='deny' class='btn btn-danger'>Reject</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No pending requests</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>History of Leave Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Leave / Outing</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Leave Date</th>
                        <th>Reason</th>
                        <th>Approved / Rejected by</th>
                        <th> Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM leave_request WHERE cc_status = 'Approved' OR cc_status = 'Rejected'";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . "Leave" . "</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['course'] . "</td>";
                            echo "<td>" . $row['semester'] . "</td>";
                            echo "<td>" . $row['leaveDate'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>" . $row['CC_name'] . "</td>";
                            echo "<td>" . $row['cc_status'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No leave history available</td></tr>";
                    }
                    mysqli_close($conn);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
