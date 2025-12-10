<?php
require_once('models/posts.php');
class Follower {
    public $id;
    public $user_id_1;
    public $user_id_2;

    public function __construct($id, $user_id_1,$user_id_2) {
        $this->id  = $id;
        $this->user_id_1  = $user_id_1;
        $this->user_id_2=$user_id_2;
    }

    public static function follow_user($user_id_1,$user_id_2) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"INSERT INTO followers (user_id_1, user_id_2) VALUES ('$user_id_1','$user_id_2')");
        if(isset($result)){
            return 0;
        }
        return -1;
    }

    public static function is_user_following($id1,$id2) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM followers WHERE user_id_1='$id1' AND user_id_2='$id2'");
        $row = mysqli_fetch_assoc($result);
        if(isset($row)){
            return true;
        }
        return false;
    }

    public static function all_users_following($id1) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM followers WHERE user_id_1='$id1'");
        $list = [];
        while($row = $result->fetch_object()){
            $list[] = $row->user_id_2;
        }
        return $list;
    }



    public static function delete_follow($id1,$id2) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"DELETE FROM followers WHERE user_id_1='$id1' and user_id_2='$id2'");
        if(isset($result)){
            return 0;
        }
        return -1;
    }
}
?>
