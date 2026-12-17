<?php
include "../../includes/layout/header.php";
if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $post = $db->prepare("SELECT * FROM posts WHERE id =:id");
    $post->execute(['id' => $postId]);
    $post = $post->fetch();
    $categories = $db->query("SELECT * FROM categories");
}
$invalidInputTitle = "";
$invalidInputAuthor = "";
$invalidInputBody = "";

if (isset($_POST['editPost'])) {
    if (empty(trim($_POST['title']))) {
        $invalidInputTitle = "عنوان مقاله نمیتواند خالی باشد";
    }
    if (empty(trim($_POST['author']))) {
        $invalidInputAuthor = "نویسنده مقاله نمیتواند خالی باشد";
    }
    if (empty(trim($_POST['body']))) {
        $invalidInputBody = "متن مقاله نمیتواند خالی باشد";
    }
    if (!empty(trim($_POST['title'])) && !empty(trim($_POST['author'])) && !empty(trim($_POST['body']))) {
        $title = $_POST['title'];
        $author = $_POST['author'];
        $body = $_POST['body'];
        $categoryId = $_POST['categoryId'];
        if (!empty($_FILES['image']['name'])) {
            $nameImage = time() . "_" . $_FILES['image']['name'];
            $tmp = $_FILES['image']['tmp_name'];
            if (move_uploaded_file($tmp, "../../../uploads/posts/$nameImage")) {
                $postUpdate = $db->prepare("UPDATE posts set title =:title,author =:author,body =:body,category_id=:categoryId,image=:image WHERE id=:id");
                $postUpdate->execute([
                    'title' => $title,
                    'author' => $author,
                    'body' => $body,
                    'categoryId' => $categoryId,
                    'image' => $nameImage,
                    'id' => $postId
                ]);
            } else {
                echo "error for upload";
            }
        } else {
            $postUpdate = $db->prepare("UPDATE posts SET title =:title, author=:author, category_id=:categoryId, body=:body WHERE id=:id");
            $postUpdate->execute(['title' => $title, 'author' => $author, 'categoryId' => $categoryId, 'body' => $body, 'id' => $postId]);
        }
        header("Location: index.php");
    }
}
?>


<div class="container-flu">
    <div class="row">
        <?php include "../../includes/layout/sidebar.php"  ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-5">
            <div
                class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="fs-3 fw-bold">ویرایش مقاله</h1>
            </div>

            <!-- Posts -->
            <div class="mt-4">
                <form class="row g-4" method="post" enctype="multipart/form-data">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">عنوان مقاله</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="<?= $post['title'] ?>" />
                        <div class="col">
                            <div class="form-text text-danger">
                                <?= $invalidInputTitle ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">نویسنده مقاله</label>
                        <input
                            type="text"
                            name="author"
                            class="form-control"
                            value="<?= $post['author'] ?>" />
                        <div class="col">
                            <div class="form-text text-danger">
                                <?= $invalidInputAuthor ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">دسته بندی مقاله</label>

                        <select class="form-select" name="categoryId">
                            <?php if ($categories->rowCount() > 0) : ?>
                                <?php foreach ($categories as $category): ?>
                                    <option <?= $category['id'] == $post['category_id'] ? 'selected' : '' ?>
                                        value="<?= $category['id'] ?>">
                                        <?= $category['title'] ?>
                                    </option>
                                <?php endforeach ?>
                            <?php endif ?>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="formFile" class="form-label">تصویر مقاله</label>
                        <input class="form-control" name="image" type="file" />
                    </div>

                    <div class="col-12">
                        <label for="formFile" class="form-label">متن مقاله</label>
                        <textarea class="form-control" name="body" rows="8">
                            <?= $post['body'] ?> </textarea>
                        <div class="col">
                            <div class="form-text text-danger">
                                <?= $invalidInputBody ?>
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-sm-6 col-md-4">
                        <img class="rounded" src="../../../uploads/posts/<?= $post['image'] ?>" width="350" />
                    </div>

                    <div class="col-12">
                        <button type="submit" name="editPost" class="btn btn-dark">
                            ویرایش
                        </button>
                    </div>
                </form>
            </div>
        </main>

    </div>
</div>

<?php
include "../../includes/layout/footer.php";
?>