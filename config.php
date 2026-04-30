<?php
function db_connect() {
    $conn = new mysqli("localhost", "root", "", "sweet_treats_bakery");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>