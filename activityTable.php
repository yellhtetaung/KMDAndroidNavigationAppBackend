<?php
include "dbConfig.php";
include "Core/Response.php";

use Core\Response;

$sql = "CREATE TABLE IF NOT EXISTS activity(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    type TEXT NOT NULL,
    entryDate TEXT NOT NULL,
    day INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    time TEXT NOT NULL,
    duration TEXT NOT NULL,
    distance TEXT NOT NULL,
    weight TEXT NULL,
    place TEXT NULL,
    remark TEXT NULL,
    userId INT NOT NULL,
    FOREIGN KEY (userId) REFERENCES users(id)
)";

if ($connection->query($sql)) {
    $connection->close();
    Response::json(200, true, 'Activity table created successfully');
} else {
    $connection->close();
    Response::json(500, true, 'Unable to create activity');
}
