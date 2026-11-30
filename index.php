<?php
date_default_timezone_set('Asia/Tehran');
//session start
use Auth\Auth;
use database\CreateDB;

session_start();


//config

define('BASE_PATH', __DIR__);
define('CURRENT_DOMAIN', currentDomain() . '/PROJECT/');
define('DISPLAY_ERROR', true);
define('DB_HOST', 'localhost');
define('DB_NAME', 'project');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');

//mail
define('MAIL_HOST', 'smtp.gmail.com');
define('SMTP_AUTH', true);
define('MAIL_USERNAME', 'amirpad82@gmail.com');
define('MAIL_PASSWORD', 'uieznybhmcpkmaoh');
define('MAIL_PORT', 587);
define('SENDER_MAIL', 'amirpad82@gmail.com');
define('SENDER_NAME', 'نیوزینو');




require_once 'database/DataBase.php';
require_once 'database/CreateDB.php';
require_once 'activities/Admin/Admin.php';
require_once 'activities/Admin/Dashboard.php';
require_once 'activities/Admin/Category.php';
require_once 'activities/Admin/Post.php';
require_once 'activities/Admin/Banner.php';
require_once 'activities/Admin/User.php';
require_once 'activities/Admin/Comment.php';
require_once 'activities/Admin/Menu.php';
require_once 'activities/Admin/Websetting.php';



//auth
require_once 'activities/Auth/Auth.php';
//uiez nybh mcpk maoh

//app
require_once 'activities/App/Home.php';

//helpers

spl_autoload_register(function ($className) {
   $path = BASE_PATH . DIRECTORY_SEPARATOR . 'lib' . DIRECTORY_SEPARATOR;
   $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
   include $path . $className . '.php';
});

//
//$auth = new Auth();
//$auth->sendMail('amirpad82@gmail.com', 'test', '<p>test</p>');

function jalaliDate($date) {
    return \Parsidev\Jalali\jDate::forge($date)->format('datetime');
}



function uri($reservedUrl, $class, $method, $requestMethod = 'GET'){
    $currentUrl = explode('?', currentUrl())[0];
    $currentUrl = str_ireplace(CURRENT_DOMAIN, '' , $currentUrl);
    $currentUrl = trim($currentUrl, '/');
    $currentUrlArray = explode('/', $currentUrl);
    $currentUrlArray = array_filter($currentUrlArray);

    $reservedUrlArray = explode('/', $reservedUrl);
    $reservedUrlArray = array_filter($reservedUrlArray);

    if (sizeof($currentUrlArray) != sizeof($reservedUrlArray) || methodField() != $requestMethod ) {
        return false;
    }

    $parameters = [];

    for ($key = 0; $key < sizeof($currentUrlArray); $key++) {
        if ($reservedUrlArray[$key][0] === "{" && $reservedUrlArray[$key][strlen($reservedUrlArray[$key]) - 1] === "}") {
            array_push($parameters, $currentUrlArray[$key]);
        } elseif ($currentUrlArray[$key] !== $reservedUrlArray[$key]) {
            return false;
        }
    }

    if (methodField() == 'POST') {
        $request = isset($_FILES) ? array_merge($_FILES, $_POST) : $_POST;
        $parameters = array_merge([$request], $parameters );
    }

    $object = new $class;
    call_user_func_array([$object, $method], $parameters);
    exit;

}

function protocol()
{
    return stripos($_SERVER['SERVER_PROTOCOL'], 'https') !== false ? 'https://' : 'http://';
}

function currentDomain()
{
    return protocol() . $_SERVER['HTTP_HOST'];
}

function asset($src)
{
    $domain = trim(CURRENT_DOMAIN, '/');
    $src = $domain . '/' . trim($src, '/');
    return $src;
}

function url($url)
{
    $domain = trim(CURRENT_DOMAIN, '/');
    $url = $domain . '/' . trim($url, '/');
    return $url;
}

function currentUrl()
{
    return currentDomain() . $_SERVER['REQUEST_URI'];
}

function methodField()
{
    return $_SERVER['REQUEST_METHOD'];
}


function displayError($displayError)
{
    if ($displayError) {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    }else{
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(0);
    }
}
displayError(DISPLAY_ERROR);


global $flashMessage;
if (isset($_SESSION['flashMessage'])) {
    $flashMessage = $_SESSION['flashMessage'];
    unset($_SESSION['flashMessage']);
}


function flash($name , $value = null){

    if ($value === null){
        global $flashMessage;
        $message = isset($flashMessage[$name]) ? $flashMessage[$name] : null;
        return $message;
    }  else {
        $_SESSION['flashMessage'][$name] = $value;
    }
}

function dd($var){
    echo '<pre>';
    var_dump($var);
    exit;
}


