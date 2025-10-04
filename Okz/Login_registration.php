<?php require_once './connection.php'; ?>
<?php

function getIPAddress() {
    //whether ip is from the share internet  
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    //whether ip is from the proxy  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
//whether ip is from the remote address  
    else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
?>
<!DOCTYPE html>
<html lang="en">

    <!-- Mirrored from html.kutethemes.com/edo/html/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Mar 2022 10:15:49 GMT -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="assets/lib/bootstrap/css/bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/font-awesome/css/font-awesome.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/owl.carousel/owl.carousel.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/jquery-ui/jquery-ui.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/animate.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/global.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/responsive.css" />
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
        <title>OKZ</title>
    </head>
    <body>
        <!-- header -->
        <header id="header">
            <!-- Top bar -->
            <div class="top-bar">
                <div class="container">
                    <div class="row">
                        <ul class="top-bar-link top-bar-link-left">
                            <li><i class="fa fa-phone"></i> Call us: 090 456 7823</li>
                            <li><i class="fa fa-exchange"></i> 30 Days Exchange Policy</li>
                        </ul>
                        <ul class="top-bar-link top-bar-link-right dot">
                            <li><a href="">My Account</a></li>
                            <li><a href="cart.php">Checkout</a></li>
                            <li><a href="checkout.php">Login</a></li>
                        </ul>
                    </div>
                </div>
            </div>
           
        </header>
        <!-- ./header -->
        <div class="container">
            <div class="row">
                <div class="block block-breadcrumbs">
                    <ul>
                        <li class="home">
                            <a href="index.php"><i class="fa fa-home"></i></a>
                            <span></span>
                        </li>
                        <a href="cart.php">                       
                            <li>Cart</li>
                        </a>

                        <li class="home">

                            <span></span>
                        </li>

                        <li><a href="checkout.php">Login</a></li>
                        <li class="home">

                            <span></span>
                        </li>
                        
                        

                        <li>User Registration</li>
                    </ul>
                </div>
                <div class="main-page">
                    <h1 class="page-title">Registration Here.</h1>
                    <div class="page-content checkout-page">

                        <div class="box-border">
                            <div class="row">

                                <div class="col-sm-10">
                                    <?php
                                    if (isset($_POST["Register"])) {
                                        $name = $_POST['name'];
                                        $contact = $_POST['contact'];
                                        $address = $_POST['address'];
                                        $email = $_POST['email'];
                                        $password = $_POST['password'];
                                        $c_image = $_FILES["image"]["name"];
                                        $c_ip = getIPAddress();
                                        $path = "customer_images/";

                                        $insertion = "insert into employees(name,contact,address,email,password,image,customer_ip)values('$name','$contact','$address','$email','$password','$c_image','$c_ip')";
                                        if (mysqli_query($link, $insertion) && move_uploaded_file($_FILES["image"]["tmp_name"],$path.$c_image)) {
                                            echo '<div class="alert alert-success alert-dismissible" role="alert">
                                                    <strong>Dear User!</strong> Your Account Has Been Created SuccessFully.
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                      <span aria-hidden="true">&times;</span>
                                                    </button>
                                                  </div>';
                                        } else {
                                            echo " Error".mysqli_error($link);
                                        }
                                    }
                                    ?>
                                    <form action="Login_registration.php" method="post" enctype="multipart/form-data">
                                        <h4>Register</h4>
                                        <p>Already registered? Please log in below: <a href="checkout.php">Login</a></p>
                                        <label>Name</label>
                                        <input type="text" name="name" required>
                                        <label>Contact</label>
                                        <input type="number" name="contact" required>
                                        <label>Address</label>
                                        <input type="text" name="address" required>
                                        <label>Email</label>
                                        <input type="text" name="email" required>
                                        <label>Password</label>
                                        <input type="password" name="password" required>
                                         <label>Profile Image</label>
                                         <input type="file" name="image" class="form-control" required>
                                        <button class="button" name="Register">Register Me Now</button>
                                        <a href="checkout.php">Login</a>
                                    </form>
                                </div>

                            </div>
                        </div>



                    </div>
                </div>
            </div>

        </div>
        
        <a href="#" class="scroll_top" title="Scroll to Top" style="display: inline;">Scroll</a>
        <script type="text/javascript" src="assets/lib/jquery/jquery-1.11.2.min.js"></script>
        <script type="text/javascript" src="assets/lib/bootstrap/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="assets/lib/jquery.bxslider/jquery.bxslider.min.js"></script>
        <script type="text/javascript" src="assets/lib/owl.carousel/owl.carousel.min.js"></script>
        <script type="text/javascript" src="assets/lib/jquery-ui/jquery-ui.min.js"></script>
        <!-- COUNTDOWN -->
        <script type="text/javascript" src="assets/lib/countdown/jquery.plugin.js"></script>
        <script type="text/javascript" src="assets/lib/countdown/jquery.countdown.js"></script>
        <!-- ./COUNTDOWN -->
        <script type="text/javascript" src="assets/js/jquery.actual.min.js"></script>
        <script type="text/javascript" src="assets/js/script.js"></script>
    </body>

    <!-- Mirrored from html.kutethemes.com/edo/html/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Mar 2022 10:15:49 GMT -->
</html>