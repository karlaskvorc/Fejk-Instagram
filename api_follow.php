<?php
require_once('models/posts.php');
require_once('models/followers.php');

$method = $_SERVER['REQUEST_METHOD'];
if(isset($_SERVER['PATH_INFO']))
    $request = explode('/', trim($_SERVER['PATH_INFO'],'/'));
else
    $request="";

$db=mysqli_connect("localhost","root","","vaja1");
$db->set_charset("UTF8");

if(isset($request[0])&&($request[0]=='follow')) {
    switch ($method) {
        case 'POST':
            parse_str(file_get_contents('php://input'),$input);
            if(isset($input)){

                if($input["temp"] == 1){
                    $is_okay = Follower::follow_user($input["user_id_1"],$input["user_id_2"]);

                }
                else{
                    $is_okay = Follower::delete_follow($input["user_id_1"], $input["user_id_2"]);
                }
            }
            break;
        case 'DELETE':
            parse_str(file_get_contents('php://input'),$input);
            if(isset($input)){
                $is_okay = Follower::delete_follow($input["user_id_1"], $input["user_id_2"]);
                $is_okay = $input["user_id_1"];
            }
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


