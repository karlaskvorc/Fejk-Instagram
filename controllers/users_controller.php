<?php
require_once('models/followers.php');

class users_controller
{
    public function show_all_users()
    {
        $users = User::return_all_users();
        require_once('views/users/show_all_users.php');
    }

    public function show_user()
    {
        if (!isset($_GET['id'])) {
            return call('strani', 'napaka');
        }
        $user = User::find_user($_GET['id']);
        $posts = User::find_users_post($_GET['id']);
        $is_following=0;
        if(isset($_SESSION["USER_ID"])){
            $is_following = Follower::is_user_following($_SESSION["USER_ID"], $_GET['id']);

        }
        require_once('views/users/show_user.php');
    }

    public function login()
    {
        require_once('views/users/login.php');
    }

    public function register()
    {
        require_once('views/users/register.php');
    }

    public function add_user()
    {
        if(isset($_FILES["ff"])){
            $pass = sha1($_POST["passw"]);

            $img_file = file_get_contents($_FILES["ff"]['tmp_name']);
            $db = Db::getInstance();
            $img_file = mysqli_real_escape_string($db,$img_file);

            if(isset($_POST['male'])){
                $user=User::add_user($_POST["nickname"],$_POST["name"],$_POST["surname"],$pass,$_POST["email"]
                    ,$_POST["age"],false,$_POST["mobile_num"],$img_file);
                require_once('views/users/login.php');

            }
            else if(isset($_POST['female'])){
                $user=User::add_user($_POST["nickname"],$_POST["name"],$_POST["surname"],$pass,$_POST["email"]
                    ,$_POST["age"],true,$_POST["mobile_num"],$img_file);
                require_once('views/users/login.php');
            }
            else{
                require_once('views/users/register.php');
            }
        }
        else{
            require_once('views/users/register.php');
        }
    }

    public function log_user()
    {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $is_validate = User::validate_user($username,$password);
        if ($is_validate!=-1){
            $user = User::find_user2($username,$password);
            $_SESSION["USER_ID"] = $user->id;
            $user = User::find_user($user->id);
            $posts = User::find_users_post($user->id);
            require_once('views/users/show_user.php');
        }
        else{
            require_once('views/users/unsuccessful_login.php');
        }
    }

    public function logout()
    {
        //session_start(); //Naloži sejo
        session_unset(); //Odstrani sejne spremenljivke
        session_destroy(); //Uniči sejo
        require_once('index.php');
        //header("Location: index.php"); //Preusmeri na index.php
    }

    public function users_info()
    {
        if (!isset($_GET['id'])) {
            return call('strani', 'napaka');
        }
        $user = User::find_user($_GET['id']);
        require_once('views/users/users_info.php');
    }

    public function users_photo()
    {
        if (!isset($_GET['id'])) {
            return call('strani', 'napaka');
        }
        $user = User::find_user($_GET['id']);
        $posts = User::find_users_post($_GET['id']);
        $is_following=0;

        if(isset($_SESSION["USER_ID"])){
            $is_following = Follower::is_user_following($_SESSION["USER_ID"], $_GET['id']);

        }

        require_once('views/users/show_user.php');
    }

    public function change_user()
    {
        $user = User::find_user($_GET['id']);
        require_once('views/users/change_user.php');
    }
    public function edit_user()
    {
        if(isset($_POST['male'])){
            $user_id=User::change_user($_GET["id"],$_POST["nickname"],$_POST["name"],$_POST["surname"],$_POST["email"]
                ,$_POST["age"],false,$_POST["mobile_num"]);
            $user = User::find_user($user_id);
            $posts = User::find_users_post($user_id);
            $is_following=0;
            if(isset($_SESSION["USER_ID"])){
                $is_following = Follower::is_user_following($_SESSION["USER_ID"], $user_id);

            }
            require_once('views/users/show_user.php');

        }
        else if(isset($_POST['female'])){
            $user_id=User::change_user($_GET["id"],$_POST["nickname"],$_POST["name"],$_POST["surname"],$_POST["email"]
                ,$_POST["age"],false,$_POST["mobile_num"]);
            $user = User::find_user($user_id);
            $posts = User::find_users_post($user_id);
            $is_following=0;

            if(isset($_SESSION["USER_ID"])){
                $is_following = Follower::is_user_following($_SESSION["USER_ID"], $user_id);

            }
            require_once('views/users/show_user.php');
        }
        else{
            require_once('views/strani/napaka.php');
        }
    }
    public function change_pass()
    {
        $user_id = $_GET["id"];
        require_once('views/users/change_pass.php');
    }
    public function new_pass()
    {
        $user_id = $_GET["id"];
        $is_validate = User::validate_user($_POST["name"],$_POST["opassword"]);
        if($is_validate==0){
            if($_POST["password"] == $_POST["rpassword"]){
                $user = User::change_pass($user_id,$_POST["password"]);
                require_once('views/users/success_new_pass.php');
            }
            else{
                require_once('views/users/unsuccess_new_pass.php');
            }

        }
        else{
            require_once('views/users/unsuccess_new_pass.php');
        }

    }

    public function change_pic()
    {
        $user_id = $_GET["id"];
        $user = User::find_user($user_id);
        require_once('views/users/change_pic.php');
    }

    public function new_pic()
    {
        $user_id = $_GET["id"];
        $img_file = file_get_contents($_FILES["ff"]['tmp_name']);
        $db = Db::getInstance();
        $img_file = mysqli_real_escape_string($db,$img_file);
        $user_id = User::change_pic($user_id,$img_file);
        $user = User::find_user($user_id);
        $posts = User::find_users_post($user_id);
        $is_following = Follower::is_user_following($_SESSION["USER_ID"], $user_id);
        require_once('views/users/show_user.php');
    }
}

