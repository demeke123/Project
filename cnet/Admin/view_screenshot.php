<?php
include '../connection/connection.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo "Missing ID";
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT Screenshot FROM network_status WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $imgData);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (empty($imgData)) {
    http_response_code(404);
    echo "No image available";
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_buffer($finfo, $imgData);
finfo_close($finfo);

if (!$mime) $mime = 'image/jpeg';

header("Content-Type: $mime");
echo $imgData;
exit;
?>
