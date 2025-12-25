<?php
$serverName = "sql209.infinityfree.com";
$username   = "if0_40263652";
$password   = "kIYwgeoR5H8m";
$database   = "if0_40263652_cnetdb";

// ✅ Connect to MySQL
$conn = mysqli_connect($serverName, $username, $password, $database);

// Check connection
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
} else {
    
}
?>
