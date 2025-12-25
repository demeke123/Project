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
    <style>
        .expired { color: red; font-weight: bold; }
        .active { color: green; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
    </style>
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
            <h1>View status</h1>
            <br>
            <?php 
            $view = "SELECT * FROM register ORDER BY end_date";
            $result = mysqli_query($conn, $view);

            if (mysqli_num_rows($result) > 0) {
                $today = new DateTime(date("Y-m-d"));
                echo "<table border='1' cellpadding='5' cellspacing='0'>
                        <tr>
                            <th>Company Name</th>
                            <th>Personal Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>TIN</th>
                            <th>End Date</th>
                            <th>Status</th>
                        </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    $end_date = $row['end_date'];
                    if ($end_date instanceof DateTime) {
                        $end_date_obj = $end_date;} 
                    else {
                        $end_date_obj = new DateTime($end_date);
                    }
                    $interval = $today->diff($end_date_obj);
                    $days_left = (int)$interval->format('%r%a');

                    
                
                if ($days_left < 1) {
                    $status = "<span class='expired'>Expired</span>";
                
        echo "<tr>
                
                <td>".$row['company']."</td>
                <td>".$row['personal']."</td>
                <td>".$row['contact']."</td>
                <td>".$row['email']."</td>
                <td>".$row['adress']."</td>
                <td>".$row['tin']."</td>
                <td>".date('Y-m-d', strtotime($row['end_date']))."</td>
                <td>".$status."</td>
                <td><a href='update.php?id=".$row['id']."'>Extend</a></td>
                <td><a href='SendSMS.php?id=".$row['id']."'>Send SMS</a></td>

              </tr>";
    }}
                   
                echo "</table>";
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

<script src="../JS/base.js" defer></script>
</body>
</html>
