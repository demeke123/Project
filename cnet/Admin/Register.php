<?php
include '../connection/connection.php';
include '../auth/session.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $company_name = $_POST['company_name'];
    $personal_name = $_POST['personal_name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['adress'];
    $TIN = $_POST['tin'];
    $Service = $_POST['service_number'];
    $duration = $_POST['duration'];
    $start_date = $_POST['start_date'];
    $end_date = date('Y-m-d', strtotime($start_date . " +$duration days"));

    $check = "SELECT service FROM register WHERE service = ?";
    $stmt = mysqli_prepare($conn, $check);
    mysqli_stmt_bind_param($stmt, "s", $Service);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $_SESSION['swal'] = [
            'title' => 'Duplicate!',
            'text' => 'Service number already exists.',
            'icon' => 'error'
        ];
    } else {
        $sql_insert = "INSERT INTO register (company, personal, contact, email, adress, tin, service, duration, start_date, end_date)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql_insert);
        mysqli_stmt_bind_param($stmt, "ssssssssss",
            $company_name,
            $personal_name,
            $contact,
            $email,
            $address,
            $TIN,
            $Service,
            $duration,
            $start_date,
            $end_date
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['swal'] = [
                'title' => 'Success!',
                'text' => 'Record inserted successfully!',
                'icon' => 'success'
            ];
        } else {
            $_SESSION['swal'] = [
                'title' => 'Error!',
                'text' => 'Insert failed: ' . mysqli_error($conn),
                'icon' => 'error'
            ];
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']); // refresh page safely
    exit;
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
    <link rel="stylesheet" type="text/css" href="../css/form.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body>
    
<div id="toggleSidebar">☰</div>
    <?php include('sidebar.php'); ?>

    <div class="main-content" id="mainContent">
        <button class="logout-btn" onclick="window.location.href='../../index.php'">
            <i class="fa fa-sign-out-alt"></i> Logout
        </button>
        <h1 class="user">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>

        <form method="POST" id="registrationForm">
            <h1>Register Form</h1><br>

            <label>Company Name</label>
            <input type="text" placeholder="Enter Company Name" name="company_name" required>

            <label>Personal Name</label>
            <input type="text" placeholder="Enter Full Name" name="personal_name" required>

            <label>Contact</label>
            <input type="text" placeholder="Enter Phone Number" name="contact" value="+251" required>

            <label>Email</label>
            <input type="email" placeholder="Enter Email" name="email">

            <label>Address</label>
            <input type="text" placeholder="Enter Company Address" name="adress" required>

            <label>TIN</label>
            <input type="number" placeholder="Enter TIN Number" name="tin">

            <label>Service Number</label>
            <input type="number" placeholder="Enter Service Number" name="service_number" required>

            <label>Duration (in days)</label>
            <input type="number" placeholder="Enter Duration like 30, 60 etc" name="duration" required>

            <label>Start Date</label>
            <input type="date" name="start_date" required>

            <button type="submit">Register</button> | <a href="import.php">Import</a>
        </form>
    </div>


<footer class="footer">
    <div class="footer-content">
        <p>© 2023 Cnet Package Service. All rights reserved.</p>
    </div>
</footer>

<script>
<?php
if (isset($_SESSION['swal'])) {
    echo "swal({
        title: '" . $_SESSION['swal']['title'] . "',
        text: '" . $_SESSION['swal']['text'] . "',
        icon: '" . $_SESSION['swal']['icon'] . "',
        timer: 3000,
        button: false
    });";
    unset($_SESSION['swal']); // clear after showing
}
?>
</script>
    <script src="../JS/base.js"></script>
</body>
</html>
