<?php
require_once('models/posts.php');
class Tag {
    public $id;
    public $post_id;
    public $name;

    public function __construct($id, $post_id,$name) {
        $this->id  = $id;
        $this->post_id  = $post_id;
        $this->name  = $name;
    }

    public static function first_five() {
        $list = [];
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT name FROM `tags` GROUP BY name ORDER BY COUNT(*) DESC LIMIT 5");
        return $result;
    }

    public static function find_tag($id) {
        $id = intval($id);
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM tags where id='$id'");
        $row = mysqli_fetch_assoc($result);
        return new Tag($row['id'],$row['post_id'],$row['name']);
    }

    public static function add_tag($id,$temp) {
        $db = Db::getInstance();
        $number_posts = 0;
        $result = mysqli_query($db,"INSERT INTO tags (post_id, name) VALUES ('$id','$temp')");
        if(isset($result)){
            $id=mysqli_insert_id($db);
            $object = Tag::find_tag($id);
            return $object;
        }
    }

    public static function delete_all_tags($id) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"DELETE from tags WHERE post_id='$id'");
        if(isset($result)){
            return true;
        }
        else{
            return false;
        }
    }

    public static function get_tags($id) {
        $id = intval($id);
        $db = Db::getInstance();
        $list = [];
        $result = mysqli_query($db,"SELECT * FROM tags where post_id='$id'");
        while($row = mysqli_fetch_assoc($result)){
            $list[] = new Tag($row['id'], $row['post_id'], $row['name']);
        }
        return $list;
    }

    public static function return_post_with_tag($name) {
        $db = Db::getInstance();
        $list = [];
        $str = "tags.name LIKE '%" . $name . "%'";
        $query4 = "SELECT posts.*, tags.name FROM posts LEFT JOIN tags ON tags.post_id=posts.id WHERE " . $str;
        $result = mysqli_query($db,$query4);

        while($row = mysqli_fetch_assoc($result)){
            $list[] = new Post($row['id'],$row['user_id'],$row['descr'],$row['date_posted'],$row['number_likes'],$row['image'],$row['is_hidden'],$row['user_name']);

        }
        return $list;
    }
}
?>
