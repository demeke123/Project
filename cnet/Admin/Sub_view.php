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
        .search-container {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .search-container input[type="text"] {
            padding: 6px;
            width: 280px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .table-container {
            margin-top: 10px;
        }
    </style>
</head>
<body>

  <div id="toggleSidebar">☰</div>
        <?php include('sidebar.php'); ?>
        <?php
// --- If this is an AJAX request, return only the table data ---
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $query = "SELECT * FROM register";

    if (!empty($search)) {
        $query .= " WHERE company LIKE ? OR service LIKE ?";
    }

    $query .= " ORDER BY end_date ASC";

    // Prepare the query
    $stmt = mysqli_prepare($conn, $query);

    if (!empty($search)) {
        $like = "%$search%";
        mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $today = new DateTime(date("Y-m-d"));

        echo "<div class='table-container'>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr>
                    <th>Company Name</th>
                    <th>Personal Name</th>
                    <th>Service Number</th>
                    <th>Contact</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $end_date_obj = new DateTime($row['end_date']);
            $interval = $today->diff($end_date_obj);
            $days_left = (int)$interval->format('%r%a');

            if ($days_left < 0) {
                $status = "<span class='expired'>Expired</span>";
            } elseif ($days_left <= 7) {
                $status = "<span class='warning'>$days_left Days</span>";
            } else {
                $status = "<span class='active'>$days_left Days</span>";
            }

            echo "<tr>
                    <td>{$row['company']}</td>
                    <td>{$row['personal']}</td>
                    <td>{$row['service']}</td>
                    <td>{$row['contact']}</td>
                    <td>{$row['start_date']}</td>
                    <td>{$row['end_date']}</td>
                    <td>$status</td>
                    <td><a href='update1.php?id=".$row['id']."'> <i class='fa fa-edit'></i></a></td>
                  </tr>";
           
        }

        echo "</table></div>";
    } else {
        echo "<p>No records found.</p>";
    }
    exit; // Stop execution for AJAX requests
}
?>

        <div class="main-content" id="mainContent">
            <button class="logout-btn" onclick="window.location.href='../../index.php'">
                <i class="fa fa-sign-out-alt"></i> Logout
            </button>

            <h1 class="user">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            
            <h1 align="center">View Status</h1>
            <br><br><br>

            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Search by Company or Service Number...">
                <i class="fas fa-search"></i>
            </div>

            <div id="tableData"><!-- Table data will load here --></div>
        </div>
  

    <footer class="footer">
        <div class="footer-content">
            <p>© 2023 Cnet Package Service. All rights reserved.</p>
        </div>
    </footer>

    <script src="../JS/base.js"></script>

    <script>
    // Load data dynamically (AJAX)
    async function loadData(query = "") {
        try {
            const response = await fetch("Sub_view.php?ajax=1&search=" + encodeURIComponent(query));
            const data = await response.text();
            document.getElementById("tableData").innerHTML = data;
        } catch (error) {
            console.error("Error loading data:", error);
        }
    }

    // Initial load
    loadData();

    // Live search as user types
    document.getElementById("searchInput").addEventListener("keyup", function() {
        const query = this.value;
        loadData(query);
    });
    </script>

</body>

</html>
