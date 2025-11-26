 <nav>
        <a href="index.php?page=1" <?= (!isset($_GET['page']) || $_GET['page'] == 1 ? 'class="active"' : '') ?>>Главная</a>
        <a href="index.php?page=2" <?= (isset($_GET['page']) && $_GET['page'] == 2 ? 'class="active"' : '') ?>>Загрузить</a>
        <a href="index.php?page=3" <?= (isset($_GET['page']) && $_GET['page'] == 3 ? 'class="active"' : '') ?>>Галерея</a>
        <a href="index.php?page=4" <?= (isset($_GET['page']) && $_GET['page'] == 4 ? 'class="active"' : '') ?>>Регистрация</a>
        <?php if(!isset($_SESSION['login'])): ?>
             <a href="index.php?page=5" <?= (isset($_GET['page']) && $_GET['page'] == 5 ? 'class="active"' : '') ?>>Войти</a>
        <?php endif; ?>
           <?php if(isset($_SESSION['login'])): ?>
                <a href="pages/logout.php" class="btn-logout" >Выйти</a>
                <?php endif; ?>
        </nav>