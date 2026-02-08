<?php

class Config
{
    private $vars;
    private static $instance;

    private function __construct()
    {
        $this->vars = array();
    }

    public function set($name, $value)
    {
        $this->vars[$name] = $value;
    }

    public function get($name)
    {
        return $this->vars[$name] ?? null;
    }

    public static function singleton()
    {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }
}

?>