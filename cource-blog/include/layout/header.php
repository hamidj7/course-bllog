<?php 
include "./include/db.php";
$query = "SELECT * FROM categories";
$categories = $db->query($query);
;
?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./assets/css/style.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9"
      crossorigin="anonymous"
    />
   <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css');
        
        body {
            font-family: 'Vazir', 'Tahoma', sans-serif;
        }
    </style>
    <title>Course Blog</title>
  </head>

  <body>
    <div class="container py-3">
      <!-- Header Section -->
   <header
                class="d-flex flex-column flex-md-row align-items-center pb-3 mb-4 border-bottom"
            >
                <a
                    href="index.php"
                    class="fs-4 fw-medium link-body-emphasis me-4 text-decoration-none"
                >
                خانه
                </a> 
                <a
                    href="./admin-panel/pages/auth/login.php"
                    class="fs-4 fw-medium link-body-emphasis me-4 text-decoration-none"
                >
              ورود ادمین
                </a>

                <nav class="d-inline-flex ms-4 mt-2 mt-md-0 me-md-auto">
                        <?php foreach ($categories as $category): ?>
                    <a
                        class="me-3 py-2 link-body-emphasis text-decoration-none <?= (isset($_GET['category'])) && $category['id'] == $_GET['category'] ? 'fw-bolder' : '' ?>"
                        href="index.php?category=<?= $category['id'] ?>"
                        > <?= $category['title'] ?> </a>
               <?php endforeach; ?>
                </nav>
            </header>