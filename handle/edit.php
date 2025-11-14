<?php
require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";
if ($request->checkRequest($request->postRequest('submit')) && $request->checkRequest($request->getRequest('id'))) {
    $id = $request->getRequest('id');
    $query = $conn->prepare("SELECT * FROM todos WHERE id = :id");
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $todo = $query->fetch(PDO::FETCH_ASSOC);
    $title = $request->filter($request->postRequest('title'));
    $status = 'all';
    // validation
    if (empty($title)) {
        $sess->setSession("error", "Title is required !");
        $request->redirect("../edit.php");
    } else if (strlen($title) < 3) {
        $sess->setSession("error", "Title length should be greather than 3 !");
        $request->redirect("../edit.php");
    }
    $result = $conn->prepare("update todos set title = :title where id = :id");
    $result->bindParam(':id', $id, PDO::PARAM_INT);
    $result->bindParam(':title', $title, PDO::PARAM_STR);
    $result->execute();
    if ($result) {
        $sess->setSession("success", "Data updated successfully !");
        $request->redirect("../index.php");
    }
} else {
    $request->redirect("../edit.php");
    $sess->setSession("error", "Failed inserted data !");
}
