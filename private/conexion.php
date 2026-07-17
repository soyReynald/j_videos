<?php
$server = "localhost";
$username = "root";
$password = "";
$db = "j_videos";

$conn = new mysqli($server, $username, $password, $db);
$_GLOBALS['info_conexion'] = "No conexion found";

if (!$conn->connect_error) {
    $_GLOBALS['info_conexion'] = "Connected succesfully";
    return $_GLOBALS['info_conexion'];
} else {
    die($conn->error);
}

// After it, with the return we make a redirection

// $conn->close();
