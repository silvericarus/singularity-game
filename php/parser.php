<?php
require_once 'ls.php';
function parser()
{
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        echo ("esto es " . $_POST['cli-input']);
        // $input = trim($_POST['cli-input']);
        // if (empty($input)) {
        //     return 'Please enter a command';
        // } else {
        //     $input = explode(' ', $input);
        //     $input = array_map('trim', $input);
        //     if ($input[0] === 'ls') {
        //         $dir = isset($input[1]) ? $input[1] : '.'; // Default to current dir if not specified
        //         echo ls($dir);
        //     } else {
        //         return 'Command not found';
        //     }
        // }
    }
}