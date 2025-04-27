<?php
require_once "generate_names.php";
require_once "classes/folder.php";

$localhost = __DIR__ . "/../.lambda-mesh/localhost";

for ($i = 0; $i < 3; $i++) {
    $name = generate_name();
    $path = $localhost . "/" . $name;
    $folder = new Folder($name, $path);
    $folder->setPermissions(["read", "write"]);
    $folder->create();
}