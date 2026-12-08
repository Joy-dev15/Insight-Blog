<?php
require_once __DIR__ . "/db_connect.php";
require_once __DIR__ . "/includes/auth.php";
require_admin($connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
    <!-- Boostrap csss-->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../font/css/fontawesome.min.css">
    <link rel="stylesheet" href="../https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- font awesome-->
    <link href="../font/css/fontawesome.css" rel="stylesheet">
    <link href="../font/css/brands.css" rel="stylesheet">
    <link href="../font/css/solid.css" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italianno&display=swap" rel="stylesheet">


    <!-- jQuery library -->
    <script src="../js/jquery.min.js"></script>
    <!-- Popper JS -->
    <script src="../js/popper.min.js"></script>
    <!-- Latest compiled JavaScript -->
    <script src="../js/bootstrap.min.js"></script>


</head>
<body>
    <!-- Page content -->
    <div class="content">
        <div class="container-fluid justify-content-center">
            <div class="row">
                <div class="col-sm-12 d-bd nav-page">
                    Dashboard
                </div>
                <!-- <div class="col-sm-12">
                    <div style="display: flex; justify-content:center;align-items:center;gap:1.5rem" class="row total-a-con ">
                        <div class="trouble"><span><i class="fas fa-clipboard-list"></i>post</span> <span class="num">120</span></div>
                        <div class="trouble"><span><i class="fa fa-clipboard-list"></i>categories</span> <span class="num">120</span></div>
                        <div class="trouble"><span><i class="fas fa-comment-dots"></i>comments</span> <span class="num">120</span></div>
                        <div class="trouble"><span><i class="fas fa-user"></i>users</span> <span class="num">120</span></div>      
                    </div>
                </div> -->
            </div>
            
            <div class="row">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <?php //if(isset($remove)) echo 'data deleted';?>
                            <table width= "800" border= "1" align= "center">
                                <tr>
                                    <td>SN</td>
                                    <td>NAME</td>
                                    <td>EMAIL</td>
                                    <td>delete</td>
                                    <td>view</td>
                                </tr>
                                    <tr>
                                        <td>1</td>
                                        <td>Lorem ipsum dolor</td>
                                        <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusanda</td>
                                        <td onClick="return confirm('do you want to delete')"><a href="">Delete</a></td>
                                        <td><a href="">View</a></td>
                                    </tr>

                            </table>
                        </div>
                    </div>
                </div>           
            </div>   
            <div class="row">
                <div class="col-sm-12"><a href="comments.php" class="btn btn-primary">COMMENTS</a></div>
            </div>       
        </div>
    </div>
</body>
</html>