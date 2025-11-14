<?php
require_once 'inc/header.php';
require_once("./App.php");
if ($request->checkRequest($request->getRequest('id'))) {
    $id = $request->getRequest('id');
    $query = $conn->prepare("SELECT * FROM todos WHERE id = :id");
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $todo = $query->fetch(PDO::FETCH_ASSOC);
    // i want put the title in the textarea
    $title = $todo['title'];
} else {
    $request->redirect("./index.php");
    exit();
}
?>

<body class="container w-50 mt-5">
    <form action="handle/edit.php?id=<?= $id; ?>" method="post">
        <textarea type="text" class="form-control" name="title" id="" placeholder="Enter your note here"><?= $todo['title'] ?></textarea>
        <div class="text-center">
            <button type="submit" name="submit" class="form-control text-white bg-info mt-3 ">Update</button>
        </div>
    </form>
</body>

</html>