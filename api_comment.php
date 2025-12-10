<?php
require_once('models/comments.php');


$method = $_SERVER['REQUEST_METHOD'];
if(isset($_SERVER['PATH_INFO']))
    $request = explode('/', trim($_SERVER['PATH_INFO'],'/'));
else
    $request="";

$db=mysqli_connect("localhost","root","","vaja1");
$db->set_charset("UTF8");

if(isset($request[0])&&($request[0]=='comments')) {
    switch ($method) {
        case 'GET':
            if(isset($request[1])){
                if($request[1]=='all'){
                    $idd=$request[2];
                    $comment=Comment::show_all_comments($idd);
                }
            }

            break;
        case 'PUT':
            if($request[1]=='like'){
                $idd=$request[2];
                $comment=Comment::like_comment($idd);
            }
            if($request[1]=='dislike'){
                $idd=$request[2];
                $comment=Comment::dislike_comment($idd);
            }

            break;
        case 'POST':
            parse_str(file_get_contents('php://input'),$input);
            if(isset($input)){
                $id=$request[1];
                $comment = Comment::add_comment($id,$input["user_name"],$input["descr"],$input["date_posted"],$input["user_id"]);
            }

            break;
        case 'DELETE':
            $id=$request[1];
            $comment = Comment::delete_comment($id);
            break;
    }

    if(isset($request[1])&&isset($request[2])&&$request[1]=='JSONP')
    {
        $callback=$request[2];
        $comment=json_encode($comment);
        echo "$callback($comment);";
    }
    else
    {
        header('Content-Type: application/json');
        header("Access-Control-Allow-Origin: *");
        echo json_encode($comment);
    }
}

