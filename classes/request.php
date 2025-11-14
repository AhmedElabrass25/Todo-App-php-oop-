<?php

namespace reClasses;

class Request
{
    // get Request
    public function getRequest($key)
    {
        if (isset($_GET[$key])) {
            return $_GET[$key];
        } else {
            echo "key not found !";
        }
    }
    // get Request
    public function postRequest($key)
    {
        if (isset($_POST[$key])) {
            return $_POST[$key];
        } else {
            echo "key not found !";
        }
    }
    // check if key exist
    public function checkRequest($key)
    {
        return isset($key);
    }
    // filter
    public function filter($key)
    {
        return trim(htmlspecialchars($key));
    }
    // redirect
    public function redirect($path)
    {
        header("location:$path");
        exit();
    }
}
