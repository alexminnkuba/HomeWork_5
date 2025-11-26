<?php
session_start();
require_once "functions.php";

$saved_login = $_SESSION['form_data']['login'] ?? '';
$saved_email = $_SESSION['form_data']['email'] ?? '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = registerUser($_POST['login'], $_POST['email'], $_POST['password'], $_POST['password_confirm']);

    if(empty($errors)) {
       $login = htmlentities($_POST['login']);
        $email = htmlentities($_POST['email']);

        $users = file("users.txt", FILE_IGNORE_NEW_LINES);
        $userExists = false;
        foreach ($users as $line) {
            $data = explode(":", $line);
            if($data[0] === $login || $data[2] === $email) {
                $userExists = true;
                break;
            }
        }
        if(!$userExists) {
            $password = $_POST['password'];
            $hash = password_hash($password, PASSWORD_DEFAULT);
             file_put_contents("users.txt", "$login:$hash:$email\n", FILE_APPEND);     
        $_SESSION['message'] = "Регистрация прошла успешно!";
         unset($_SESSION['form_data']);
        $saved_login = '';
        $saved_email = '';
         header('Location: ' . $_SERVER['PHP_SELF'] . '?page=4');
        exit();
        }  else {
        $_SESSION['errors'] = ["Пользователь с таким логином или email уже существует"];
        }     
        
    } else {
         $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = [
            'login' => $_POST['login'],
            'email' => $_POST['email']
        ];

        $saved_login = $_POST['login'];
        $saved_email = $_POST['email'];
    }   
}

?>

<h2>Регистрация пользователя</h2>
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
<form method="POST" action="">
    <label for="login">Имя пользователя</label>
    <input type="text" name="login" id="login" placeholder="Введите логин (минимум 3 символа)" value="<?= isset($_POST['login']) ? htmlentities($saved_login) : '' ?>" required>
    <label for="email">Email</label>
    <input type="email" name="email" id="email" placeholder="Email" value="<?= isset($_POST['email']) ? htmlspecialchars($saved_email) : '' ?>" required>
    <label for="password">Пароль</label>
    <input type="password" name="password" id="password" placeholder="Пароль (минимум 5 символов)" required>
    <label for="password_confirm">Потвердите пароль</label>
    <input type="password" name="password_confirm" id="password_confirm" placeholder="Повторите пароль" required>
    <button type="submit" class="btn">Зарегистрироваться</button>
</form>

<p>
    Уже есть аккаунт? <a href="index.php?page=5">Войти</a>
</p>