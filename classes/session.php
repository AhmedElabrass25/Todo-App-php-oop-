<?php

namespace seClasses;

class Session
{
    public function __construct()
    {
        session_start();
    }
    // set session
    public function setSession($key, $value)
    {
        $_SESSION[$key] = $value;
    }
    // get session
    public function getSession($key)
    {
        return $_SESSION[$key] ?? null;
    }
    // remove session
    public function removeSession($key)
    {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    // destroy session
    public function desstroySession()
    {
        session_destroy();
    }
}
