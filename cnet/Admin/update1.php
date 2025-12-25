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
    
    <?php
            // Get record ID from URL
$id = $_GET['id'];

// Fetch record
$query = "SELECT * FROM register WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $company_name   = $_POST['company_name'];
    $personal_name  = $_POST['personal_name'];
    $contact        = $_POST['contact'];
    $email          = $_POST['email'];
    $address        = $_POST['address'];
    $tin            = $_POST['tin'];
    $service_number = $_POST['service_number'];
    $duration       = $_POST['duration'];
    $start_date     = $_POST['start_date'];
$end_date = date('Y-m-d', strtotime($start_date . " +$duration days"));
$sql_insert = "INSERT INTO history (register_id, company, personal, contact, email, address, tin, service, duration, start_date, end_date)
                   VALUES ('".$row['id']."', '".$row['company']."', '".$row['personal']."', '".$row['contact']."', '".$row['email']."', '".$row['adress']."', '".$row['tin']."', '".$row['service']."', '".$row['duration']."', '".$row['start_date']."', '".$row['end_date']."')";

    $update = "UPDATE register 
               SET company='$company_name', personal='$personal_name', contact='$contact', email='$email', adress='$address', tin='$tin', service='$service_number', duration='$duration', start_date='$start_date', end_date='$end_date' 
               WHERE id='$id'";

    if (mysqli_query($conn, $update)&& mysqli_query($conn,$sql_insert)) {
        
       echo'<script>
            swal({
                title: "Update!",
                text: "Success Fully.",
                icon: "success",
                timer:2000,
                button: false,
            }).then(function() {
                window.location = "Sub_view.php"; 
            });
          </script>';

       
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}?>
  <div id="toggleSidebar">☰</div>
        <?php include('sidebar.php'); ?>

    <main class="main-content" id="mainContent">
        <!-- Logout button -->
        

        <button class="logout-btn" onclick="window.location.href='../../index.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>
        <h1 class="user"> Welcome , <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        
          

        <form method="POST">

        
        <h1>Update status</h1>

        <br>
        <label>Company Name</label>
    <input type="text" name="company_name" value="<?php echo $row['company']; ?>" >

    <label>Personal Name</label>
    <input type="text" name="personal_name" value="<?php echo $row['personal']; ?>">

    <label>Contact</label>
    <input type="text" name="contact" value="<?php echo $row['contact']; ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" >

    <label>Address</label>
    <input type="text" name="address" value="<?php echo $row['adress']; ?>" >

    <label>TIN</label>
    <input type="text" name="tin" value="<?php echo $row['tin']; ?>" >

    <label>Service Number</label>
    <input type="text" name="service_number" value="<?php echo $row['service']; ?>" required>

    <label>Duration</label>
    <input type="number" name="duration" value="<?php echo $row['duration']; ?>" required>

    <label>Start Date</label>
    <input type="date" name="start_date" value="<?php echo $row['start_date']; ?>" required>

   

    <button type="submit" name="update">Update Record</button>

       

    </form>
</div>


    <!-- Fixed Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>© 2023 Cnet Package Service. All rights reserved.</p>
            
        </div>
    </footer>
        <script src="../JS/base.js"></script>
         
   
</body>
</html>
