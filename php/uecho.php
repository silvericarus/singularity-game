<?php
function unix_echo($input)
{
    if (count($input) > 1) {
        $input = implode(" ", $input);
    }
    return $input;
}