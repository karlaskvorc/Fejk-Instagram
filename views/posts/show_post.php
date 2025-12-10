<?php
$img_data = base64_encode($post->image);
?>
<div class="container-fluid">
    <div class="posts">
        <div class="text-center">
            <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data; ?>"/>
        </div>
        <div class="text-center">
            <h2><?php echo $post->user_name?></h2>
        </div>
        <div class="text-center">
            <label><?php echo $post->descr?></label>
        </div>
        <div class="text-center">
            <label>Tags: </label>
            <label><?php echo $string_tag?></label>
        </div>
        <div class="text-center">
            <label><?php echo $post->date_posted?></label>
        </div>
    </div>
    <?php
    if(isset($_SESSION["USER_ID"])){
        ?>
        <div class="row text-left">
            <div>
                <textarea type="text" id="description"></textarea>
            </div>

            <div>
                <button type="button" onclick="add_comment();">Comment</button>
            </div>
        </div>
        <div class="row" id="results">
            <table id="tets">

            </table>
        </div>
        <?php
    }
    ?>
</div>




<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function add_comment(){
        var id= <?php echo $_GET["id"]?> ;
        var d = new Date();
        var month = d.getMonth()+1;
        var day = d.getDate();

        var output = (day<10 ? '0' : '') + day + '/' +
            (month<10 ? '0' : '') + month +'/'+
             + d.getFullYear();

        var user = "<?php echo $user->nickname?>";
        var user_id = "<?php echo $user->id?>";

        var comment={user_name:user,descr:$("#description").val(),date_posted:output,user_id:user_id};
        $.post("api_comment.php/comments/"+id,comment,function(result){
            var arrow_up = '<label onclick=\"like_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-up"></i></label>';

            var arrow_up = '<label onclick=\"like_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-up"></i></label>';

            var arrow_down = '<label onclick=\"dislike_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-down"></i></label>';
            var arrow = arrow_up+arrow_down;
            var counter = result.number_likes;
            var kraj = '---------------------------------------';

            var id = <?php echo $_SESSION["USER_ID"]?>;
            var link = '<label onclick=\"delete_comment('+ result.id_komentara +')\">Delete</label>';


            $("#tets")
                    .append($('<tr>').append($('<td id=\"end' + result.id_komentara + '\">').append(kraj)))
                    .append($('<tr>').append($('<td id=\"name' + result.id_komentara + '\">').append(result.user_name)))
                    .append($('<tr>').append($('<td id=\"desc' + result.id_komentara + '\">').append(result.descr)))
                    .append($('<tr>').append($('<td id=\"date' + result.id_komentara + '\">').append(result.date_posted)))
                    .append($('<tr>').append($('<td id=\"arr' + result.id_komentara + '\">').append(arrow)))
                    .append($('<tr>').append($('<td id=\"' + result.id_komentara + '\">').append(counter)))
                    .append($('<tr>').append($('<td id=\"lnk' + result.id_komentara + '\">').append(link)));
        });
    }

    function load_comments(){
        var id= <?php echo $_GET["id"]?>;

        $.get("api_comment.php/comments/all/"+id,function(data) {
            data.forEach(function(result){

                var arrow_up = '<label onclick=\"like_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-up"></i></label>';


                var arrow_up = '<label onclick=\"like_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-up"></i></label>';

                var arrow_down = '<label onclick=\"dislike_comment('+ result.id_komentara +')\"><i class="fas fa-arrow-down"></i></label>';
                var arrow = arrow_up+arrow_down;
                var counter = result.number_likes;
                var kraj = '---------------------------------------';


                var id = <?php echo $_SESSION["USER_ID"]?>;
                if(result.user_id == id){
                    var link = '<label onclick=\"delete_comment('+ result.id_komentara +')\">Delete</label>';


                    $("#tets")
                        .append($('<tr>').append($('<td id=\"end' + result.id_komentara + '\">').append(kraj)))

                        .append($('<tr>').append($('<td id=\"name' + result.id_komentara + '\">').append(result.user_name)))
                        .append($('<tr>').append($('<td id=\"desc' + result.id_komentara + '\">').append(result.descr)))
                        .append($('<tr>').append($('<td id=\"date' + result.id_komentara + '\">').append(result.date_posted)))
                        .append($('<tr>').append($('<td id=\"arr' + result.id_komentara + '\">').append(arrow)))
                        .append($('<tr>').append($('<td id=\"' + result.id_komentara + '\">').append(counter)))
                        .append($('<tr>').append($('<td id=\"lnk' + result.id_komentara + '\">').append(link)));


                }
                else{
                    $("#tets")
                        .append($('<tr>').append($('<td id=\"end' + result.id_komentara + '\">').append(kraj)))
                        .append($('<tr>').append($('<td id=\"name' + result.id_komentara + '\">').append(result.user_name)))
                        .append($('<tr>').append($('<td id=\"desc' + result.id_komentara + '\">').append(result.descr)))
                        .append($('<tr>').append($('<td id=\"date' + result.id_komentara + '\">').append(result.date_posted)))
                        .append($('<tr>').append($('<td id=\"arr' + result.id_komentara + '\">').append(arrow)))
                        .append($('<tr>').append($('<td id=\"' + result.id_komentara + '\">').append(counter)));
                }
            });
        });
    }
    <?php
    if(isset($_SESSION["USER_ID"])) {
        ?>
        load_comments();
    <?php
    }?>

    function like_comment(id){

        /*$.get(`api_comment.php/comments/like/`+id,function(data){
            $('#'+data.id_komentara).text(data.number_likes);
        });*/

        $.ajax({
            url: 'api_comment.php/comments/like/'+id,
            type: 'PUT',
            success: function(data) {
                $('#'+data.id_komentara).text(data.number_likes);
            }
        });
    }

    function dislike_comment(id){
        /*$.get(`api_comment.php/comments/dislike/`+id,function(data){
            $('#'+data.id_komentara).text(data.number_likes);
        });*/

        $.ajax({
            url: 'api_comment.php/comments/dislike/'+id,
            type: 'PUT',
            success: function(data) {
                $('#'+data.id_komentara).text(data.number_likes);
            }
        });
    }

    function delete_comment(id){
        $.ajax({
            url: 'api_comment.php/comments/'+id,
            type: 'DELETE',
            success: function(data) {
                $('#name'+data.id_komentara).empty();
                $('#name'+data.id_komentara).remove();

                $('#desc'+data.id_komentara).empty();
                $('#desc'+data.id_komentara).remove();

                $('#date'+data.id_komentara).empty();
                $('#date'+data.id_komentara).remove();

                $('#'+data.id_komentara).empty();
                $('#'+data.id_komentara).remove();

                $('#lnk'+data.id_komentara).empty();
                $('#lnk'+data.id_komentara).remove();

                $('#end'+data.id_komentara).empty();
                $('#end'+data.id_komentara).remove();

                $('#arr'+data.id_komentara).empty();
                $('#arr'+data.id_komentara).remove();
            }
        });
    }
</script>

