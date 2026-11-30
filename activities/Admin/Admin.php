<?php

namespace Admin;

use Auth\Auth;

class Admin
{
    protected $currentDomain;
    protected $basePath;
    function __construct()
    {
        $auth = new Auth();
        $auth->checkAdmin();
        $this->currentDomain = CURRENT_DOMAIN;
        $this->basePath = BASE_PATH;
    }

    protected function redirect($url)
    {
        header('Location: ' . trim($this->currentDomain, '/ ') . '/' . trim($url, '/ '));
        exit;
    }

    protected function redirectBack()
    {
        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header('Location: ' . $this->currentDomain);
        }
        exit;
    }

    protected function saveImage($image, $imagePath, $imageName = null)
    {
        $extension = explode('/', $image['type'])[1];
        if ($imageName) {
            $imageName = $imageName . '.' . $extension;
        } else {
            $imageName = date('Y-m-d-H-i-s') . '.' . $extension;
        }

        $imageTemp = $image['tmp_name'];
        $imagePath = 'public/' . $imagePath . '/';

        if (is_uploaded_file($imageTemp)) {
            if (move_uploaded_file($imageTemp, $imagePath . $imageName)) {
                return $imagePath . $imageName;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    protected function removeImage($path)
    {
        $path = trim($this->basePath, '/') . '/' . trim($path, '/ ');
        if (file_exists($path)) {
            unlink($path);
        }
    }

}