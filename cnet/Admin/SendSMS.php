<?php
include '../connection/connection.php';  // ✅ adjust path if needed

if (!isset($_GET['id'])) {
    die("❌ No ID provided.");
}

$id = intval($_GET['id']);

// 🟡 1. Fetch contact number and name from DB
$sql = "SELECT personal, contact FROM register WHERE id = ?";
$params = array($id);
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false || !sqlsrv_has_rows($stmt)) {
    die("❌ Record not found.");
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$personal_name = $row['personal'];
$phone_number = $row['contact'];

// ✅ Format phone number (make sure it's 251xxxxxxxxx)
$phone_number = preg_replace('/\D/', '', $phone_number); // remove non-digits
if (strpos($phone_number, '251') !== 0) {
    // if it doesn't start with 251, add it
    $phone_number = '251' . ltrim($phone_number, '0');
}

// 🟡 2. Build the message
$message = "Hello $personal_name, your Cnet package has expired. Please renew as soon as possible.";

// 🟡 3. GeezSMS API credentials
$api_url = "https://api.geezsms.com/api/v1/sms/send";
$api_key = "YOUR_API_KEY";   // 👉 replace with your actual GeezSMS API key
$sender_id = "6569829"; // 👉 set your registered sender ID

// 🟡 4. Prepare data
$data = [
    "to" => $phone_number,
    "message" => $message,
    "sender_id" => $sender_id
];

// 🟡 5. cURL request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $api_key"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 🟡 6. Decode API response
$result = json_decode($response, true);

if ($http_code === 200 && isset($result['message_status']) && $result['message_status'] === 'success') {
    echo "
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    <script>
        swal({
            title: '✅ SMS Sent!',
            text: 'Message sent successfully to $personal_name ($phone_number)',
            icon: 'success',
            timer: 3000,
            buttons: false
        }).then(function(){
            window.location = 'extend.php';
        });
    </script>";
} else {
    $error = isset($result['message']) ? $result['message'] : 'Unknown error';
    echo "
    <script src='https://unpkg.com/sweetalert/dist/sweetalert.min.js'></script>
    <script>
        swal({
            title: '❌ Failed to Send',
            text: 'Error: $error',
            icon: 'error',
            timer: 4000,
            buttons: false
        }).then(function(){
            window.location = 'extend.php';
        });
    </script>";
}
?>
