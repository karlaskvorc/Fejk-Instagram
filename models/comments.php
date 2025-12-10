<?php
require_once('models/comments.php');
require_once('connection.php');

class Comment{
    public $id_komentara;
    public $post_id;
    public $user_name;
    public $descr;
    public $date_posted;
    public $number_likes;
    public $user_id;


    function __construct($id_komentara,$post_id,$user_name,$descr,$date_posted,$number_likes,$user_id)
    {
        $this->id_komentara = $id_komentara;
        $this->post_id = $post_id;
        $this->user_name = $user_name;
        $this->descr = $descr;
        $this->date_posted = $date_posted;
        $this->number_likes = $number_likes;
        $this->user_id = $user_id;

    }

    public static function add_comment($post_id, $user_name, $descr,$date_posted, $user_id) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"INSERT INTO comments (post_id, user_name, descr, date_posted, number_likes, user_id)
VALUES ('$post_id','$user_name','$descr','$date_posted',0,'$user_id')");
        if(isset($result)){
            $id=mysqli_insert_id($db);
            $object = Comment::find_comment($id);
            return $object;
            //$row = mysqli_fetch_assoc($result);
            //return new Comment($row['$id'],$row['$post_id'],$row['$user_name'],$row['$descr'],$row['$date_posted'],$row['$number_likes']);
        }
        return -1;
    }

    public static function find_comment($id) {
        $id = intval($id);
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM comments WHERE id=$id");
        $row = mysqli_fetch_assoc($result);
        return new Comment($row['id'],$row['post_id'],$row['user_name'],$row['descr'],$row['date_posted'],$row['number_likes'],$row['user_id']);
    }

    public static function show_all_comments($id) {
        $list = [];
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM `comments` WHERE post_id='$id'");
        while($row = mysqli_fetch_assoc($result)){
            $list[] = new Comment($row['id'],$row['post_id'],$row['user_name'],$row['descr'],$row['date_posted'],$row['number_likes'],$row['user_id']);
        }
        return $list;
    }


    public static function like_comment($id) {
        $db = Db::getInstance();
        $res = Comment::find_comment($id);
        $num = (int)($res->number_likes) + 1;
        $result = mysqli_query($db,"UPDATE comments SET number_likes='$num' WHERE id='$id'");
        if(isset($result)){
            $object = Comment::find_comment($id);
            return $object;
        }
        else{
            return -1;
        }
    }
    public static function dislike_comment($id) {
        $db = Db::getInstance();
        $res = Comment::find_comment($id);
        $num = (int)($res->number_likes) - 1;
        $result = mysqli_query($db,"UPDATE comments SET number_likes='$num' WHERE id='$id'");
        if(isset($result)){
            $object = Comment::find_comment($id);
            return $object;
        }
        else{
            return -1;
        }
    }


    public static function delete_comment($id) {
        $db = Db::getInstance();
        $object = Comment::find_comment($id);
        $result = mysqli_query($db,"DELETE from comments WHERE id='$id'");
        if(isset($result)){
            return $object;
        }
        else{
            return -1;
        }
    }
}
