<?php
require_once('models/posts.php');

$method = $_SERVER['REQUEST_METHOD'];
if(isset($_SERVER['PATH_INFO']))
    $request = explode('/', trim($_SERVER['PATH_INFO'],'/'));
else
    $request="";

$db=mysqli_connect("localhost","root","","vaja1");
$db->set_charset("UTF8");

if(isset($request[0])&&($request[0]=='like')) {
    switch ($method) {
        case 'GET':
            $id = $request[1];
            $is_okay = Post::like_post($id);
            break;
        case 'POST':
            $id = $request[1];
            $is_okay = Post::dislike_post($id);
            break;
    }

    if(isset($request[1])&&isset($request[2])&&$request[1]=='JSONP')
    {
        $callback=$request[2];
        $is_okay=json_encode($is_okay);
        echo "$callback($is_okay);";
    }
    else
    {
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        echo json_encode($is_okay);
    }
}
?>

