<?php
function getDBConnection() {
    $db_server = "127.0.0.1";
    $db_user = "root";
    $db_password = "";
    $db_name = "task";

    $conn = mysqli_connect($db_server, $db_user, $db_password, $db_name);
    if (!$conn) {
        throw new Exception("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
}
?>