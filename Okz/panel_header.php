<?php
require_once './connection.php';
ob_start();
session_start();
?>


<?php

// Function for getting the ip address Start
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

// Checking
//$ip = getIPAddress();  
//echo 'User Real IP Address - '.$ip;  
// Function for getting the ip address End
// // Note:- We Are Using local host so it local ip addres will 1 and when we upload it global then it will
// Give us that ip address provided by google workers  so 1 mean it's working fine  and zero mean it is not
// Working 
?>  



<!DOCTYPE html>
<html lang="en">

    <!-- Mirrored from html.kutethemes.com/edo/html/ by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Mar 2022 10:12:32 GMT -->
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="assets/css/reset.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/bootstrap/css/bootstrap.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/font-awesome/css/font-awesome.min.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/owl.carousel/owl.carousel.css" />
        <link rel="stylesheet" type="text/css" href="assets/lib/jquery-ui/jquery-ui.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/animate.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/global.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
        <link rel="stylesheet" type="text/css" href="assets/css/responsive.css" />
        <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
        <title>Online Kid Zone</title>
        <style>
            html {
            scroll-behavior: smooth;
          }
                  </style>
    </head>
    <body>
        <!-- header -->
        <header id="header">
            <!-- Top bar -->
            <div class="top-bar">
                <div class="container">
                    <div class="row">
                        <ul class="top-bar-link top-bar-link-left">
                            <li><i class="fa fa-phone"></i> Call us: +923349488900</li>
                            <li><i class="fa fa-exchange"></i> 30 Days Exchange Policy</li>
                        </ul>
                        <ul class="top-bar-link top-bar-link-right dot">
                            <li><a href="my_account.php">My Account</a></li>
                            <li><a href="cart.php">My Cart Products</a></li>
                            

                            <?php
                            if (isset($_SESSION["employee_email"]) && isset($_SESSION["employee_password"])) {
                                ?>
                                <li><a href="user_logout.php">LogOut</a></li>
                            <?php } else {
                                ?>
                                <li><a href="Login_registration.php">Admin Sign Up</a></li>
                                <li><a href="checkout.php">User Login</a></li>
                                <li><a  href="login.php">Admin Login</a></li>

                                <?php
                            }
                            ?>
                                <li><a href="about.php">About</a></li>






                        </ul>
                    </div>
                </div>
            </div>
            <!-- Top bar -->
            <div class="container">
                <!-- box header -->
                <div class="row">
                    <div class="box-header">
                        <div class="col-sm-12 col-md-12 col-lg-3"></div>
                        <div class="block-wrap-search col-sm-6 col-md-6 col-lg-5">
                            <div class="advanced-search box-radius">
                                <form class="form-inline" method="post" action="index.php">
                                    <div class="form-group search-category">
                                        <i class="fa fa-search" style="padding: 5px"></i>
                                    </div>
                                    <div class="form-group search-input">
                                        <input type="text" name="table_search" placeholder="Find Product name & price .">
                                    </div>
                                    <button type="submit" name="search_btn" class="btn-search"><i class="fa fa-search"></i></button>
                                </form>
                            </div>
                        </div>
                        <div class="wrap-block-cl col-sm-3 col-md-3 col-lg-2">

                        </div>
                        <div class="block-wrap-cart col-sm-3 col-md-3 col-lg-2">
                            <div class="iner-block-cart box-radius">
                                <a href="cart.html">
                                    <span class="total" >
                                        <?php
                                        $ip_address = getIPAddress();
                                        $total = 0;
                                        $select_price = "select * from cart where ip_address = '$ip_address'";
                                        $run_price = mysqli_query($link, $select_price);
                                        while ($records_price = mysqli_fetch_array($run_price)) {
                                            $pro_id = $records_price["p_id"]; // 3 , 6
                                            $pro_price = "select * from new_products where p_id = '$pro_id'";
                                            $run_pro_price = mysqli_query($link, $pro_price);
                                            while ($p_price = mysqli_fetch_array($run_pro_price)) {
                                                $product_price = array($p_price['p_price']); // 4100 , 300
                                                $value = array_sum($product_price); // 4100 + 300 = result
                                                $total += $value;
                                            }
                                        }
//                                        echo $total;
                                        ?>
                                        Total Rs: <span style="color:red"><?php print_r($total); ?></span> </span>
                                </a>
                            </div>
                            <div class="block-mini-cart">
                                <div class="mini-cart-content">
                                    <?php
//            Function for count the added item to cart start
//                                    function items_count() {
                                    if (isset($_GET["add_cart"])) {
                                        $ip_address = getIPAddress();
                                        $get_items = "select * from cart where ip_address = '$ip_address'";
                                        $run_items = mysqli_query($link, $get_items);
                                        $count_items = mysqli_num_rows($run_items);
                                    } else {
                                        $ip_address = getIPAddress();
                                        $get_items = "select * from cart where ip_address = '$ip_address'";
                                        $run_items = mysqli_query($link, $get_items);
                                        $count_items = mysqli_num_rows($run_items);
                                    }

