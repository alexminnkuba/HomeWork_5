<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учебный сайт на PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Учебный сайт на PHP</h1>
        </header>
       <?php require_once 'menu.php'; ?>
        <main>
            <?php
                $page = $_GET['page'] ?? 1;
                $allowedPages = [1, 2, 3, 4, 5];
                $page = (int)$page;

                if(!in_array($page, $allowedPages)) {
                    $page = 1;
                }

                $pages = [
                    1 => 'pages/home.php',
                    2 => 'pages/upload.php',
                    3 => 'pages/gallery.php',
                    4 => 'pages/register.php',
                    5 => 'pages/login.php'
                ];

                require_once $pages[$page];
            ?>
        </main>
    </div>
</body>
</html>