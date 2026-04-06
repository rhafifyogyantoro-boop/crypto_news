<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Form</title>
  <link rel="stylesheet" href="style.css">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="wrapper">
    <form action="register_action.php" method="post">
      <h1>Register</h1>
      
      <div class="input-box">
        <input type="text" placeholder="Nama Lengkap" name="txtNamaLengkap" required>
        <i class='bx bxs-id-card'></i>
      </div>

      <div class="input-box">
        <input type="email" placeholder="Email" name="txtEmail" required>
        <i class='bx bxs-envelope'></i>
      </div>

      <div class="input-box">
        <input type="text" placeholder="Username" name="txtUsername" required>
        <i class='bx bxs-user'></i>
      </div>
      
      <div class="input-box">
        <input type="password" placeholder="Password" name="txtPassword" required>
        <i class='bx bxs-lock-alt'></i>
      </div>

      <button type="submit" class="btn">Register</button>
      
      <div class="register-link">
        <p>Already have an account? <a href="login1.php">Login</a></p>
      </div>
    </form>
  </div>
</body>
</html>