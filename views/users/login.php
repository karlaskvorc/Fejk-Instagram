<div class="container-fluid" >
    <h1>Please log in</h1>
    <form action="?controller=users&action=log_user" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Nickname:</label>
                <input type="text" name="username"required />
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Password</label>
                <input type="password" name="password" required/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>


        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <input type="submit" name="poslji" value="Log in" /> <br/>

            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>
    </form>
</div>
