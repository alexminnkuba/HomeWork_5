<?
session_start();
require_once 'functions.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = registerUser($_POST['login'], $_POST['email'], $_POST['password'], $_POST['password_confirm']);

    if(empty($errors)) {
       $login = $_POST['login'];
        $password = $_POST['password'];
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $email = $_POST['email'];
        file_put_contents("../users.txt", "$login:$hash:$email\n", FILE_APPEND);
        
        $_SESSION['message'] = "Регистрация прошла успешно!";
        header('Location: ../index.php?page=4');
        exit();
    } else {
         $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = [
            'login' => $_POST['login'],
            'email' => $_POST['email']
        ];
         header('Location: ../index.php?page=4');
        exit();
    }

    
}
?>