<?php
$img_data = base64_encode($user->image);
?>
<div class="container-fluid" >
    <h1 class="post_somet">Change profile picture</h1>
    <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data; ?>"/>

    <form action="?controller=users&action=new_pic&id=<?php echo $user_id; ?>" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Upload a new image of yourself:</label>
                <input type="file" name="ff" id="ff"/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <input type="submit" name="submit" value="Change picture"/>

            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>
    </form>
</div>