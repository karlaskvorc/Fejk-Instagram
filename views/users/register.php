<div class="container-fluid" >
    <h1>Enter your information</h1>
    <form action="?controller=users&action=add_user" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="nickname" >Nickname:</label>
                <input type="text" name="nickname" class="form-control custom-cls" required>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="passw">Password:</label>
                <input type="password" name="passw" class="form-control custom-cls" required/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="repeat_pass">Repeat password:</label>
                <input type="password" name="repeat_pass" class="form-control custom-cls" required/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="email">Email:</label>
                <input type="text" onchange="check_mail()" name="email" id="email" class="form-control custom-cls" required>
                <label name="res" id="res"></label>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="name">Name:</label>
                <input type="text" name="name" class="form-control custom-cls">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="surname">Surname:</label>
                <input type="text" name="surname" class="form-control custom-cls">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="age">Age:</label>
                <input type="text" name="age" class="form-control custom-cls">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label for="mobile_num">Mobile number:</label>
                <input type="text" name="mobile_num" class="form-control custom-cls">
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">

            <div class="col-md-4 col-sm-2">
            </div>
            <div class="text-center col-md-4 col-sm-8">
                <input type="radio" id="male" name="male" value="male"/>
                <label for="male">Male</label><br>

                <input type="radio" id="female" name="female" value="female"/>
                <label for="female">Female</label><br>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-group text-center col-md-4 col-sm-8">
                <label>Upload image of yourself:</label>
                <input type="file" name="ff" id="ff"/>
            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-2">
            </div>
            <div class="form-radio text-center col-md-4 col-sm-8">
                <input type="submit" name="submit" value="Register!"/>

            </div>
            <div class="col-md-4 col-sm-2">
            </div>
        </div>

    </form>
</div>



<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    function check_mail(){
        var mail={access_key:'b4fa895069f90ab10be9219915bb29fd',email:$("#email").val(),smtp:1,format:1};
        $.get("http://apilayer.net/api/check",mail,function(data){
            console.log("tu sam3");
            if(data.format_valid==true){
                $("#res").empty();
                $("#res").append("<i class=\"fas fa-check\"></i>");
            }
            else {
                $("#res").empty();
                $("#res").append("<i class=\"fas fa-times\"></i>");
            }
        });
    }
</script>