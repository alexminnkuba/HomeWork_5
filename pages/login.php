 <?php
session_start();
require_once "functions.php";

$saved_login = $_SESSION['form_data']['login'] ?? '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
     $errors = [];
     $authErrors = authUser($_POST['login'], $_POST['password']);
    
    if(!empty($authUser)) {
        $errors = array_merge($errors, $authErrors);
    }

    $login = htmlentities($_POST['login']); 
    $password = htmlentities($_POST['password']);

    if(empty($errors)) {
        $file = file("users.txt", FILE_IGNORE_NEW_LINES);

        $userFound = false;
        $passwordCorrect = false;

        foreach ($file as $line) {
            $data = explode(":", $line);
            if($data[0] === $login) {
                $userFound = true;
                if(password_verify($password, $data[1])) {
                    $passwordCorrect = true;

                    $_SESSION['login'] = $login;
                    $_SESSION['message'] = "Привет, ".$_SESSION['login'].". Ты успешно вошел в систему!";
                                            
                    header("Location: index.php?page=1");
                    exit();
                } 
                    break;                
            } 
        }
         if (!$userFound) {
            $errors[] = "Пользователь не найден!";
        } elseif (!$passwordCorrect) {
            $errors[] = "Неверный пароль!";
        }
    }
    if(!empty($errors)) {
        $_SESSION['errors'] = $errors;
    }
}


?>

<h2>Вход</h2>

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
?>

<form method="POST">
    <label for="login">Имя пользователя</label>
    <input type="text" name="login" id="login" placeholder="Введите логин">
    <label for="password">пароль</label>
    <input type="password" name="password" id="password" placeholder="Введите пароль">
    <button type="submit" class="btn">Войти</button>
</form>