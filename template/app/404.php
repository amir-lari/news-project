<?php

$db = new \database\DataBase();
$setting = $db->select("SELECT * FROM websetting")->fetch();
$menus = $db->select("SELECT * FROM menus WHERE parent_id IS NULL")->fetchAll();

require_once BASE_PATH . '/template/app/layouts/header.php';

?>

<main class="container text-center py-5">
    <h1>404</h1>
    <p>صفحه‌ای که دنبالش هستید پیدا نشد.</p>
</main>

<?php

require_once BASE_PATH . '/template/app/layouts/footer.php';

?>
