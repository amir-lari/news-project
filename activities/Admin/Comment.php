<?php

namespace Admin;

use database\DataBase;

class Comment extends Admin
{
    public function index()
    {
        $db = new DataBase();
        $comments = $db->select('SELECT comments.* , users.email AS email , posts.title AS title
                                    FROM comments
                                    LEFT JOIN users ON comments.user_id = users.id
                                    LEFT JOIN posts ON comments.post_id = posts.id
                                    ORDER BY `id` DESC');
        $unseenComment = $db->select("SELECT * FROM `comments` WHERE `status` = ?", ['unseen']);
        foreach ($unseenComment as $comment) {
            $db->update('comments', $comment['id'], ['status'], ['seen']);
        }
        require_once(BASE_PATH . "/template/admin/comments/index.php");
    }

    public function change($id) {
        $db = new DataBase();
        $comment = $db->select('SELECT * FROM comments WHERE `id` = ?', [$id])->fetch();
        if (!$comment) {
            $this->redirect('/admin/comment');
        }
        $changeStatus = $comment['status'] == 'seen' ? 'approved' : 'seen';
        $db->update('comments', $id, ['status'], [$changeStatus]);
        $this->redirect('/admin/comment');
    }

}