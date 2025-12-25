<?php
include '../connection/connection.php';
include '../auth/session.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cnet Package Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/base.css">
    <link rel="stylesheet" type="text/css" href="../css/table.css"> 
    <link rel="stylesheet" type="text/css" href="../css/form.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  
</head>
<body>
   
  <div id="toggleSidebar">☰</div>
        <?php include('sidebar.php'); ?>

    <div class="main-content" id="mainContent">
        <!-- Logout button -->
        

        <button class="logout-btn" onclick="window.location.href='../../index.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>
        <h1 class="user"> Welcome , <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <br><br>
        <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['Name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $repassword = $_POST['repassowrd'];

    // Check if passwords match
    if ($password !== $repassword) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if username or email already exists
        $checkQuery = "SELECT * FROM account WHERE username = ? OR email = ?";
        $params = array($username, $email);
        $checkStmt = sqlsrv_query($conn, $checkQuery, $params);

        if ($checkStmt && sqlsrv_has_rows($checkStmt)) {
            echo "<script>
swal({
    title: '',
    text: 'Username or Email already exists!',
    icon: 'error',
    button: 'OK'
}).then(function() {
    window.location = 'create_account.php'; 
});
</script>";

        } else {
  
            $insertQuery = "INSERT INTO account (full_name, username, email, password) VALUES (?, ?, ?, ?)";
            $insertParams = array($full_name, $username, $email, $hashedPassword);
            $insertStmt = sqlsrv_query($conn, $insertQuery, $insertParams);

            if ($insertStmt) {
              echo "<script>
swal({
    title: '',
    text: 'Register Successful!',
    icon: 'success',
    button: 'OK'
}).then(function() {
    window.location = 'create_account.php'; 
});
</script>";

            } else {
                echo "<script>alert('Error creating account!');</script>";
                
            }
        }
    }
}
?>

        
            

            <form method="POST">
           <input type="text" name="Name" placeholder="Full Name" required><br>     
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="repassowrd" placeholder="Confirm Password" required><br>

        <button type="submit">Register</button>
    </form>

       
    </div>

    <footer class="footer">
        <div class="footer-content">
            <p>© 2023 Cnet Package Service. All rights reserved.</p>
        </div>
    </footer>

    <script src="../JS/base.js"></script>
</body>
</html>
