<?php

class posts_controller{
    public function add_post(){
        require_once('views/posts/add_post.php');
    }

    public function post_post(){

        if(isset($_FILES["image"])){
            $date_posted = date("d/m/Y");

            $img_file = file_get_contents($_FILES["image"]['tmp_name']);
            $db = Db::getInstance();
            $img_file = mysqli_real_escape_string($db,$img_file);

            $user_name = User::find_user($_SESSION["USER_ID"]);
            $post = Post::add_post($_SESSION["USER_ID"], $_POST['desc'] ,$date_posted, $_POST["tags"], $img_file,$user_name->nickname);
            $user = User::find_user($_SESSION["USER_ID"]);

            $tags = Tag::get_tags($post->id);
            $string_tag ="";
            foreach($tags as $tag){
                $temp = $tag->name;
                $temp.=",";
                $string_tag.=$temp;
            }

            require_once('views/posts/show_post.php');
        }
        else{
            require_once('views/posts/add_post.php');
        }
    }

    public function show_all_posts(){
        $posts = Post::return_all_posts();
        require_once('views/posts/show_all_posts.php');
    }

    public function change_post(){
        $id=$_GET['id'];
        $post = Post::find_post($id);
        $tags = Tag::get_tags($_GET["id"]);
        $string_tag ="";
        foreach($tags as $tag){
            $temp = $tag->name;
            $temp.=",";
            $string_tag.=$temp;
        }
        $string_tag = rtrim($string_tag, ", ");
        require_once('views/posts/edit_post.php');
    }

    public function edit_post(){
        $check = 0;
        $post = Post::find_post($_GET["id"]);

        if(isset($_POST["check"]) and $post->is_hidden == false){
            $check = 1;
        }
        if(!isset($_POST["check"]) and $post->is_hidden == true){
            $check = 1;
        }
        $id = Post::change_post($_GET["id"], $_POST["desc"], $_POST["tags"], $check);
        $post = Post::find_post($_GET["id"]);
        $user = User::find_user($_SESSION["USER_ID"]);
        $tags = Tag::get_tags($_GET["id"]);
        $string_tag ="";
        foreach($tags as $tag){
            $temp = $tag->name;
            $temp.=",";
            $string_tag.=$temp;
        }
        $string_tag = rtrim($string_tag, ", ");
        require_once('views/posts/show_post.php');
    }

    public function delete_post(){
        $id = Post::delete_post($_GET["id"]);
        require_once('views/posts/success_delete.php');
    }

    public function show_post(){
        $post = Post::find_post($_GET["id"]);
        if(isset($_SESSION["USER_ID"])){
            $user = User::find_user($_SESSION["USER_ID"]);
        }
        $tags = Tag::get_tags($_GET["id"]);
        $string_tag ="";
        foreach($tags as $tag){
            $temp = $tag->name;
            $temp.=",";
            $string_tag.=$temp;
        }
        $string_tag = rtrim($string_tag, ", ");
        require_once('views/posts/show_post.php');
    }
}
