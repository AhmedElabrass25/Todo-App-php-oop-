<?php
require_once 'inc/header.php';
require_once("./App.php");


$error = $sess->getSession("error");
$sess->removeSession("error");
$success = $sess->getSession("success");
$sess->removeSession("success");
// =========read all todos====
function getTodosByStatus($conn, $status)
{
    $stmt = $conn->prepare("SELECT * FROM todos WHERE status = :status ORDER BY id DESC");
    $stmt->execute([':status' => $status]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$allTodos = getTodosByStatus($conn, 'all');
$allDoingTodos = getTodosByStatus($conn, 'doing');
$allDoneTodos = getTodosByStatus($conn, 'done');

?>

<body>

    <div class="container my-3 ">
        <div class="row d-flex justify-content-center">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <div class="container mb-5 d-flex justify-content-center mt-5">
                <div class="col-md-4">
                    <form action="handle/addToDo.php" method="post">
                        <textarea type="text" class="form-control" rows="3" name="title" id="" placeholder="Enter your note here"></textarea>
                        <div class="text-center">
                            <button type="submit" name="submit" class="form-control text-white bg-info mt-3 ">Add To Do</button>
                        </div>
                    </form>
                </div>
            </div>


        </div>
        <div class="row d-flex justify-content-between">
            <!-- all -->
            <div class="col-md-3 ">
                <h4 class="text-white text-center">All Notes</h4>
                <div class="m-2  py-3">
                    <div class="show-to-do">
                        <?php if (count($allTodos) > 0): ?>
                            <?php foreach ($allTodos as $todo): ?>
                                <div class="alert alert-info p-2">
                                    <h4 class="text-capitalize"><?= $todo["title"]; ?></h4>
                                    <h5> <?= $todo["created_at"]; ?></h5>
                                    <div class="d-flex justify-content-between mt-3">
                                        <a href="edit.php?id=<?= $todo["id"]; ?>" class="btn btn-warning p-1 text-white">Edit</a>
                                        <a href="handle/goto.php?id=<?= $todo["id"]; ?>" class="btn btn-info p-1 text-white">Doing</a>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="item">
                                <div class="alert-info text-center p-2">
                                    empty to do
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- doing -->
            <div class="col-md-3 ">

                <h4 class="text-white text-center">Doing</h4>


                <div class="m-2 py-3">
                    <div class="show-to-do">


                        <?php if (count($allDoingTodos) > 0): ?>
                            <?php foreach ($allDoingTodos as $todo): ?>
                                <div class="alert alert-info p-2">
                                    <h4 class="text-capitalize"><?= $todo["title"]; ?></h4>
                                    <h5> <?= $todo["created_at"]; ?></h5>
                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="handle/done.php?id=<?= $todo["id"]; ?>" class="btn btn-success p-1 text-white">Done</a>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="item">
                                <div class="alert-info text-center p-2">
                                    empty to do
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <!-- done -->
            <div class="col-md-3">
                <h4 class="text-white text-center">Done</h4>

                <div class="m-2 py-3">
                    <div class="show-to-do">

                        <?php if (count($allDoneTodos) > 0): ?>
                            <?php foreach ($allDoneTodos as $todo): ?>
                                <div class="alert alert-info p-2">
                                    <h4 class="text-capitalize"><?= $todo["title"]; ?></h4>
                                    <h5> <?= $todo["created_at"]; ?></h5>
                                    <div class="d-flex justify-content-end mt-3">
                                        <a href="handle/delete.php?id=<?= $todo["id"]; ?>" class="btn btn-danger p-1 text-white">Delete</a>

                                    </div>

                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="item">
                                <div class="alert-info text-center p-2">
                                    empty to do
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>