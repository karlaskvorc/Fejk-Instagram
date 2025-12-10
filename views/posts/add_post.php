<div class="container-fluid" >
    <h1 class="post_somet">Post something :)</h1>
    <form action="?controller=posts&action=post_post" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-2">
            </div>
            <div class="form-group text-center col-md-8">
                <label for="image">Image</label>
                <input type="file" name="image"/>
            </div>
            <div class="col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-2">
            </div>
            <div class="form-group text-center col-md-4" >
                <label for="desc">Description</label>
            </div>
            <div class="form-group text-center col-md-4" >
                <textarea name="desc" rows="5" cols="30"></textarea>
            </div>
            <div class="col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-sm-2">
            </div>
            <div class="form-group text-center col-md-4">
                <label for="tags">Tags</label>
            </div>
            <div class="form-group text-center col-md-4">
                <textarea name="tags" rows="5" cols="30" required></textarea>
            </div>
            <div class="col-sm-2">
            </div>
        </div>



        <div class="row">
            <div class="col-sm-2">
            </div>
            <div class="form-radio text-center col-md-8">
                <input type="submit" name="poslji" value="post"/>
            </div>
            <div class="col-sm-2">
            </div>
        </div>

    </form>
</div>