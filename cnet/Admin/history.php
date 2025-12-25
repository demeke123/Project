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
        <form method="POST">
        
        <h1>Customer Package Service History</h1>
        <br>
        <?php 
$view = "SELECT * FROM history ORDER BY create_at";
$result = mysqli_query($conn, $view);

if (mysqli_num_rows($result) > 0) {
    $today=new DateTime(date("Y-m-d"));
    echo "<div class='table-container'>";
    echo "<table border='1' cellpadding='5' cellspacing='0' >
            <tr>
                <th>History_id</th>
                <th>Company_Id</th>
                <th>Company Name</th>
                <th>Personal Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Address</th>
                <th>TIN</th>
                <th>service</th>
                <th>Duration</th>
                <th>Start Date</th>
                <th>End Date</th>
                 <th>Updated_at</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
      
        echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['register_id']."</td>
                <td>".$row['company']."</td>
                <td>".$row['personal']."</td>
                <td>".$row['contact']."</td>
                <td>".$row['email']."</td>
                <td>".$row['address']."</td>
                <td>".$row['tin']."</td>
                <td>".$row['service']."</td>
                <td>".$row['duration']."</td>
                <td>".$row['start_date']."</td>
                <td>".$row['end_date']."</td>
                <td>".$row['create_at']."</td>
              </tr>";
    }
    echo "</table>";
     echo "</div>";
} else {
    echo "No records found!";
}
?>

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