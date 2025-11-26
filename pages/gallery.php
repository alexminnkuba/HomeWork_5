<h2>Галерея картинок</h2>
<form method="POST">
    <label for="ext">Показать изображения</label>
    <select name="ext" id="ext">
        <option value="">все</option>
        <option value="jpg">jpg</option>
        <option value="jpeg">jpeg</option>
        <option value="png">png</option>
        <option value="gif">gif</option>
        <option value="webp">webp</option>
    </select>
    <button type="submit" class="btn">Показать</button>
</form>

<?php
require_once 'functions.php';
displayGallery();
?>
