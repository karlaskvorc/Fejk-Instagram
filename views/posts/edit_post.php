<?php $img_data = base64_encode($post->image);?>
<div class="container-fluid" >
    <h1>Edit post</h1>
    <img src="data:image/jpg;base64, <?php echo $img_data; ?>"/>
    <form action="?controller=posts&action=edit_post&id=<?php echo $post->id?>" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-4">
            </div>
            <div class="form-group text-center col-sm-4">
                <?php
                if($post->is_hidden == true){
                    ?>
                    <label>Unhide post?</label>
                    <input type="checkbox" id="check" name="check" value="Hide post?"/>
                    <?php
                }else{
                    ?>
                    <label>Hide post?</label>
                    <input type="checkbox" id="check" name="check" value="Hide post?"/>
                    <?php
                }
                ?>
            </div>
            <div class="col-sm-4">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4">
            </div>
            <div class="form-group text-center col-sm-4">
                <label>Description</label>
                <textarea name="desc" rows="5" cols="30"><?php echo $post->descr?></textarea>
            </div>
            <div class="col-sm-4">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4">
            </div>
            <div class="form-group text-center col-sm-4">
                <label>Tags</label>
                <textarea name="tags" rows="5" cols="30"><?php echo $string_tag?></textarea>
            </div>
            <div class="col-sm-4">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4">
            </div>
            <div class="form-radio text-center col-sm-4">
                <input type="submit" name="poslji" value="Edit"/>
            </div>
            <div class="col-sm-4">
            </div>
        </div>

    </form>
</div>


<div id="results">
    <table id="tets">

    </table>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function load_comments(){
        var id= <?php echo $_GET["id"]?> ;

        $.get("api_comment.php/comments/all/"+id,function(data) {
            console.log(data);
            //data = JSON.parse(data);

            data.forEach(function(result){

                var counter = result.number_likes;
                var kraj = '---------------------------------------';
                var link = '<label onclick=\"delete_comment('+ result.id_komentara +')\">Delete</label>';


                $("#tets")
                    .append($('<tr>').append($('<td id=\"end' + result.id_komentara + '\">').append(kraj)))
                    .append($('<tr>').append($('<td id=\"name' + result.id_komentara + '\">').append(result.user_name)))
                    .append($('<tr>').append($('<td id=\"desc' + result.id_komentara + '\">').append(result.descr)))
                    .append($('<tr>').append($('<td id=\"date' + result.id_komentara + '\">').append(result.date_posted)))
                    .append($('<tr>').append($('<td id=\"' + result.id_komentara + '\">').append(counter)))
                    .append($('<tr>').append($('<td id=\"lnk' + result.id_komentara + '\">').append(link)));
            });
        });
    }
    load_comments();

    function delete_comment(id){
        $.ajax({
            url: 'api_comment.php/comments/'+id,
            type: 'DELETE',
            success: function(data) {
                console.log("TU SAM");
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

            }
        });
    }
</script>

