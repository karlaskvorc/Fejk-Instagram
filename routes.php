<?php

function call($controller, $action) {

  require_once('controllers/' . $controller . '_controller.php');
  require_once('models/' . $controller . '.php');
  $o=$controller."_controller";
  $controller=new $o;
  $controller->{ $action }();
}

$controllers = array('strani' => ['domov', 'napaka'],
    'users' => ['show_all_users','show_user','login','register', 'add_user',
        'log_user','logout','users_photo','users_info','change_user','edit_user',
        'change_pass','new_pass','change_pic','new_pic'],
    'posts' => ['add_post', 'post_post','show_all_posts', 'change_post','edit_post','delete_post','show_post'],
    'followers' => ['post_post', 'show_all_post'],
    'comments' => [''],
    'tags' => ['search','search_tags','search_first_tags']);

if (array_key_exists($controller, $controllers)) {
  if (in_array($action, $controllers[$controller])) {
    call($controller, $action);
  }
  else {
    call('strani', 'napaka');
  }
} else {
  call('strani', 'napaka');
}
?>