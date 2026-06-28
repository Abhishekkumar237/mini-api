<?php

header("Content-Type: application/json");

$name = $_GET["name"] ?? "Student";

$response = [
    "message" => "Hello, $name! Welcome to Mini API."
];

echo json_encode($response);

?>