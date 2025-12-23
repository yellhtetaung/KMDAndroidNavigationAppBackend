<?php

use Core\Response;

$host = "localhost";
$user = "root";
$password = "Yehtetaung@2481998";
$connection = new mysqli($host, $user, $password);

if ($connection) {
    echo "Connection successful." . "<br/>";
    $sql = "CREATE DATABASE IF NOT EXISTS testmb";

    if ($connection->query($sql)) {
        $connection->close();
        Response::json(200, true, "Database created successfully.");
    } else {
        $connection->close();
        Response::json(500, false, "Database Error: " . $connection->error);
    }
} else {
    $connection->close();
    Response::json(403, false, "Something went wrong.");
}
