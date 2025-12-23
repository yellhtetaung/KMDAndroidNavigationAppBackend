<?php

include 'dbConfig.php';
include 'Core/Response.php';

use Core\Response;

if (isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remark = $_POST['remark'] ?? '';

    $sql = 'SELECT * FROM users WHERE username = ?';
    $checkuserstatement = $connection->prepare($sql);
    $checkuserstatement->bind_param('s', $username);
    $checkuserstatement->execute();
    $checkuserstatement->store_result();
    // echo 'Number of row: ' . $checkuserstatement->num_rows() . '<br/>';

    if ($checkuserstatement->num_rows()) {
        $connection->close();
        Response::json(409, false, 'Username already exists.');
    } else {
        $sql = "INSERT INTO users(firstName, lastName, username, email, password, remark) VALUES (?,?,?,?,?,?)";
        $statement = $connection->prepare($sql);
        $statement->bind_param("ssssss", $firstName, $lastName, $username, $email, $password, $remark);

        if ($statement->execute()) {
            $connection->close();
            Response::json(200, true, 'Register successfully.');
        } else {
            $connection->close();
            Response::json(500, false, 'Unable to create user.', $connection->error);
        }
    }
} else {
    $connection->close();
    Response::json(400, false, 'Bad request.');
}
