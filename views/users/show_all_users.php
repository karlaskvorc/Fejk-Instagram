<div class="container-fluid text-center" >
    <div class="row text-center">
        <div class="col-sm-6 text-sm-right ">
            <h1 class="disappear">Nickname</h1>
        </div>
        <div class="col-sm-6 text-sm-left disappear">
            <h1 class="disappear">Email</h1>
        </div>
    </div>

    <div class="row color_gray">
        <?php foreach($users as $user){?>
            <div class="col-sm-6 text-sm-right">
                <a href='?controller=users&action=show_user&id=<?php echo $user->id?>'><?php echo $user->nickname?>
                    <span class="badge badge-light"><?php echo $user->number_posts?></span></a>
            </div>
            <div class="col-sm-6 text-sm-left">
                <p><?php echo $user->email?></p>
            </div>
        <?php
        }
        ?>
    </div>
</div>
