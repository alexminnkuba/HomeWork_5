<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['login']);
}

function redirectIfNotLoggedIn() {
    if(!isLoggedIn()) {
        header("Location: /index.php?page=5");
        exit();
    }
}

function registerUser($login, $email, $password, $password_confirm): array {
    $errors = [];

    $login = trim(htmlentities($login));
    $password = trim(htmlentities($password));
    $password_confirm = trim(htmlentities($password_confirm));
    $email = trim(htmlentities($email));

    $errors = validate($login, $password, $password_confirm, $email);
    return $errors;
}

function validate($login, $password, $password_confirm, $email): array {
    $errors = [];
    if(empty($login) || empty($email) || empty($password) || empty($password_confirm)) {
        $errors[] = "Все поля должны быть заполнены!";
    } 

    if (len($login) < 3 || len($login) > 15) {
        $errors[] = "Длина имени пользователя должна быть не менее 3 и не более 15 символов!";
    } 

    if (!filter_var($email, FILTER_VALIDATE_EMAIL )) {
        $errors[] = "Введите корректный email адрес!";
    } 
    
    if (len($password) < 5 || len($password) > 30) {
        $errors[] = "Длина пароля должна быть не менее 5 и не более 30 символов!";
    } 
    
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $errors[] = "Пароль должен содержать заглавные и строчные латинские буквы, цифры и специальные символы!";
    }

    if($password != $password_confirm) {
        $errors[] = "Пароли не совпадают!";
    }

    return $errors;
}

function authUser($login, $password) {
    $errors = [];
    $login = trim(htmlentities($login));
    $password = trim(htmlentities($password));

    $errors = authValidate($login, $password);

    return $errors;
}

function authValidate($login, $password): array {
    $errors = [];

    if(empty($login) || empty($password)) {
         $errors[] = "Все поля должны быть заполнены!";
    }

    if(len($login) < 3 || len($login) > 15) {
        $errors[] = "Длина имени пользователя должна быть не менее 3 и не более 15 символов!";
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $errors[] = "Пароль должен содержать заглавные и строчные латинские буквы, цифры и специальные символы!";
    }

    return $errors;
}

function displayGallery($path = "images/") {
    $images = [];

    if(isset($_POST['ext']) && !empty($_POST['ext'])) {
        $ext = strtolower($_POST['ext']);
        $images = glob($path."*".$ext);
    } else {
        $images = glob($path."*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}", GLOB_BRACE);
    }

    usort($images, function($a, $b) {
        return filemtime($b) - fileatime($a);
    });

    if(empty($images)) {
        echo '<p>Пока нет ни одного изображения</p>';
        echo '<p><a href="index.php?page=2" class="btn">Загрузить изображение</a></p>';
    } else {
        echo '<div class="gallery">';
        foreach ($images as $img) {
            $filename = basename($img);
            echo "<a href='$img' target='_blank'>";
            echo "<img src='$img' alt='$filename' title='Нажми, чтобы увеличить'>";
            echo '</a>';          
        }
        echo "</div>";
        echo '<p>Всего изображений: <strong>'.count($images).'</strong></p>';
    }
}

function fileUpload() {
    if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['myfile'])) {
        return null;
    }

    if($_FILES['myfile']['error'] !== 0) {
        $_SESSION['errors'][] = "Ошибка загрузки файла: " . $_FILES['myfile']['error'];
        return false;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $filename = $_FILES['myfile']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)) {
        $_SESSION['errors'][] =  "Разрешены только картинки в форматах: jpg, png, gif, webp";
    }

    if($_FILES['myfile']['size'] > 5 * 1024 * 1024) {
        $_SESSION['errors'][] =  "Файл слишком большой (максимум 5МБ)";
        return false;
    }

    $newName = uniqid().'.'.$ext;
    if(move_uploaded_file($_FILES['myfile']['tmp_name'], "images/".$newName)) {
        $_SESSION['message'] = "Картинка успешно загружена!";
        return $newName;
    } else {
        $_SESSION['errors'][] = "Ошибка при сохранении файла";
        return false;
    }
}

function len(string $str) {
    return mb_strlen($str,);
}
?>