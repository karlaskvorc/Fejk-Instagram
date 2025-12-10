<div class="container-fluid" >
    <h1 class="post_somet">Change info</h1>
    <form action="?controller=users&action=edit_user&id=<?php echo $user->id; ?>" method="post" enctype="multipart/form-data">

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="nickname" >Nickname:</label>
                <input type="text" name="nickname" required value="<?php echo $user->nickname?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="email">Email:</label>
                <input type="text" name="email" class="form-control custom-cls" required value="<?php echo $user->email?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="name">Name:</label>
                <input type="text" name="name" class="form-control custom-cls" value="<?php echo $user->name?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="surname">Surname:</label>
                <input type="text" name="surname" class="form-control custom-cls" value="<?php echo $user->surname?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="age">Age:</label>
                <input type="text" name="age" class="form-control custom-cls" value="<?php echo $user->age?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="mobile_num">Mobile number:</label>
                <input type="text" name="mobile_num" class="form-control custom-cls" value="<?php echo $user->mobile_num?>">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <?php
                if($user->sex == true){
                    ?>
                    <input type="radio" id="male" name="male" value="male">
                    <label for="male">Male</label><br>
                    <input type="radio" id="female" name="female" value="female" checked>
                    <label for="female">Female</label><br>
                    <?php
                }
                else{
                    ?>
                    <input type="radio" id="male" name="male" value="male" checked>
                    <label for="male">Male</label><br>
                    <input type="radio" id="female" name="female" value="female" >
                    <label for="female">Female</label><br>
                    <?php
                }
                ?>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-radio text-center col-md-4 col-sm-8">
                <input type="submit" name="submit" value="Change"/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>
    </form>
</div>