<div class="container-fluid" >
    <form action="?controller=tags&action=search_tags" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-sm-4">
            </div>
            <div class="form-group text-center col-sm-4">
                <input type="text" name="search_this"/>
                <input type="submit" name="poslji" value="Search"/>
            </div>
            <div class="col-sm-4">
            </div>
        </div>
    </form>
</div>

<div class="container-fluid" >
    <h2>TOP 5</h2>
    <?php
    foreach($tags as $tag) {
        ?>
        <div>
            <a href="?controller=tags&action=search_first_tags&name=<?php echo implode(" ",$tag)?>"><?php echo implode(" ",$tag)?></a>
        </div>
        <?php
    }?>
</div>


