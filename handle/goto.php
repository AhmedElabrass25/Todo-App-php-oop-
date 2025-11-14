<?php
require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";
if ($request->checkRequest($request->getRequest('id'))) {
    // select one
    $query = $conn->prepare("SELECT * FROM todos WHERE id = :id");
    $query->bindParam(':id', $request->getRequest('id'), PDO::PARAM_INT);
    $query->execute();
    if ($query->rowCount() == 1) {
        // update status
        $status = 'doing';
        $result = $conn->prepare("update todos set status = :status where id = :id");
        $result->bindParam(':status', $status, PDO::PARAM_STR);
        $result->bindParam(':id', $request->getRequest('id'), PDO::PARAM_INT);
        $result->execute();
        $request->redirect("../index.php");
    } else {
        $sess->setSession("error", "Data not found !");
        $request->redirect("../index.php");
    }
} else {
    $request->redirect("../index.php");
}
