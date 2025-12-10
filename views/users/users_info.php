<?php
$img_data = base64_encode($user->image);
?>
<div class="container-fluid">
    <div class="panel-heading">
        <h2><?php echo $user->nickname?></h2>
    </div>
    <div class="panel-heading">
        <img class="img-fluid" src="data:image/jpg;base64, <?php echo $img_data; ?>"/>
    </div>

    <div class="row">
        <div class="col-sm-6 text-sm-right">
            <label ><a href="?controller=users&action=users_photo&id=<?php echo $user->id?>"><i class="fas fa-images"></i></a></label>
        </div>
        <div class="col-sm-6 text-sm-left" >
            <label ><a href="?controller=users&action=users_info&id=<?php echo $user->id?>"><i class="fas fa-info"></i></a></label>
        </div>
    </div>

    <div class="infos">
        <table class="table table-sm">
            <tr>
                <td class="text-right align-middle">Name</td>
                <td class="text-left align-middle"><?php echo $user->name?></td>
            </tr>
            <tr>
                <td class="text-right align-middle">Surname</td>
                <td class="text-left align-middle"><?php echo $user->surname?></td>
            </tr>
            <tr>
                <td class="text-right align-middle">Mobile number</td>
                <td class="text-left align-middle"><?php echo $user->mobile_num?></td>
            </tr>
            <tr>
                <td class="text-right align-middle">Email</td>
                <td class="text-left align-middle"><?php echo $user->email?></td>
            </tr>
            <tr>
                <td class="text-right align-middle">Number of posts</td>
                <td class="text-left align-middle"><?php echo $user->number_posts?></td>
            </tr>
            <tr>
                <td class="text-right align-middle">Sex</td>
                <?php
                if($user->sex==1){
                    ?>
                    <td class="text-left align-middle">Female</td>
                    <?php
                }
                else{
                    ?>
                    <td class="text-left align-middle">Male</td>
                    <?php
                }
                ?>
            </tr>
            <tr>
                <td class="text-right align-middle">Age</td>
                <td class="text-left align-middle"><?php echo $user->age?></td>
            </tr>
        </table>
    </div>
    <div>
        <?php
        if(isset($_SESSION["USER_ID"])){
            if($_SESSION["USER_ID"]==$user->id){
                ?>
                <div>
                    <a href="?controller=users&action=change_user&id=<?php echo $user->id?>">Edit profile</a>
                </div>
                <div>
                    <a href="?controller=users&action=change_pass&id=<?php echo $user->id?>">Change password</a>
                </div>
                <div>
                    <a href="?controller=users&action=change_pic&id=<?php echo $user->id?>">Change profile picture</a>
                </div>
                <?php
            }
        }
        ?>
    </div>
</div>