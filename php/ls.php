<?php
function ls($input)
{
    if (count($input) > 1) {
        $input = implode(" ", $input);
    }

    if (!is_dir("../.lambda-mesh/" . $input[0]) || strcmp($input[0], "..") == 0) {
        return "Error: Directory not found!";
    }
    $files = scandir("../.lambda-mesh/" . $input[0]);

    $files = implode("<br>", array_diff($files, array('.', '..')));
    $files = str_pad($files, strlen($files) + 4, "<br>", STR_PAD_LEFT);
    return $files;
}