<?php
require_once 'ls.php';
require_once 'echo.php';

// Captura el parámetro GET
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["cli-input"])) {
    $input = $_GET["cli-input"];
    
    $input = trim($input);
    $input = explode(" ", $input);
    if (count($input) > 1) {
        $command = $input[0];
        $args = array_slice($input, 1);
    } else {
        $command = $input[0];
        $args = [];
    }

    switch ($command) {
        case "ls":
            $response = ls($args);
            break;
        case "echo":
            $response = unix_echo($args);
            break;
        case "":
            $response = "Please enter a command.";
            break;
    }

    echo json_encode($response);
}