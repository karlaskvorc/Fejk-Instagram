<div class="container-fluid" >
    <h2 class="post_somet">Change password</h2>
    <form action="?controller=users&action=new_pass&id=<?php echo $user_id; ?>" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Name</label>
                <input type="text" name="name" required /> <br/></td>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Current password:</label>
                <input type="password" name="opassword" required />
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>New password</label>
                <input type="password" name="password" required/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Repeat new password</label>
                <input type="password" name="rpassword" required/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>


        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-radio text-center col-md-4 col-sm-8">
                <input type="submit" name="poslji" value="Change password" /> <br/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>
    </form>
</div>
