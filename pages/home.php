<h2>Добро пожаловать на наш учебный сайт PHP!</h2>

<?php
session_start();

if(isset($_SESSION['message'])) {
    echo "<div class='success'>{$_SESSION['message']}</div>";
    unset($_SESSION['message']);
}
?>
