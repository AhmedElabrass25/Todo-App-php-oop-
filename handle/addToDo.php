<?php
require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";
if ($request->checkRequest($request->postRequest('submit'))) {
    $title = $request->filter($request->postRequest('title'));
    $status = 'all';
    // validation
    if (empty($title)) {
        $sess->setSession("error", "Title is required !");
        $request->redirect("../index.php");
    } else if (strlen($title) < 3) {
        $sess->setSession("error", "Title length should be greather than 3 !");
        $request->redirect("../index.php");
    }
    $result = $conn->prepare("insert into todos (`title`) values (:title)");
    $result->bindParam(':title', $title, PDO::PARAM_STR);
    $result->execute();
    if ($result) {
        $sess->setSession("success", "Data inserted successfully !");
        $request->redirect("../index.php");
    } else {
        $sess->setSession("error", "Failed inserted data !");
    }
} else {
    $request->redirect("../index.php");
}
