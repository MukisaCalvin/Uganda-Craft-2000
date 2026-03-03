<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";
$dbname     = "CONTENT";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    $db_error = "Connection failed";
} else {
    // Fetch comments from your 'comment' table
    $sql = "SELECT name, comment FROM comment ORDER BY id DESC LIMIT 3";
    $result = $conn->query($sql);
}
