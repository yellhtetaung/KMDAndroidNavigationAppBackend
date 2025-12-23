<?php

include 'dbConfig.php';
include 'Core/Response.php';

use Core\Response;

if (
    isset($_POST['id']) &&
    isset($_POST['type']) &&
    isset($_POST['entryDate']) &&
    isset($_POST['day']) &&
    isset($_POST['month']) &&
    isset($_POST['year']) &&
    isset($_POST['time']) &&
    isset($_POST['duration']) &&
    isset($_POST['distance']) &&
    isset($_POST['weight']) &&
    isset($_POST['place']) &&
    isset($_POST['remark']) &&
    isset($_POST['userId'])
) {
    $id = $_POST['id'];
    $type = $_POST['type'];
    $entryDate = $_POST['entryDate'];
    $day = $_POST['day'];
    $month = $_POST['month'];
    $year = $_POST['year'];
    $time = $_POST['time'];
    $duration = $_POST['duration'];
    $distance = $_POST['distance'];
    $weight = $_POST['weight'];
    $place = $_POST['place'];
    $remark = $_POST['remark'];
    $userId = $_POST['userId'];

    $sql = "UPDATE activity SET type=?, entryDate=?, day=?, month=?, year=?, time=?, duration=?, distance=?, weight=?, place=?, remark=?, userId=? WHERE id=?";
    $statement = $connection->prepare($sql);
    $statement->bind_param('ssiiissddssii', $type, $entryDate, $day, $month, $year, $time, $duration, $distance, $weight, $place, $remark, $userId, $id);

    if ($statement->execute()) {
        $connection->close();
        Response::json(200, true, "The activity updated successfully.");
    } else {
        $connection->close();
        Response::json(500, false, "Unable to update the activity.", $connection->error);
    }
} else {
    $connection->close();
    Response::json(403, false, "Bad request.");
}
