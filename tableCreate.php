<?php
include "dbConfig.php";
include "Core/Response.php";

use Core\Response;

$sql = "CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(255) NOT NULL,
    lastName VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    remark VARCHAR(255) NULL
)";


if ($connection->query($sql)) {
    $connection->close();
    Response::json(200, true, 'User table created successfully.');
} else {
    $connection->close();
    Response::json(400, false, 'Error creating table: ' . $connection->error);
}
