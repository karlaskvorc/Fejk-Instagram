<?php
require_once('models/tags.php');

class tags_controller{

    public function search() {
        $tags = Tag::first_five();
        require_once('views/tags/search.php');
    }

    public function search_tags() {
        //$tags = Tags::first_five();
        $inp = $_POST["search_this"];
        $posts = Tag::return_post_with_tag($inp);
        if(empty($posts)){
            require_once('views/tags/failed_search.php');
        }
        else{
            $posts=array_unique($posts,SORT_REGULAR );
            require_once('views/posts/show_all_posts.php');
        }

    }
    public function search_first_tags() {
        //$tags = Tags::first_five();
        $posts = Tag::return_post_with_tag($_GET["name"]);
        $posts=array_unique($posts,SORT_REGULAR );
        if(empty($posts)){
            require_once('views/tags/search.php');
        }
        require_once('views/posts/show_all_posts.php');
    }
}