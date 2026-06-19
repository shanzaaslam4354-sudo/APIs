<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "api_db"
);

if(!$conn)
{
    die(json_encode([
        "status" => false,
        "message" => "Database Connection Failed"
    ]));
}
?>