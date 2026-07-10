<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warden Dashboard</title>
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
            <h1>Warden Dashboard</h1>
        </header>
        <ul class="nav nav-tabs custom-nav">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="index.html">Go to Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="wardenDashboard.php">Refresh</a>
            </li>
        </ul>

        <!-- Pending Leave Requests -->
        <div class="card">
            <h2>Pending Leave / Outing Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Leave / Outing</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Leave Date</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $database = "project";

                    $conn = mysqli_connect($servername, $username, $password, $database);

                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    // Outing requests where warden_status is 'Pending'
                    $sql_outing = "SELECT * FROM outing_request WHERE status='Pending'";
                    $result_outing = mysqli_query($conn, $sql_outing);

                    if (mysqli_num_rows($result_outing) > 0) {
                        while ($row = mysqli_fetch_assoc($result_outing)) {
                            echo "<tr>";
                            echo "<td>Outing</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['Smobile'] . "</td>";
                            echo "<td>" . $row['Course'] . "</td>";
                            echo "<td>" . $row['Semester'] . "</td>";
                            echo "<td>" . $row['Date'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>
                                    <form action='approveOuting.php' method='POST'>
                                        <input type='hidden' name='outing_id' value='" . $row['ID'] . "'>
                                        <button type='submit' name='action' value='approve' class='btn btn-success'>Approve</button>
                                        <button type='submit' name='action' value='deny' class='btn btn-danger'>Deny</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No pending requests for outing</td></tr>";
                    }

                    // Leave requests where cc_status is 'Pending' (waiting for class coordinator approval)
                    $sql_leave = "SELECT * FROM leave_request WHERE warden_status='Pending' and cc_status='approved'";
                    $result_leave = mysqli_query($conn, $sql_leave);

                    if (mysqli_num_rows($result_leave) > 0) {
                        while ($row = mysqli_fetch_assoc($result_leave)) {
                            echo "<tr>";
                            echo "<td>Leave</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['SmobileNumber'] . "</td>";
                            echo "<td>" . $row['course'] . "</td>";
                            echo "<td>" . $row['semester'] . "</td>";
                            echo "<td>" . $row['leaveDate'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>
                                    <form action='approveLeave.php' method='POST'>
                                        <input type='hidden' name='leave_id' value='" . $row['ID'] . "'>
                                        <button type='submit' name='action' value='approve' class='btn btn-success'>Approve</button>
                                        <button type='submit' name='action' value='deny' class='btn btn-danger'>Deny</button>
                                    </form>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No pending leave requests</td></tr>";
                    }

                    mysqli_close($conn);
                    ?>
                </tbody>
            </table>
        </div>

        <!-- History of Leave / Outing Requests -->
        <div class="card">
            <h2>History of Leave / Outing Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Leave / Outing</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Leave / Outing Date</th>
                        <th>Reason</th>
                        <th>Approved / Rejected by</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $conn = mysqli_connect($servername, $username, $password, $database);

                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    // History of outing requests with approved or rejected status
                    $sql_outing_history = "SELECT * FROM outing_request WHERE status = 'Approved' OR status = 'Rejected'";
                    $result_outing_history = mysqli_query($conn, $sql_outing_history);

                    if (mysqli_num_rows($result_outing_history) > 0) {
                        while ($row = mysqli_fetch_assoc($result_outing_history)) {
                            echo "<tr>";
                            echo "<td>Outing</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['Course'] . "</td>";
                            echo "<td>" . $row['Semester'] . "</td>";
                            echo "<td>" . $row['Date'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>" . $row['WardenName'] . "</td>";
                            echo "<td>" . $row['status'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No outing history available</td></tr>";
                    }

                    // History of leave requests with approved or rejected status
                    $sql_leave_history = "SELECT * FROM leave_request WHERE warden_status = 'Approved' OR warden_status = 'Rejected'";
                    $result_leave_history = mysqli_query($conn, $sql_leave_history);

                    if (mysqli_num_rows($result_leave_history) > 0) {
                        while ($row = mysqli_fetch_assoc($result_leave_history)) {
                            echo "<tr>";
                            echo "<td>Leave</td>";
                            echo "<td>" . $row['ID'] . "</td>";
                            echo "<td>" . $row['Sname'] . "</td>";
                            echo "<td>" . $row['course'] . "</td>";
                            echo "<td>" . $row['semester'] . "</td>";
                            echo "<td>" . $row['leaveDate'] . "</td>";
                            echo "<td>" . $row['leaveReason'] . "</td>";
                            echo "<td>" . $row['WardenName'] . "</td>";
                            echo "<td>" . $row['warden_status'] . "</td>";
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <footer>
        <p>&copy; 2024 Hostel Leave Management System. All rights reserved.</p>
    </footer>
</body>
</html>
