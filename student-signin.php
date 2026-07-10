<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student SignIn - Hostel Leave Management</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
 <body>
  <header>
    <h1>Student SignIn</h1>
  </header>

  <ul class="nav nav-tabs">
    <li class="nav-item">
      <a class="nav-link active" aria-current="page" href="index.html">Go to Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="student-login.php">LogIn Here</a>
      </li>
    <li class="nav-item">
      <a class="nav-link" href="warden-Login.php">Warden Login</a>
    </li>
    <li class="nav-item">
          <a class="nav-link" href="class-coordinator.php">class coordinator Login</a>
        </li>
    <li class="nav-item">
      <a class="nav-link" href="student-signin.php">Clear All</a>
    </li>
  </ul>

  <?php if (isset($_GET['error']) && $_GET['error'] == 'true'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>SignIn Successfully: Now You Can Login</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

      <main>
        <section id="login-form">
          <h2>New User Registration</h2>
          <form action="signin.php"  method="post" onsubmit="return validate()" autocomplete="off">
              <div class="form-group">
                <label for="id">Student ID:</label><span><p id="id_error" class="error"></p></span>
                <input type="text" id="id" name="id">
              </div>

              <div class="form-group">
                <label for="mail">Email:</label><span><p id="email_error" class="error"></p></span>
                <input type="email" id="mail" name="mail">
              </div>

              <div class="form-group">
                <label for="pass">Password: </label><span><p id="pass_error" class="error"></p></span>
                <input type="password" id="pass" name="pass">
              </div>
              
              <div class="form-group">
                <input type="submit" value="Sigh In" id="button">
              </div>

              <div id="transfer" class="form-group">Old Member ? <a id="pad" href="student-login.php">LogIn Here</a></div>
              </div>
          </form>
        </section>
      </main>
       <script src="sign.js"></script>
       <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
       <footer>
        <p>&copy; 2024 Hostel Leave Management System. All rights reserved.</p>
    </footer>
 </body>
</html>