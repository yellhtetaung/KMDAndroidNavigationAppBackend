<?php

include 'dbConfig.php';
include 'Core/Response.php';

use Core\Response;

if (isset($_POST['activityId'])) {
    $activityId = $_POST['activityId'];

    $sql = "DELETE FROM activity WHERE id = ?";
    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $activityId);

    if ($statement->execute()) {
        $connection->close();
        Response::json(200, true, "Activity deleted successfully.");
    } else {
        $connection->close();
        Response::json(500, false, "Unable to delete activity.", $connection->error);
    }
} else {
    $connection->close();
    Response::json(403, false, "Bad request.");
}
