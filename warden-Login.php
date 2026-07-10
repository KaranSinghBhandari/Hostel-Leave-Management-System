<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warden Login - Hostel Leave Management</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <header>
        <h1>Warden Login</h1>
    </header>

    <ul class="nav nav-tabs">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.html">Go to Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="student-login.php">Student Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="class-coordinator.php">class coordinator Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="warden-Login.php">Clear All</a>
        </li>
      </ul>

      <?php if (isset($_GET['error']) && $_GET['error'] == 'true'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Login Failed: Invalid ID or password</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <main>
        <section id="login-form">
            <h2>Login to Manage Leave Requests</h2>
            <form action="wardenLogin.php" method="post" onsubmit="return validate()" autocomplete="off">
                <div class="form-group">
                    <label for="warden-id">Warden ID:</label><span><p id="id_error" class="error"></p></span>
                    <input type="text" id="warden-id" name="warden-id">
                </div>
                <div class="form-group">
                    <label for="password">Password:</label><span><p id="pass_error" class="error"></p></span>
                    <input type="password" id="password" name="password">
                </div>
                <div class="form-group">
                    <input type="submit" value="Login">
                </div>
            </form>
        </section>
    </main>
    <script src="wardenLogin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <footer>
        <p>&copy; 2024 Hostel Leave Management System. All rights reserved.</p>
    </footer>
</body>
</html>