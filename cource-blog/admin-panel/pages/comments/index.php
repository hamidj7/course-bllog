<?php
include "../../includes/layout/header.php";
$comments = $db->query("SELECT * FROM comments");
if (isset($_GET['action']) && isset($_GET['id'])) {
    $commentId = $_GET['id'];
    $action = $_GET['action'];
    if ($action == 'delete') {
        $query = $db->prepare("DELETE FROM comments WHERE id =:id");
    }else{
        $query = $db->prepare("UPDATE comments set status = 1 WHERE id =:id");
    }
    $query->execute([
        'id' => $commentId
    ]);
    header('Location: index.php');
    exit();
}
?>


<div class="container-fluid">
    <div class="row">
        <?php
        include "../../includes/layout/sidebar.php";
        ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="fs-3 fw-bold">کامنت ها</h1>
            </div>

            <!-- Comments -->
            <div class="mt-4">
            <?php  if($comments->rowCount() > 0 ):  ?>
                <div class="table-responsive small">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>نام</th>
                                <th>متن کامنت</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach($comments as $comment): ?>>
                            <tr>
                                <th> <?= $comment['id'] ?> </th>
                                <td> <?= $comment['name'] ?> </td>
                                <td>
                                   <?= $comment['comment'] ?>
                                </td>
                                <td>
                                <?php if($comment['status']): ?>
                                    <a
                                        href="#"
                                        class="btn btn-sm btn-outline-dark disabled">تایید شده</a>
                                        <?php else: ?>
                                        <a href="index.php?action=approve&id=<?=$comment['id']?>"
                                        class="btn btn-sm btn-outline-info"
                                        >در انتظار تایید</a>
                                        <?php endif?>

                                    <a
                                        href="index.php?action=delete&id=<?=$comment['id']?>"
                                        class="btn btn-sm btn-outline-danger">حذف</a>
                                </td>
                            </tr>
                                <?php endforeach?>
                           
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="col">
                <div class="alert alert-danger">
                کامنتی برای نمایش وجود ندارد
                </div>
                </div>
                <?php endif?>
            </div>
        </main>

    </div>
</div>



<?php
include "../../includes/layout/footer.php";
?>