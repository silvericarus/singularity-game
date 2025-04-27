<?php
class Folder
{
    private $name;
    private $path;
    private $type;
    private $permissions;

    public function __construct($name, $path)
    {
        $this->name = $name;
        $this->path = $path;
        $this->type = "folder";
        $this->permissions = [];
    }

    public function getName()
    {
        return $this->name;
    }

    public function getPath()
    {
        return $this->path;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getPermissions()
    {
        return $this->permissions;
    }

    public function setPermissions($permissions)
    {
        $this->permissions = $permissions;
    }

    public function addPermission($permission)
    {
        $this->permissions[] = $permission;
    }

    public function removePermission($permission)
    {
        $this->permissions = array_diff($this->permissions, [$permission]);
    }

    public function __toString()
    {
        return $this->name;
    }

    public function create()
    {
        if (!file_exists($this->path)) {
            mkdir($this->path, 0777, true);
        }
    }
}