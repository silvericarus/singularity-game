<?php
function ls($dir)
{
    if (!is_dir($dir)) {
        return "Error: Directory not found!";
    }
    $files = scandir($dir);
    return implode("\n", array_diff($files, array('.', '..')));
}