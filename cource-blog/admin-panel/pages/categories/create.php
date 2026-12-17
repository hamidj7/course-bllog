<?php 
include "../../includes/layout/header.php";
$invalidInputTitle = "";
if (isset($_POST['addCategory'])) {
    if (empty(trim($_POST['title']))) {
        $invalidInputTitle = "عنوان دسته بندی را وارد کنید";
    }
    else{
        $title = $_POST['title'];
        $categoryInsert = $db->prepare("INSERT INTO categories (title) VALUES (:title)");
        $categoryInsert->execute(['title'=> $title]);
        header("Location: index.php");
        exit();
    }
}


?>

<div class="container-fluid">
<div class="row">
<?php include "../../includes/layout/sidebar.php" ?>

 <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div
                        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
                    >
                        <h1 class="fs-3 fw-bold">ایجاد دسته بندی</h1>
                    </div>

                    <!-- Posts -->
                    <div class="mt-4">
                        <form class="row g-4" method="post">
                            <div class="col-12 col-sm-6 col-md-4">
                                <label class="form-label">عنوان دسته بندی</label>
                                <input type="text" name="title" class="form-control"
                                 value="" />
                                 <div class="form-text text-danger">
                                 <?= $invalidInputTitle ?>
                                 </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" name="addCategory" class="btn btn-dark">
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