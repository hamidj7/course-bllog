<?php
include "../../includes/layout/header.php";
$categories = $db->query("SELECT * FROM categories");
$invalidInputTitle = "";
$invalidInputAuthor = "";
$invalidInputImage = "";
$invalidInputBody = "";
if (isset($_POST['addPost'])) {

    if (empty(trim($_POST['title']))) {
        $invalidInputTitle = "عنوان مقاله نمیتواند خالی باشد";
    }
    if (empty(trim($_POST['author']))) {
        $invalidInputAuthor = "نویسنده مقاله نمیتواند خالی باشد";
    }
    if (empty(trim($_FILES['image']['name']))) {
        $invalidInputImage = "عکس مقاله نمیتواند خالی باشد";
    }
    if (empty(trim($_POST['body']))) {
        $invalidInputBody = "متن مقاله نمیتواند خالی باشد";
    }
    if (!empty(trim($_POST['title'])) && !empty(trim($_POST['author'])) && !empty(trim($_FILES['image']['name'])) && !empty(trim($_POST['body']))) {
        $title = $_POST['title'];
        $author = $_POST['author'];
        $body = $_POST['body'];
        $categoryId = $_POST['categoryId'];

        $nameImage =time(). "_" . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        if (move_uploaded_file($tmp,"../../../uploads/posts/$nameImage")) {
            $postInsert = $db->prepare("INSERT INTO posts (title,author,body,category_id,image) VALUES (:title,:author,:body,:categoryId,:image)");
            $postInsert->execute([
                'title' => $title,
                'author' => $author,
                'body' => $body,
                'categoryId' => $categoryId,
                'image' => $nameImage
            ]);
            header("Location:index.php");
            exit();
        }else{
            echo "error for upload";
        }
    }
 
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
                <h1 class="fs-3 fw-bold">ایجاد مقاله</h1>
            </div>

            <!-- Posts -->
            <div class="mt-4">
                <form method="POST" enctype="multipart/form-data" class="row g-4">
                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">عنوان مقاله</label>
                        <input type="text" class="form-control" name="title"/>
                        <div class="form-text text-danger fw-bold">
                        <?= $invalidInputTitle ?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">نویسنده مقاله</label>
                        <input type="text" class="form-control" name="author"/>
                        <div class="form-text text-danger fw-bold">
                        <?= $invalidInputAuthor ?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label class="form-label">دسته بندی مقاله</label>
                        <select class="form-select" name="categoryId">
                           <?php if($categories->rowCount() > 0): ?>
                           <?php foreach($categories as $category):?>
                           <option value="<?= $category['id'] ?>">
                           <?= $category['title'] ?>
                           </option>
                           
                           <?php endforeach?>
                           <?php endif?>
                           
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="formFile" class="form-label">تصویر مقاله</label>
                        <input class="form-control" type="file" name="image"/>
                        <div class="form-text text-danger fw-bold">
                        <?= $invalidInputImage ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="formFile" class="form-label">متن مقاله</label>
                        <textarea
                            class="form-control"
                            rows="6" name="body"></textarea>
                            <div class="form-text text-danger fw-bold">
                            <?= $invalidInputBody ?>
                            </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" name="addPost" class="btn btn-dark">
                            ایجاد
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