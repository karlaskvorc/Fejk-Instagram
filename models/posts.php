<?php
require_once('models/users.php');
require_once('models/tags.php');
require_once('models/followers.php');

require_once('connection.php');

class Post {
    public $id;
    public $user_id;
    public $descr;
    public $date_posted;
    public $number_likes;
    public $image;
    public $is_hidden;
    public $user_name;

    //konstruktor
    public function __construct($id, $user_id, $descr, $date_posted,$number_likes,$image,$is_hidden,$user_name) {
        $this->id  = $id;
        $this->user_id  = $user_id;
        $this->descr=$descr;
        $this->date_posted=$date_posted;
        $this->number_likes=$number_likes;
        $this->image=$image;
        $this->is_hidden=$is_hidden;
        $this->user_name = $user_name;

    }

    public static function return_all_posts() {
        $list = [];
        $db = Db::getInstance();
        if(isset($_SESSION["USER_ID"])){
            $i_follow = Follower::all_users_following($_SESSION["USER_ID"]);

            foreach ($i_follow as $us){
                $num = $us;
                $result = mysqli_query($db,"SELECT * FROM posts WHERE user_id='$num'");
                while($row = $result->fetch_object()){
                    $list[] = new Post($row->id, $row->user_id, $row->descr, $row->date_posted, $row->number_likes,$row->image,$row->is_hidden,$row->user_name);
                }
            }
        }
        else{
            $result = mysqli_query($db,"SELECT * FROM posts");
            while($row = $result->fetch_object()){
                if(isset($_SESSION["USER_ID"])){
                }
                else{
                    $list[] = new Post($row->id, $row->user_id, $row->descr, $row->date_posted, $row->number_likes,$row->image,$row->is_hidden,$row->user_name);
                }
            }
            return $list;
        }

        return $list;
    }

    public static function find_post($id) {
        $id = intval($id);
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM posts where id=$id");
        $row = mysqli_fetch_assoc($result);
        return new Post($row['id'],$row['user_id'],$row['descr'],$row['date_posted'],$row['number_likes'],$row['image'],$row['is_hidden'],$row['user_name']);
    }

    public static function add_post($user_id, $descr, $date_posted, $tags, $image,$user_name) {
        $db = Db::getInstance();
        $number_posts = 0;
        $result = mysqli_query($db,"INSERT INTO posts (user_id, descr, date_posted, number_likes, image, is_hidden,user_name)
VALUES ('$user_id','$descr','$date_posted','$number_posts','$image',false,'$user_name')");
        if(isset($result)){
            $id=mysqli_insert_id($db);

            $array = str_split($tags);
            $temp="";
            foreach ($array as $char) {
                if($char==","){
                    $result = Tag::add_tag($id,$temp);
                    $temp="";
                }
                else{
                    $temp .= $char;
                }
            }
            $result = Tag::add_tag($id,$temp);

            $object = Post::find_post($id);
            $id_us = $object->user_id;
            $result3 = mysqli_query($db,"SELECT * FROM users WHERE id='$id_us'");
            $temp_num = mysqli_fetch_assoc($result3);
            $novo = (int)($temp_num['number_posts']) + 1;
            $result2 = mysqli_query($db,"UPDATE users SET number_posts='$novo' WHERE id='$id_us'");
            return $object;
        }
        return -1;
    }

    public static function change_post($id, $descr,$tags,$check) {
        $db = Db::getInstance();
        if($check == 1){
            $result = mysqli_query($db,"UPDATE posts SET descr='$descr', is_hidden=true WHERE id='$id'");

            if(isset($tags)){
                $delete = Tag::delete_all_tags($id);
                $array = str_split($tags);
                $temp="";
                foreach ($array as $char) {
                    if($char==","){
                        $result = Tag::add_tag($id,$temp);
                        $temp="";
                    }
                    else{
                        $temp .= $char;
                    }
                }
                $result = Tag::add_tag($id,$temp);

                if(isset($result) and isset($result2)){
                    return $id;
                }
                else{
                    return -1;
                }
            }

        }
        if(isset($tags)){
            $result = mysqli_query($db,"UPDATE posts SET descr='$descr', is_hidden=false WHERE id='$id'");
            $delete = Tag::delete_all_tags($id);
            $array = str_split($tags);
            $temp="";
            foreach ($array as $char) {
                if($char==","){
                    $result = Tag::add_tag($id,$temp);
                    $temp="";
                }
                else{
                    $temp .= $char;
                }
            }
            $result = Tag::add_tag($id,$temp);
            if(isset($result)){
                return $id;
            }
            else{
                return -1;
            }
        }
    }

    public static function delete_post($id) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"DELETE from posts WHERE id='$id'");
        if(isset($result)){
            return true;
        }
        else{
            return false;
        }
    }

    public static function like_post($id) {
        $db = Db::getInstance();
        $res = Post::find_post($id);
        $num = (int)($res->number_likes) + 1;
        $result = mysqli_query($db,"UPDATE posts SET number_likes='$num' WHERE id='$id'");
        if(isset($result)){
            return $num;
        }
        else{
            return -1;
        }
    }
    public static function dislike_post($id) {
        $db = Db::getInstance();
        $res = Post::find_post($id);
        $num = (int)($res->number_likes) - 1;
        $result = mysqli_query($db,"UPDATE posts SET number_likes='$num' WHERE id='$id'");
        if(isset($result)){
            return $num;
        }
        else{
            return -1;
        }
    }
}
?>
