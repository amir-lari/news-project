<?php

require_once BASE_PATH . '/template/admin/layouts/header.php';

?>

<section class="pt-5 pb-5 text-center">
    <h1 class="display-4 text-muted">404</h1>
    <p class="lead mb-4">The page you requested was not found.</p>
    <a class="btn btn-primary btn-sm" href="<?= url('admin/category') ?>">Back to dashboard</a>
</section>

<?php

require_once BASE_PATH . '/template/admin/layouts/scripts.php';

?>
