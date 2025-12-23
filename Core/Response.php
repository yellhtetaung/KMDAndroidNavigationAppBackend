<?php

namespace Core;

class Response
{
    public static function json($statusCode, $success, $message = "", $data = null)
    {
        echo json_encode(array(
            "statusCode" => $statusCode,
            "success" => $success,
            "message" => $message,
            "data" => $data
        ));
    }
}
