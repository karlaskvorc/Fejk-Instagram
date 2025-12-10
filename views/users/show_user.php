<?php
$img_data = base64_encode($user->image);
?>
<div  class="container-fluid">
    <div class="panel-heading">
        <h2><?php echo $user->nickname; ?></h2>
        <?php
        if(isset($_SESSION["USER_ID"])){
            if($_SESSION["USER_ID"]!=$user->id){
                if($is_following==false){
                    ?>
                <label id="foll" onclick="follow_user(<?php echo $_SESSION["USER_ID"]; ?> , <?php echo $user->id?>)">Follow</label>
                    <?php
                }
                else{
                    ?>
                    <label id="foll" onclick="follow_user(<?php echo $_SESSION["USER_ID"]; ?> , <?php echo $user->id?>)">Unfollow</label>
                    <?php
                }
            }
        }
        ?>
    </div>
    <div class="panel-heading">
        <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data; ?>"/>
    </div>
    <div class="row">
        <div class="col-sm-6 text-sm-right">
            <label ><a href="?controller=users&action=users_photo&id=<?php echo $user->id; ?>"><i class="fas fa-images"></i></a></label>
        </div>
        <div class="col-sm-6 text-sm-left" >
            <label ><a href="?controller=users&action=users_info&id=<?php echo $user->id; ?>"><i class="fas fa-info"></i></a></label>
        </div>
    </div>
    <?php
    foreach ($posts as $post){
        $img_data2 = base64_encode($post->image);
        if(isset($_SESSION["USER_ID"])){
            if($_SESSION["USER_ID"]!=$user->id){
                if($is_following==false){
                    if($post->is_hidden==false){
                        ?>
                        <div class="posts_2">
                            <div>
                                <a href="?controller=posts&action=show_post&id=<?php echo $post->id; ?>">
                                    <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data2; ?>"/>
                                </a>
                            </div>
                            <div>
                                <label><?php echo $post->descr?></label>
                            </div>
                            <div>
                                <label><?php echo $post->date_posted?></label>
                            </div>
                        </div>
                        <?php
                    }
                }else{
                    ?>
                    <div class="posts_2">
                        <div>
                            <a href="?controller=posts&action=show_post&id=<?php echo $post->id; ?>">
                                <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data2; ?>"/>
                            </a>
                        </div>
                        <div>
                            <label id="num_like<?php echo $post->id?>"><?php echo $post->number_likes?></label>
                            <button onclick="like_post(<?php echo $post->id?>);"><i class="far fa-heart"></i></button>
                            <button onclick="dislike_post(<?php echo $post->id?>);"><i class="fas fa-heart"></i></button>
                        </div>
                        <div>
                            <label><?php echo $post->descr?></label>
                        </div>
                        <div>
                            <label><?php echo $post->date_posted?></label>
                        </div>
                    </div>
                    <?php
                }
            }else{
                $img_data2 = base64_encode($post->image);
                ?>
                <div class="<?php if($post->is_hidden == true) { echo "posts_3";} else{ echo "posts_2";}?>">
                    <div>
                        <a href="?controller=posts&action=show_post&id=<?php echo $post->id; ?>">
                            <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data2; ?>"/>
                        </a>
                    </div>
                    <div>
                        <label id="num_like<?php echo $post->id?>"><?php echo $post->number_likes?></label>
                        <button onclick="like_post(<?php echo $post->id?>);"><i class="far fa-heart"></i></button>
                        <button onclick="dislike_post(<?php echo $post->id?>);"><i class="fas fa-heart"></i></button>
                    </div>
                    <div>
                        <label><?php echo $post->descr?></label>
                    </div>
                    <div>
                        <label><?php echo $post->date_posted?></label>
                    </div>
                    <div>
                        <a href="?controller=posts&action=change_post&id=<?php echo $post->id?>">Edit</a>
                    </div>
                    <div>
                        <a href="?controller=posts&action=delete_post&id=<?php echo $post->id?>">Delete</a>
                    </div>
                </div>
                <?php
            }
        }else{
            if($post->is_hidden==false){
                $img_data2 = base64_encode($post->image);
                ?>
                <div class="posts_2">
                    <div>
                        <a href="?controller=posts&action=show_post&id=<?php echo $post->id; ?>">
                            <img src="data:image/jpg;base64, <?php echo $img_data2; ?>" class="img-fluid"/>
                        </a>
                    </div>
                    <div>
                        <label><?php echo $post->descr?></label>
                    </div>
                    <div>
                        <label><?php echo $post->date_posted?></label>
                    </div>
                </div>
                <?php
            }
        }
    }
    ?>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function follow_user(user_1,user_2){
        if($('#foll').text().trim() == 'Follow'){
            var temp_val = 1;
            var follow={user_id_1:user_1, user_id_2:user_2, temp:temp_val};

            $.post(`api_follow.php/follow/`,follow,function(data){
                $("#foll").text("Unfollow");
            });
        }
        else{
            var temp_val = 0;
            var follow={user_id_1:user_1, user_id_2:user_2, temp:temp_val};
            $.post(`api_follow.php/follow/`,follow,function(data){
                $("#foll").text("Follow");
            });
        }
    }
    function like_post(id){
        $.get(`api_like.php/like/`+id,function(data){
            name = "#num_like"+id;
            $(name).text(data);
        });
    }
    function dislike_post(id){
        $.post(`api_like.php/like/`+id,function(data){
            name = "#num_like"+id;
            $(name).text(data);
        });
    }




</script>