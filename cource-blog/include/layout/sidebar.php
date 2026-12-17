<?php
$query = "SELECT * FROM categories";
$categories = $db->query($query);
?>

<!-- sidebar section -->
<div class="col-lg-4">
    <!-- Sesrch Section -->
    <div class="card">
        <div class="card-body">
            <p class="fw-bold fs-6">جستجو در وبلاگ</p>
            <form action="search.php" method="GET">
                <div class="input-group mb-3">
                    <input
                        type="text"
                        class="form-control"
                        name="search"
                        placeholder="جستجو ..." />
                    <button
                        class="btn btn-secondary"
                        type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="card mt-4">
        <div class="fw-bold fs-6 card-header">دسته بندی ها</div>
        <ul class="list-group list-group-flush p-0">
            <?php if($categories->rowCount() > 0): ?>
            <?php  foreach($categories as $category): ?>
            <li class="list-group-item">
                <a
                    class="link-body-emphasis text-decoration-none"
                    href="index.php?category=<?=$category['id']?>"
                    > <?= $category['title'] ?> </a>
            </li>
      <?php endforeach ?>
      <?php endif?>
        </ul>
    </div>

    <!-- Subscribue Section -->
 
    <div class="card mt-4">
        <div class="card-body">
            <p class="fw-bold fs-6">عضویت در خبرنامه</p>
   <?php 
    $invalidInputEmail = '';
    $invalidInputName = '';
    $message = '';
    if (isset($_POST['subscribe'])) {
        if (empty($_POST['name'])) {
            $invalidInputName = "نام را وارد کنید";
        }elseif(empty($_POST['email'])){
            $invalidInputEmail = "نام را وارد کنید";
        }else{
            $name = $_POST['name'];
            $email = $_POST['email'];
            $queryInsertSubscribers = $db->prepare("INSERT INTO subscribers(name,email) VALUES (:name,:email)");
            $queryInsertSubscribers->execute([
                'name' => $name,
                'email' => $email
            ]);
            $message = "با موفقیت ثبت شد";
        }
    }
    ?>
    <div class="text-success fw-bold"><?=$message?></div>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">نام</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control" />
                        <div class="form-text text-danger fw-bold">
                        <?= $invalidInputName?>
                        </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">ایمیل</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control" />
                        <div class="form-text text-danger fw-bold">
                        <?=$invalidInputEmail ?>
                        </div>
                </div>
                <div class="d-grid gap-2">
                    <button
                        type="submit"
                        class="btn btn-secondary"
                        name="subscribe"
                        >
                        ارسال
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- About Section -->
    <div class="card mt-4">
        <div class="card-body">
            <p class="fw-bold fs-6">درباره ما</p>
            <p class="text-justify">
                لورم ایپسوم متن ساختگی با تولید سادگی
                نامفهوم از صنعت چاپ و با استفاده از
                طراحان گرافیک است. چاپگرها و متون بلکه
                روزنامه و مجله در ستون و سطرآنچنان که
                لازم است و برای شرایط فعلی تکنولوژی مورد
                نیاز و کاربردهای متنوع با هدف بهبود
                ابزارهای کاربردی می باشد.
            </p>
        </div>
    </div>
</div>

