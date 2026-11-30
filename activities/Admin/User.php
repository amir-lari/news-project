<?php

namespace Admin;

use database\DataBase;

class User extends Admin {
    public function index()
    {
        $db = new DataBase();
        $users = $db->select('SELECT * FROM users ORDER BY `id` DESC');
        require_once (BASE_PATH . "/template/admin/users/index.php");
    }

    public function edit($id){
        $db = new DataBase();
        $user = $db->select("SELECT * FROM users WHERE id = ?" , [$id])->fetch();
        if (!$user) {
            $this->redirect('admin/user');
        }
        require_once (BASE_PATH . "/template/admin/users/edit.php");
    }

    public function update($request, $id){
        $db = new DataBase();
        $request = ['username' => $request['username'], 'permissions' => $request['permissions']];
        $db->update('users', $id , array_keys($request), $request);
        $this->redirect('/admin/user');
    }


    public function permission($id) {
        $db = new DataBase();
        $user = $db->select("SELECT * FROM users WHERE id = ?" , [$id])->fetch();
        if (!$user) {
            $this->redirect('admin/user');
        }
        $newPermission = $user['permission'] == 'admin' ? 'user' : 'admin';
        $db->update('users', $id, ['permission'], [$newPermission]);
        $this->redirect('admin/user');
    }

    public function delete($id){
        $db = new DataBase();
        $db->delete('users', $id);
        $this->redirect('/admin/user');
    }

}