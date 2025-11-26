<?php
session_start();
require_once 'functions.php';
redirectIfNotLoggedIn();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filename = fileUpload();

    header('Location: ' . $_SERVER['PHP_SELF'] . '?page=2');
    exit;
}
?>

<h2>Загрузить картинку</h2>
<?php 
if(isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div class="error">';
    echo '<ul>';
    foreach ($_SESSION['errors'] as $err) {
        echo "<li>$err</li>";
    }
    echo '</ul>';
    echo '</div>';
    unset($_SESSION['errors']);
}

if(isset($_SESSION['message'])) {
    echo "<div class='success'>{$_SESSION['message']}</div>";
    unset($_SESSION['message']);
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="myfile" accept="image/*" required>
    <button type="submit" class="btn">Загрузить</button>
</form>