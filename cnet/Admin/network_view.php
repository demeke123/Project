<?php
include '../connection/connection.php';
include '../auth/session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Network Records</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" type="text/css" href="../css/base.css">
<link rel="stylesheet" type="text/css" href="../css/table.css">
</head>
<body>
<div id="toggleSidebar">☰</div>
    <?php include('sidebar.php'); ?>

    <div class="main-content" id="mainContent">
        <button class="logout-btn" onclick="window.location.href='../../index.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>

        <h1>Network Issue Records</h1>

        <?php 
        $query = "SELECT * FROM network_status ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<div class='table-container'>";
            echo "<table border='1' cellpadding='5' cellspacing='0'>
                    <tr>
                        <th>Branch</th>
                        <th>Network Type</th>
                        <th>Subscribed Speed</th>
                        <th>Observed Speed</th>
                        <th>Download Speed</th>
                        <th>Upload Speed</th>
                        <th>Status / Notes</th>
                        <th>Recommendations</th>
                        <th>Screenshot</th>
                    </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>".htmlspecialchars($row['Branch'])."</td>
                        <td>".htmlspecialchars($row['Network_Type'])."</td>
                        <td>".htmlspecialchars($row['Subscribed_Speed'])."</td>
                        <td>".htmlspecialchars($row['Observed_Speed'])."</td>
                        <td>".htmlspecialchars($row['Download_Speed'])."</td>
                        <td>".htmlspecialchars($row['Upload_Speed'])."</td>
                        <td>".htmlspecialchars($row['Status_Notes'])."</td>
                        <td>".htmlspecialchars($row['Recommendations'])."</td>
                        <td>
                            <a href='view_screenshot.php?id=".$row['id']."' target='_blank'>
                                <img src='view_screenshot.php?id=".$row['id']."' 
                                     style='width:100px;height:auto;border-radius:4px;' 
                                     alt='Screenshot'>
                            </a>
                        </td>
                      </tr>";
            }

            echo "</table></div>";
        } else {
            echo "<p>No records found!</p>";
        }
        ?>
</div>
<script src="../JS/base.js"></script>
</body>
</html>
