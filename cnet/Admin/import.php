<?php
include '../connection/connection.php'; // Make sure $conn is a MySQLi connection
include '../auth/session.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$duplicateServices = [];
$importedServices = [];

if (isset($_POST['import'])) {
    $file = $_FILES['file']['tmp_name'];

    if ($file) {
        $spreadsheet = IOFactory::load($file);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        // Skip header row
        for ($i = 1; $i < count($sheetData); $i++) {
            $company    = trim($sheetData[$i][0]);
            $personal   = trim($sheetData[$i][1]);
            $contact    = trim($sheetData[$i][2]);
            $email      = trim($sheetData[$i][3]);
            $adress     = trim($sheetData[$i][4]);
            $tin        = trim($sheetData[$i][5]);
            $service    = trim($sheetData[$i][6]);
            $duration   = trim($sheetData[$i][7]);
            $start_date = trim($sheetData[$i][8]);
            //$start_date=date('Y-m-d',$start_date1);

            $end_date = date('Y-m-d', strtotime($start_date . " +$duration days"));

            // Skip if required fields are empty
            if (empty($company) || empty($service)) {
                continue;
            }

            // Check for duplicates
            $stmt = $conn->prepare("SELECT service FROM register WHERE service = ?");
            $stmt->bind_param("s", $service);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $duplicateServices[] = $service;
            } else {
                // Insert new record
                $insert = $conn->prepare("INSERT INTO register (company, personal, contact, email, adress, tin, service, duration, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insert->bind_param("sssssssiss", $company, $personal, $contact, $email, $adress, $tin, $service, $duration, $start_date, $end_date);
                $insert->execute();
                $insert->close();
                $importedServices[] = $service;
            }

            $stmt->close();
        }

        // Show result messages
        if (!empty($duplicateServices)) {
            $duplicates = implode(", ", $duplicateServices);
            echo "<script>
                swal({
                    title: 'Duplicate Services!',
                    text: 'These services already exist: $duplicates',
                    icon: 'warning',
                    button: 'OK'
                }).then(function() {
                    window.location = 'Register.php';
                });
            </script>";
        } elseif (!empty($importedServices)) {
            echo "<script>
                swal({
                    title: 'Success!',
                    text: 'All records imported successfully.',
                    icon: 'success',
                    timer: 2000,
                    button: false
                }).then(function() {
                    window.location = 'Register.php';
                });
            </script>";
        } else {
            echo "<script>
                swal({
                    title: 'No Data Imported',
                    text: 'Please check your file for required fields.',
                    icon: 'error',
                    button: 'OK'
                });
            </script>";
        }

    } else {
        echo "<script>
            swal({
                title: 'Error!',
                text: 'Please select a valid Excel file.',
                icon: 'error',
                button: 'OK'
            });
        </script>";
    }
}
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
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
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

        <h1 class="user">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

        <!-- Excel Import Form -->
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="file" name="file" accept=".xls,.xlsx" required>
            <button type="submit" name="import">Import</button>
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
