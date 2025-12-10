<div class="container-fluid">
<?php
$brojac = 0;
foreach($posts as $post){
    if($post->is_hidden == false){
        $img_data = base64_encode($post->image);
        $brojac = $brojac + 1;?>
    <div class="posts">
        <div >
            <a href="?controller=posts&action=show_post&id=<?php echo $post->id?>">
                    <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data; ?>"/>
            </a>
        </div>
        <div >
            <label id="num_like<?php echo $post->id?>"><?php echo $post->number_likes?></label>
            <?php
            if(isset($_SESSION["USER_ID"])){
                ?>
                <button onclick="like_post(<?php echo $post->id?>);"><i class="far fa-heart"></i></button>
                <?php
            }
            if(isset($_SESSION["USER_ID"])){
                ?>
                <button onclick="dislike_post(<?php echo $post->id?>);"><i class="fas fa-heart"></i></button>
                <?php
            }?>
        </div>
        <div>
            <a href="?controller=users&action=show_user&id=<?php echo $post->user_id?>">
                <h1 class="disappear"><?php echo $post->user_name?></h1>
            </a>
            <label><?php echo $post->descr?></label>
        </div>
        <div >
            <label><?php echo $post->date_posted?></label>
        </div>
    </div>
<?php
    }
}?>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function like_post(id){
        console.log(id);
        $.get(`api_like.php/like/`+id,function(data){
            name = "#num_like"+id;
            $(name).text(data);
        });
    }
    function dislike_post(id){
        console.log(id);
        $.post(`api_like.php/like/`+id,function(data){
            name = "#num_like"+id;
            $(name).text(data);
        });
    }
</script>
