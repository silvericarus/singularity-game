<?php
require_once 'ls.php';
function parser()
{
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cli-input"])) {
        $command = isset($_POST["cli-input"]) ? trim($_POST["cli-input"]) : 'Command unknown';

        $response = [
            "status" => "success",
            "message" => "$command"
        ];

        return json_encode($response);
    } else {
        return json_encode([
            "status" => "error",
            "message" => "Command not found."
        ]);
    }
}