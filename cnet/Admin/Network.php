<?php
include '../connection/connection.php';
include '../auth/session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Status Form</title>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/base.css">
    <link rel="stylesheet" type="text/css" href="../css/table.css"> 
    <link rel="stylesheet" type="text/css" href="../css/form.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body class="bg-light">
   <div id="toggleSidebar">☰</div>
        <?php include('sidebar.php'); ?>

    <main class="main-content" id="mainContent">
        <!-- Logout button -->
        <button class="logout-btn" onclick="window.location.href='../../index.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>

        <h1 class="user">Welcome , <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <br><br>

        <form method="POST" enctype="multipart/form-data">
            <h3 class="mb-4 text-center">Network Status Form</h3>
            <br>
            <div class="mb-3">
                <label for="Branch" class="form-label">Branch</label>
                <input type="text" class="form-control" id="Branch" name="Branch" required>
            </div>

            <div class="mb-3">
                <label for="Network_Type" class="form-label">Network Type</label>
                <input type="text" class="form-control" id="Network_Type" name="Network_Type" required>
            </div>

            <div class="mb-3">
                <label for="Subscribed_Speed" class="form-label">Subscribed Speed</label>
                <input type="text" class="form-control" id="Subscribed_Speed" name="Subscribed_Speed">
            </div>

            <div class="mb-3">
                <label for="Observed_Speed" class="form-label">Observed Speed</label>
                <input type="text" class="form-control" id="Observed_Speed" name="Observed_Speed">
            </div>

            <div class="mb-3">
                <label for="Download_Speed" class="form-label">Download Speed</label>
                <input type="text" class="form-control" id="Download_Speed" name="Download_Speed">
            </div>

            <div class="mb-3">
                <label for="Upload_Speed" class="form-label">Upload Speed</label>
                <input type="text" class="form-control" id="Upload_Speed" name="Upload_Speed">
            </div>

            <div class="mb-3">
                <label for="Status_Notes" class="form-label">Status / Notes</label>
                <textarea class="form-control" id="Status_Notes" name="Status_Notes" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="Recommendations" class="form-label">Recommendations</label>
                <textarea class="form-control" id="Recommendations" name="Recommendations" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="Screenshot" class="form-label">Screenshot</label>
                <input type="file" class="form-control" id="Screenshot" name="Screenshot" accept="image/*">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">Submit</button>
            </div>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $Branch = $_POST['Branch'] ?? '';
            $Network_Type = $_POST['Network_Type'] ?? '';
            $Subscribed_Speed = $_POST['Subscribed_Speed'] ?? '';
            $Observed_Speed = $_POST['Observed_Speed'] ?? '';
            $Download_Speed = $_POST['Download_Speed'] ?? '';
            $Upload_Speed = $_POST['Upload_Speed'] ?? '';
            $Status_Notes = $_POST['Status_Notes'] ?? '';
            $Recommendations = $_POST['Recommendations'] ?? '';

            $Screenshot = null;
            if (isset($_FILES['Screenshot']) && $_FILES['Screenshot']['error'] === UPLOAD_ERR_OK) {
                $Screenshot = addslashes(file_get_contents($_FILES['Screenshot']['tmp_name']));
            }

            $sql = "INSERT INTO network_status 
            (Branch, Network_Type, Subscribed_Speed, Observed_Speed, Download_Speed, Upload_Speed, Status_Notes, Recommendations, Screenshot)
            VALUES ('$Branch', '$Network_Type', '$Subscribed_Speed', '$Observed_Speed', '$Download_Speed', '$Upload_Speed', '$Status_Notes', '$Recommendations', '$Screenshot')";

            if (mysqli_query($conn, $sql)) {
                echo '<script>
                    swal({
                        title: "Success!",
                        text: "Network Status Submitted Successfully",
                        icon: "success",
                        timer: 4000,
                        button: false
                    }).then(function() {
                        window.location = "Home.php"; 
                    });
                </script>';
            } else {
                echo '<script>
                    swal({
                        title: "Error!",
                        text: "Failed to submit data: ' . mysqli_error($conn) . '",
                        icon: "error",
                        button: "OK"
                    });
                </script>';
            }
        }
        ?>
    
</div>

<footer class="footer">
    <div class="footer-content">
        <p>© 2023 Cnet Package Service. All rights reserved.</p>
    </div>
</footer>

<script src="../JS/base.js"></script>
</body>
</html>