//                                        echo $count_items;
//                                    }
//            Function for count the added item to cart end
                                    ?>
                                    <h5 class="mini-cart-head"><?php echo $count_items; ?> Items in my cart</h5>
                                    <div class="mini-cart-list">
                                        <ul>

                                            <?php
                                            if (isset($_GET["p_delid"])) {
                                                $product_ori_id = $_GET["p_delid"];

                                                $del_user_product = "delete from cart where p_id = '$product_ori_id' and ip_address = '$ip_address'";
                                                $run_product_code = mysqli_query($link, $del_user_product);
                                                if ($run_product_code) {
                                                    header("location:index.php");
                                                } else {
                                                    echo 'Error' . mysqli_error($link);
                                                }
                                            }
                                            ?>

                                            <?php
                                            $ip_address = getIPAddress();
                                            $select_miniSlide_show = "select * from cart where ip_address = '$ip_address'";
                                            $run_miniSlide_show = mysqli_query($link, $select_miniSlide_show);
                                            while ($fetch_miniSlide_show = mysqli_fetch_array($run_miniSlide_show)) {
                                                $productId_in_cart = $fetch_miniSlide_show['p_id'];
                                                $select_miniSlide_show_producttbl = "select * from new_products where p_id = '$productId_in_cart'";
                                                $run_miniSlide_show_pro = mysqli_query($link, $select_miniSlide_show_producttbl);
                                                while ($fetch_miniSlide_show_producttbl = mysqli_fetch_array($run_miniSlide_show_pro)) {
                                                    ?>
                                                    <li class="product-info">
                                                        <div class="p-left">
                                                            <a href="#" class="remove_link"></a>
                                                            <a href="MoreOnProduct.php?product_id=<?php echo $fetch_miniSlide_show_producttbl['p_id']; ?>">
                                                                <img class="img-responsive" src="Admin/Product_images/<?php echo $fetch_miniSlide_show_producttbl['p_image_01']; ?>" alt="Product">
                                                            </a>
                                                        </div>
                                                        <div class="p-right">
                                                            <p class="p-name">
                                                                <span style="display: inline-block;float: left"><?php echo $fetch_miniSlide_show_producttbl['p_title']; ?></span>
                                                                <a href="index.php?p_delid=<?php echo $fetch_miniSlide_show_producttbl['p_id']; ?>" style="display: inline-block;float: right;color: red;font-weight: bold">x</a>
                                                            </p> <br>
                                                            <!--<span style="clear: both"></span>-->
                                                            <p class="product-price">Rs: <?php echo $fetch_miniSlide_show_producttbl['p_price']; ?></p>

                                                            <p>Qty: 1</p>
                                                        </div>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                            ?>


                                        </ul>
                                    </div>
                                    <div class="toal-cart">
                                        <span>Total</span>
                                        <span class="toal-price pull-right">RS : <?php print_r($total); ?></span>
                                    </div>
                                    <div class="cart-buttons">
                                        <a href="cart.php" class="button-radius btn-check-out">Checkout<span class="icon"></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- ./box header -->                
            </div>
            <!-- main menu-->
            <div class="main-menu">
                <div class="container">
                    <div class="row">
                        <nav class="navbar" id="main-menu">
                            <div class="container-fluid">
                                <div class="navbar-header">
                                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                        <i class="fa fa-bars"></i>
                                    </button>
                                    <a class="navbar-brand" href="#">MENU</a>
                                </div>
                                <div id="navbar" class="navbar-collapse collapse">
                                    <ul class="nav navbar-nav">
                                        <li class="active"><a href="index.php">Home</a></li>
                                        <!--<li><a href="cart.php">My Cart items</a></li>-->
                                        <?php // if (!isset($_SESSION["employee_email"]) && !isset($_SESSION["employee_password"])) {  ?>
                                        <!--<li><a href="Login_registration.php">Sign Up</a></li>-->
                                        <!--<li><a href="checkout.php">Sign in</a></li>-->
                                        <?php // }  ?>
                                        <!--<li><a href="my_account.php">My Account</a></li>-->
                                        <!--<li><a href="">Contact us</a></li>-->

                                        <!--<li><a href="login.php">Admin Login</a></li>-->





                                        <?php
                                        $selection_categoreies = "select * from categories";
                                        $exe_categories = mysqli_query($link, $selection_categoreies);
                                        while ($fetch = mysqli_fetch_array($exe_categories)) {
                                            $category_id = $fetch['c_id'];
                                            ?>

                                            <li class="dropdown">
                                                <a href="index.php?category_id=<?php echo $category_id; ?>#ok" class="dropdown-toggle" data-toggle="dropdown"><?php echo $fetch["c_name"]; ?></a>
                                                <ul class="dropdown-menu mega_dropdown container-fluid">
                                                    <li class="block-container">
                                                        <ul class="block-megamenu-link">
                                                            <?php
                                                            $query_sub = "select * from sub_categories where category_id = '$category_id'";
                                                            $run_query_sub = mysqli_query($link, $query_sub);
                                                            while ($fetch_sub_category = mysqli_fetch_array($run_query_sub)) {
                                                                ?>
                                                                <li class="link_container"><a href="index.php?category_id=<?php echo $fetch_sub_category['category_id']; ?>#ok"><?php echo $fetch_sub_category['sub_category_name']; ?></a></li>
                                                                <?php } ?>
                                                        </ul>
                                                    </li>
                                                </ul> 
                                            </li>

                                        <?php } ?>



                                    </ul>
                                </div><!--/.nav-collapse -->
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
            <!-- ./main menu-->
        </header>
        <!-- ./header -->