<?php
$server = "localhost";
$username = "root";
$password = "";
$db = "j_videos";

$conn = new mysqli($server, $username, $password, $db);

if (!$conn->connect_error) {
    // echo "Connected succesfully";
    header("Location: /j_videos/index.html");
} else {
    die($conn->error);
}

$conn->close();
?>