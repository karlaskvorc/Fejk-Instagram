<DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css" integrity="sha384-9gVQ4dYFwwWSjIDZnLEWnxCjeSWFphJiwGPXr1jddIhOegiu1FwO5qRGvFXOdJZ4" crossorigin="anonymous">
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js" integrity="sha384-uefMccjFJAIv6A+rW+L4AHf99KvxDjWSu1z9VI8SKNVmz4sk7buKt/6v9KI65qnm" crossorigin="anonymous"></script>
        <script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
        <script defer src="https://use.fontawesome.com/releases/v5.0.10/js/all.js" integrity="sha384-slN8GvtUJGnv6ca26v8EzVaR9DC58QEwsIk9q1QXdCU8Yu8ck/tL/5szYlBbqmS+" crossorigin="anonymous"></script>
    <style>

        nav{
            background-color: #0C0032;
        }
        a:visited{
            color: #3500D3;
        }
        a:link{
            color: #3500D3;
        }

        body{
            background-color: black;
            color: white;
        }

        .posts{
            background-color: #1A1A1D;
            margin: 20px;
            padding: 5px;
            border: 5px solid #0C0032;
            border-radius: 7px;
        }

        .color_gray{
            background-color: #1A1A1D;
            margin: 20px;
            padding: 5px;
            border: 2px solid #0C0032;
            border-radius: 7px;
        }

        .posts_2{
            background-color: #1A1A1D;
            margin: 20px;
            padding: 5px;
            border: 5px solid #0C0032;
            border-radius: 7px;
        }

        .posts_3{
            background-color: #0e0036;
            margin: 20px;
            padding: 5px;
            border: 5px solid #0C0032;
            border-radius: 7px;
        }

        .infos{
            background-color: #1A1A1D;
            margin: 20px;
            padding: 5px;
            border: 5px solid #0C0032;
            border-radius: 7px;
        }

        button{
            background-color: transparent;
            color: white;
        }

        h1{
            color: #3500D3;
        }

        h2{
            color: #3500D3;
        }

        textarea{
            background-color: #1A1A1D;
            color: white;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;

            width: 100%;
        }


        input[type=submit]{
            background-color: #0C0032;
            color: white;
            padding: 10px;
            text-align: center;
            width: 100%;
            border-radius: 12px;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border: 2px solid #240090;
        }
        input[type=file]{
            background-color: #190061;
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            box-sizing: border-box;
            color: #3500D3;
            border: 2px solid #240090;
            outline: none;
            text-align: center;
            border-radius: 5px;

        }
        input[type=text],input[type=password] {
            background-color: #190061;
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            box-sizing: border-box;
            color: white;
            border: 2px solid #240090;
            outline: none;
        }
        input[type=text]:focus, input[type=password]:focus {
            background-color: #240090;
            color:white;
        }
        input[type=text]:hover, input[type=password]:hover,input[type=submit]:hover{
            background-color: #3500D3;
        }

        .navbar-toggler-icon{
           color: #3500D3;
        }

        @media (max-width: 643px) {
            .disappear {
                font-size: medium;
            }

            .post_somet{
                font-size: large;
            }
        }


    </style>
    </head>
    <body>
    <div class="container-fluid text-center">
        <nav class="navbar navbar-expand-sm navbar-custom">
            <a class="nav-link"  href="index.php"><i class="fab fa-instagram"></i></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="far fa-caret-square-down" style="color: #3500D3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <!-- SHOW ALL POSTS -->
                    <li class="nav-item">
                        <a class="nav-link" href="?controller=posts&action=show_all_posts">
                            <i class="fas fa-newspaper"></i>
                        </a>
                    </li>
                    <!-- SHOW ALL USERS -->
                    <li class="nav-item">
                        <a class="nav-link" href="?controller=users&action=show_all_users">
                            <i class="fas fa-users"></i>
                        </a>
                    </li>
                    <?php
                    if(isset($_SESSION["USER_ID"])){
                        ?>
                        <!-- ADD POST -->
                        <li class="nav-item">
                            <a class="nav-link" href="?controller=posts&action=add_post">
                                <i class="fas fa-plus-square"></i>
                            </a>
                        </li>
                        <!-- USER PROFILE -->
                        <li class="nav-item">
                            <a href='?controller=users&action=show_user&id=<?php echo $_SESSION["USER_ID"]; ?>'>
                                <i class="fas fa-user"></i>
                            </a>
                        </li>
                        <!-- SEARCH TAGS -->
                        <li class="nav-item">
                            <a href='?controller=tags&action=search'>
                                <i class="fas fa-tags"></i>
                            </a>
                        </li>
                        <?php
                    }?>
                </ul>
                <ul class="navbar-nav ml-auto"><?php
                    if(isset($_SESSION["USER_ID"])){
                        ?>
                        <!-- LOG OUT -->
                        <li class="nav-item">
                            <a class="nav-link "  href="?controller=users&action=logout">
                                <i class="fas fa-sign-out-alt"></i> Log out
                            </a>
                        </li>
                        <?php
                    }
                    else{
                        ?>
                        <!-- LOG IN -->
                        <li class="nav-item">
                            <a class="nav-link" href="?controller=users&action=login">
                                <i class="fas fa-sign-in-alt"></i> Log In
                            </a>
                        </li>
                        <!-- REGISTER -->
                        <li class="nav-item">
                            <a class="nav-link" href="?controller=users&action=register">
                                <i class="fas fa-registered"></i> Register
                            </a>
                        </li>
                        <?php
                    }
                    ?>
                </ul>
            </div>
        </nav>

        <div class="row">
            <?php require_once('routes.php'); ?>
        </div>

    </div>

    <footer class="container text-center justify-content-center">
        <p>Instagram</p>
    </footer>

    </body>
    </html>