//dashboard
uri('admin', 'Admin\Dashboard', 'index');


//category
uri('admin/category', 'Admin\Category', 'index');
uri('admin/category/create', 'Admin\Category', 'create');
uri('admin/category/store', 'Admin\Category', 'store', 'POST');
uri('admin/category/edit/{id}', 'Admin\Category', 'edit');
uri('admin/category/update/{id}', 'Admin\Category', 'update', 'POST');
uri('admin/category/delete/{id}', 'Admin\Category', 'delete');


//post
uri('admin/post' ,'Admin\Post', 'index');
uri('admin/post/create', 'Admin\Post', 'create');
uri('admin/post/store', 'Admin\Post', 'store', 'POST');
uri('admin/post/edit/{id}', 'Admin\Post', 'edit');
uri('admin/post/update/{id}', 'Admin\Post', 'update', 'POST');
uri('admin/post/delete/{id}', 'Admin\Post', 'delete');
uri('admin/post/selected/{id}', 'Admin\Post', 'selected');
uri('admin/post/breaking-news/{id}', 'Admin\Post', 'breakingNews');


//banner
uri('admin/banner', 'Admin\Banner', 'index');
uri('admin/banner/create', 'Admin\Banner', 'create');
uri('admin/banner/store', 'Admin\Banner', 'store', 'POST');
uri('admin/banner/edit/{id}', 'Admin\Banner', 'edit');
uri('admin/banner/update/{id}', 'Admin\Banner', 'update', 'POST');
uri('admin/banner/delete/{id}', 'Admin\Banner', 'delete');


//user
uri('admin/user', 'Admin\User', 'index');
uri('admin/user/edit/{id}', 'Admin\User', 'edit');
uri('admin/user/update/{id}', 'Admin\User', 'update', 'POST');
uri('admin/user/delete/{id}', 'Admin\User', 'delete');
uri('admin/user/permission/{id}', 'Admin\User', 'permission');


//comment
uri('admin/comment', 'Admin\Comment', 'index');
uri('admin/comment/create', 'Admin\Comment', 'create');
uri('admin/comment/store', 'Admin\Comment', 'store', 'POST');
uri('admin/comment/edit/{id}', 'Admin\Comment', 'edit');
uri('admin/comment/update/{id}', 'Admin\Comment', 'update', 'POST');
uri('admin/comment/delete/{id}', 'Admin\Comment', 'delete');
uri('admin/comment/change/{id}', 'Admin\Comment', 'change');


//menu
uri('admin/menu', 'Admin\Menu', 'index');
uri('admin/menu/create', 'Admin\Menu', 'create');
uri('admin/menu/store', 'Admin\Menu', 'store', 'POST');
uri('admin/menu/edit/{id}', 'Admin\Menu', 'edit');
uri('admin/menu/update/{id}', 'Admin\Menu', 'update', 'POST');
uri('admin/menu/delete/{id}', 'Admin\Menu', 'delete');

//web setting
uri('admin/setting', 'Admin\Websetting', 'index');
uri('admin/setting/edit', 'Admin\Websetting', 'edit');
uri('admin/setting/update', 'Admin\Websetting', 'update', 'POST');




//auth
uri('register', 'Auth\Auth', 'register');
uri('register/store', 'Auth\Auth', 'registerStore', 'POST');
uri('activation/{verify_token}', 'Auth\Auth', 'activation');
uri('login', 'Auth\Auth', 'login');
uri('check-login', 'Auth\Auth', 'checkLogin', 'POST');
uri('logout', 'Auth\Auth', 'logout');
uri('forgot', 'Auth\Auth', 'forgot');
uri('forgot/request', 'Auth\Auth', 'forgotRequest', 'POST');
uri('reset-password-form/{forgot_token}', 'Auth\Auth', 'resetPasswordView');
uri('reset-password/{forgot_token}', 'Auth\Auth', 'resetPassword', 'POST');


//app
uri('/', 'App\Home', 'index');
uri('home', 'App\Home', 'index');
uri('show-post/{id}', 'App\Home', 'show');
uri('show-category/{id}', 'App\Home', 'category');
uri('comment-store/{post_id}', 'App\Home', 'commentStore', 'POST');



http_response_code(404);

$notFoundUrl = explode('?', currentUrl())[0];
$notFoundUrl = str_ireplace(CURRENT_DOMAIN, '', $notFoundUrl);
$notFoundUrl = trim($notFoundUrl, '/');
$notFoundSegments = array_values(array_filter(explode('/', $notFoundUrl)));
$notFoundFirst = $notFoundSegments[0] ?? '';

if ($notFoundFirst === 'admin') {
    require_once BASE_PATH . '/template/admin/404.php';
} else {
    require_once BASE_PATH . '/template/app/404.php';
}
