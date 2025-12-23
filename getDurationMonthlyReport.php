<?php

include 'dbConfig.php';
include 'Core/Response.php';

use Core\Response;

$_POST['userId'] = 1;

if (isset($_POST['userId'])) {
    $userId = $_POST['userId'];

    $sql = "SELECT sum(duration) as totalDuration, month FROM activity WHERE userId = ? GROUP BY month";
    $statement = $connection->prepare($sql);
    $statement->bind_param("i", $userId);
    if ($statement->execute()) {
        $result = $statement->get_result();
        $record = [];
        $flag = false;

        while ($row = $result->fetch_assoc()) {
            $record[] = $row;
            $flag = true;
        }

        $connection->close();
        if ($flag) {
            Response::json(200, true, "Activity list", $record);
        } else {
            Response::json(404, false, "No activity found.");
        }
    } else {
        $connection->close();
        Response::json(500, false, "Unable to fetch activity list.", $connection->error);
    }
} else {
    $connection->close();
    Response::json(403, false, "Bad request.");
}
