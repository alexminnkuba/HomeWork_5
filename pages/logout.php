<?php
session_start();
require_once 'functions.php';


if(isset($_SESSION['login'])) {
    echo $_SESSION['login'];
    unset($_SESSION['login']);
    session_unset();
    session_destroy();

    header("Location: /index.php?page=1");
    exit();
}

?>