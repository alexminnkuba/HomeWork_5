<h2>Регистрация</h2>

<?php
if(isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div class="errors">';
    echo '<ul>';
    foreach ($_SESSION['errors'] as $err) {
        echo "<li>$err</li>";
    }
    echo '</ul>';
    echo '</div>';
    unset($_SESSION['errors']);
}

if(isset($_SESSION['message'])) {
    echo "<div class='success'><p>{$_SESSION['message']}</p></div>";
    unset($_SESSION['message']);
}

?>

<form method="POST" action="pages/registration.php">
    <input type="text" name="login" placeholder="Введите логин (минимум 3 символа)" value="<?= isset($_POST['login']) ? htmlentities($_POST['login']) : '' ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
    <input type="password" name="password" placeholder="Пароль (минимум 5 символов)" required>
    <input type="password" name="password_confirm" placeholder="Повторите пароль" required>
    <button type="submit" class="btn">Зарегистрироваться</button>
</form>

<p>
    Уже есть аккаунт? <a href="index.php?page=5">Войти</a>
</p>