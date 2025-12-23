<?php
include "dbConfig.php";
include "Core/Response.php";

use Core\Response;

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $response = array();

    $sql = 'SELECT * FROM users WHERE username=? AND password=?';
    $statement = $connection->prepare($sql);
    $statement->bind_param('ss', $username, $password);

    if ($statement->execute()) {
        $result = $statement->get_result();
        $row = $result->fetch_assoc();

        $connection->close();
        if ($row) {
            Response::json(200, true, 'Login Successful', $row);
        } else {
            Response::json(404, false, 'Invalid username or password.');
        }
    } else {
        $connection->close();
        Response::json(500, false, 'Something went wrong.', $connection->error);
    }
} else {
    $connection->close();
    Response::json(403, false, 'Bad request.');
}
