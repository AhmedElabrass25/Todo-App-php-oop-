<?php
$host = "localhost";
$user = "root";
$port = 3306;
$pass = "";
$db = "todo_oop";
$conn = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
if (!$conn) {
    echo "The connection to db failed !";
}
// CRUD OPERATION
// 1-READ ALL   
