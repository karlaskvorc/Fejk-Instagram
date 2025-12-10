<?php
require_once('models/posts.php');
class User {
    public $id;
    public $number_posts;
    public $nickname;
    public $name;
    public $surname;
    public $password;
    public $email;
    public $age;
    public $sex;
    public $mobile_num;
    public $image;

    public function __construct($id, $number_posts, $nickname, $name,$surname, $password,$email,$age,$sex,$mobile_num,$image) {
        $this->id  = $id;
        $this->number_posts  = $number_posts;
        $this->nickname=$nickname;
        $this->name=$name;
        $this->surname=$surname;
        $this->password=$password;
        $this->email=$email;
        $this->age=$age;
        $this->sex=$sex;
        $this->mobile_num=$mobile_num;
        $this->image=$image;
    }

    public static function return_all_users() {
        $list = [];
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM `users` ");
        while($row = mysqli_fetch_assoc($result)){
            $list[] = new User($row['id'], $row['number_posts'], $row['nickname'],$row['name'], $row['surname']
                , $row['password'], $row['email'], $row['age'], $row['sex'], $row['mobile_num'], $row['image']);
        }
        return $list;
    }

    public static function find_user($id) {
        $id = intval($id);
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM users where id=$id");
        $row = mysqli_fetch_assoc($result);
        return new User($row['id'],$row['number_posts'],$row['nickname'],$row['name'],$row['surname'],$row['password']
            ,$row['email'],$row['age'],$row['sex'],$row['mobile_num'],$row['image']);
    }

    public static function find_user2($username, $password) {
        $db = Db::getInstance();
        $username = mysqli_real_escape_string($db, $username);
        $pass = sha1($password);

        $result = mysqli_query($db,"SELECT * FROM users WHERE nickname='$username' AND password='$pass'");
        $row = mysqli_fetch_assoc($result);
        return new User($row['id'],$row['number_posts'],$row['nickname'],$row['name'],$row['surname'],$row['password']
            ,$row['email'],$row['age'],$row['sex'],$row['mobile_num'],$row['image']);
    }

    public static function add_user($nickname, $name,$surname, $password,$email,$age,$sex,$mobile_num,$image) {
        $db = Db::getInstance();
        $number_posts = 0;
        $result = mysqli_query($db,"INSERT INTO users (number_posts,nickname, name, surname,password,email,age,sex,mobile_num,image)
VALUES ('$number_posts','$nickname','$name','$surname','$password','$email','$age','$sex','$mobile_num','$image')");
        if(isset($result)){
            $id=mysqli_insert_id($db);
            $object = User::find_user($id);
            return $object;
        }
    }

    public static function change_user($id,$nickname, $name,$surname,$email,$age,$sex,$mobile_num) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"UPDATE users SET nickname='$nickname', name='$name', surname='$surname', email='$email', age='$age', sex='$sex', mobile_num='$mobile_num' WHERE id='$id'");
        if(isset($result)){
            return $id;
        }
        else{
            return -1;
        }
    }

    public static function delete_user($id) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"DELETE from users WHERE id='$id'");
        if(isset($result)){
            return true;
        }
        else{
            return false;
        }
    }

    public static function validate_user($username, $password) {
        $db = Db::getInstance();
        $username = mysqli_real_escape_string($db, $username);
        $pass = sha1($password);

        $result = mysqli_query($db,"SELECT * FROM users WHERE nickname='$username' AND password='$pass'");
        if(mysqli_fetch_assoc($result)){
            return 0;
        }
        return -1;
    }

    public static function find_users_post($id) {
        $list = [];
        $db = Db::getInstance();
        $result = mysqli_query($db,"SELECT * FROM `posts` WHERE user_id='$id'");
        while($row = mysqli_fetch_assoc($result)){
            $list[] = new Post($row['id'],$row['user_id'],$row['descr'],$row['date_posted'],$row['number_likes'],$row['image'],$row['is_hidden'],$row['user_name']);

        }
        return $list;
    }

    public static function change_pass($id,$password) {
        $db = Db::getInstance();
        $password = sha1($password);
        $result = mysqli_query($db,"UPDATE users SET password='$password' WHERE id='$id'");
        if(isset($result)){
            return $id;
        }
        else{
            return -1;
        }
    }

    public static function change_pic($id,$img_file) {
        $db = Db::getInstance();
        $result = mysqli_query($db,"UPDATE users SET image='$img_file' WHERE id='$id'");
        if(isset($result)){
            return $id;
        }
        else{
            return -1;
        }
    }
}
?>
