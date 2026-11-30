<!DOCTYPE html>
<html lang="en">

<?php

require_once BASE_PATH . '/template/auth/layouts/head-tag.php';

?>

<body>

<div class="limiter">
    <div class="container-login100">
        <div class="wrap-login100">
            <div class="login100-pic js-tilt" data-tilt>
                <img src="<?= asset('public/auth/assets/images/img-01.png') ?>" alt="IMG">
            </div>

            <div class="login100-form">
                <span class="login100-form-title">
                    404
                </span>

                <p class="text-center mb-4">
                    The page you requested was not found.
                </p>

                <div class="container-login100-form-btn">
                    <a href="<?= url('register') ?>" class="login100-form-btn text-decoration-none text-center">
                        Back to register
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php

require_once BASE_PATH . '/template/auth/layouts/scripts.php';

?>

</body>

</html>
