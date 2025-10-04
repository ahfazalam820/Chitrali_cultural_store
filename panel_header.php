<?php
require_once './connection.php';
ob_start();
session_start();
?>


<?php

// Function for getting the ip address Start
function getIPAddress()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// Initialize total variable
$total = 0;

// Get the IP address of the user
$ip_address = getIPAddress();

// Calculate the total price of items in the cart
$select_cart_items = "SELECT * FROM cart WHERE ip_address = '$ip_address'";
$run_cart_items = mysqli_query($link, $select_cart_items);

while ($cart_item = mysqli_fetch_array($run_cart_items)) {
    $product_id = $cart_item['p_id'];
    $select_product_price = "SELECT p_price FROM new_products WHERE p_id = '$product_id'";
    $run_product_price = mysqli_query($link, $select_product_price);
    while ($product = mysqli_fetch_array($run_product_price)) {
        $total += $product['p_price'];
    }
}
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
    <link rel="stylesheet" type="text/css" href="assets/jquery.smartmenus.bootstrap.css" />
    <link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
    <!-- new_font_FAmily -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Chitrali Cultural Store</title>
    <style>
        body {
            background-color: whitesmoke;
            /* background-image: url("assets/images/background image.webp"); */
            background-blend-mode: darken;
        }
        .mb-10{
            margin-bottom:10px;
        }
        html {
            scroll-behavior: smooth;
        }

        .whats-app {
            position: fixed;
            width: 50px;
            height: 50px;
            bottom: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 3px 4px 3px #999;
            left: 15px;
            z-index: 100;
        }


        .whats-app02 {
            width: 40px;
            height: 40px;
            bottom: 20px;
            vertical-align: middle;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 3px 4px 3px #999;
        }
        .myDiv{
                padding: 12px 4px;
                color:#000;
            }
    </style>


    <!-- Place this script in the <head> section or before the closing </body> tag -->
    <!-- <script>
    function updateCartTotal() {
    $.ajax({
        url: 'get_cart_total.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.error) {
                console.error(data.error);
            } else {
                $('#cart-total').text(data.total);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + ": " + error);
        }
    });
}

$(document).ready(function() {
    updateCartTotal();
    
    // Assuming you have a button to add items to the cart
    $('.add-to-cart').click(function() {
        // Perform the AJAX request to add the item to the cart
        // After successfully adding the item to the cart, update the cart total
        updateCartTotal();
    });
});

</script> -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Function to update the cart total
            function updateCartTotal() {
                $.ajax({
                    url: 'get_cart_total.php',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.total !== undefined) {
                            $('#cart-total').text(data.total);
                        } else {
                            console.error("Error fetching cart total:", data);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                    }
                });
            }

            // Initial call to set the cart total on page load
            updateCartTotal();

            // Update the cart total when an item is added to the cart
            $(".btn-add-cart").click(function(e) {
                e.preventDefault(); // Prevent the default link behavior
                var productId = $(this).data("id"); // Get the product ID from data-id attribute

                $.ajax({
                    url: 'add_to_cart.php', // Adjust path if necessary
                    type: 'GET',
                    data: {
                        add_cart: productId
                    },
                    success: function(response) {
                        console.log("Response from server:", response);
                        alert(response); // Display server response

                        // Update the cart total after adding the product
                        updateCartTotal();
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                    }
                });
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            function updateMiniCart() {
                $.ajax({
                    type: 'POST',
                    url: 'cart_handler.php',
                    data: {
                        action: 'update'
                    },
                    success: function(response) {
                        var data = JSON.parse(response);
                        $('#cart-item-count').text(data.count + ' Items in my cart');
                        $('#mini-cart-list').html(data.html);
                        $('#total-price').text('RS: ' + data.total);
                    }
                });
            }

            // Add to cart function
            $('.btn-add-cart').on('click', function() {
                var productId = $(this).data('id');
                $.ajax({
                    type: 'POST',
                    url: 'cart_handler.php',
                    data: {
                        action: 'add',
                        product_id: productId
                    },
                    success: function(response) {
                        var data = JSON.parse(response);
                        alert(data.message);
                        updateMiniCart();
                    }
                });
            });

            // Remove from cart function
            $(document).on('click', '.delete-link', function() {
                var productId = $(this).data('id');
                $.ajax({
                    type: 'POST',
                    url: 'cart_handler.php',
                    data: {
                        action: 'remove',
                        product_id: productId
                    },
                    success: function(response) {
                        var data = JSON.parse(response);
                        alert(data.message);
                        updateMiniCart();
                    }
                });
            });

            // Initial update of mini cart
            updateMiniCart();
        });
    </script>





</head>

<body>
    <!-- header -->
    <header id="header">
        <!-- Top bar -->
        <div class="top-bar">
            <div class="container">
                <div class="row myDiv">


                    <ul class="top-bar-link top-bar-link-left">
                        <!--<li><i class="fa fa-phone"></i> Call us: +923485429215</li>-->



                        <div class="dropdown" style="float:left">
                            <a class="btn dropdown-toggle" href="#" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="fa fa-list-alt text-primary"></i>&nbsp; <span style="color:black">Categories</span>
                                <span class="caret" style="color:black"></span>
                            </a>

                            <!-- This is the category place   -->
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                                <?php
                                $selection_categoreies = "select * from categories";
                                $exe_categories = mysqli_query($link, $selection_categoreies);
                                while ($fetch = mysqli_fetch_array($exe_categories)) {
                                    // Selecting amount start
                                    $categories_id = $fetch["c_id"];
                                    $select_totalProduct_category = "select * from new_products where p_categories = '$categories_id'";
                                    $totalProduct_exe = mysqli_query($link, $select_totalProduct_category);
                                    $count = mysqli_num_rows($totalProduct_exe);
                                    // Selecting amount End
                                ?>
                                    <li>
                                        <a href="all_categories_review.php?category_id=<?php echo $categories_id; ?>" title="Perfume &amp; Cologne">
                                            <span class="text"><i class="fa fa-arrow-right text-danger"></i> <?php echo $fetch["c_name"]; ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                          
                        


                      <!-- brand Coding -->

                      <div class="dropdown" style="float:right">
                            <a class="btn dropdown-toggle" href="#" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="fa fa-tag text-primary"></i>&nbsp; <span style="color:black">Brand</span>
                                <span class="caret" style="color:black"></span>
                            </a>

                            <!-- This is the category place   -->
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                                <?php
                                $selection_brand = "select * from brand";
                                $exe_brand = mysqli_query($link,  $selection_brand);
                                while ($fetch_brand = mysqli_fetch_array($exe_brand)) {
                                    // Selecting amount start
                                    $categories_id = $fetch_brand["b_id"];
                                    $select_totalProduct_category = "select * from new_products where p_categories = '$categories_id'";
                                    $totalProduct_exe = mysqli_query($link, $select_totalProduct_category);
                                    $count = mysqli_num_rows($totalProduct_exe);
                                    // Selecting amount End
                                ?>
                                    <li>
                                        <a href="all_categories_review.php?category_id=<?php echo $categories_id; ?>" title="Perfume &amp; Cologne">
                                            <span class="text"><i class="fa fa-arrow-right text-danger"></i> <?php echo $fetch_brand ["b_name"]; ?></span>
                                        </a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>




                    </ul>




                    <!-- <ul class="top-bar-link top-bar-link-right dot">
                            <li><a href="my_account.php"> <i class="fa fa-user" ></i>My Account</a></li>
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

                        </ul> -->
                    <ul class="top-bar-link top-bar-link-right dot">

                        <!-- <li><a href="cart.php"><i class="fa fa-shopping-cart"></i> My Cart Products</a></li> -->

                        <?php
                        if (isset($_SESSION["employee_email"]) && isset($_SESSION["employee_password"])) {
                            ?>
                                <li><a href="user_logout.php" class="btn btn-primary" style="padding-left: 25px;" ><i style="color:white" class="fa fa-sign-out"></i> LogOut</a></li>
                            <?php } else {
                            ?>
                                <li><a class="btn btn-primary" style="padding-left: 25px;" href="Login_registration.php"><i class="fa fa-user-plus" style="color:white"></i> User Sign Up</a></li>
                                <li><a class="btn btn-success" style="padding-left: 25px;"  href="checkout.php"><i class="fa fa-sign-in" style="color:white"></i> User Login</a></li>
                                <li><a href="login.php"><i class="fa fa-lock"></i> Admin Login</a></li>
                        <?php
                        }
                        ?>
                        <li><a style="padding-left: 25px;" class="btn btn-default" href="about.php"><i class="fa fa-info-circle"></i> About</a></li>


                        <li>

                            <?php
                            if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {
                                $email = $_SESSION["employee_email"];
                                $pass = $_SESSION["employee_password"];

                                $qry = "select * from employees where email = '$email' and password = '$pass'";
                                $run = mysqli_query($link, $qry);
                                $fetch = mysqli_fetch_array($run);


                                $img =  $fetch['image'];

                            ?>

                                <a href="my_account.php?editProfile"><img src="customer_images/<?php echo $img; ?>" style="width:30px;height:30px;border-radius: 50%;" />

                                    <?php echo $fetch['name'] ?></a>
                        </li>
                    <?php
                            }
                    ?>


                    </ul>



                </div>


                <hr>
            </div>
        </div>
        <!-- Top bar -->
        <div class="container">
            <!-- box header -->
            <div class="row">
                <!-- THis is for find product backgroud color -->
                <div class="box-header" style="margin-top: -15px;background-color: rgb(77, 166, 255);">
                    <div class="col-sm-12 col-md-12 col-lg-3">

                    </div>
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
                            <a href="cart.php">
                                <span class="total">
                                    <span id="total-price" class="cart-total">RS: <?php echo $total; ?></span>
                                </span>
                            </a>
                        </div>




                        <div class="block-mini-cart">
                            <div class="mini-cart-content">
                                <?php
                                $ip_address = getIPAddress();
                                $get_items = "SELECT * FROM cart WHERE ip_address = '$ip_address'";
                                $run_items = mysqli_query($link, $get_items);
                                $count_items = mysqli_num_rows($run_items);
                                ?>
                                <h5 class="mini-cart-head" id="cart-item-count"><?php echo $count_items; ?> Items in my cart</h5>
                                <div class="mini-cart-list">
                                    <ul id="mini-cart-list">
                                        <?php
                                        $select_miniSlide_show = "SELECT * FROM cart WHERE ip_address = '$ip_address'";
                                        $run_miniSlide_show = mysqli_query($link, $select_miniSlide_show);
                                        while ($fetch_miniSlide_show = mysqli_fetch_array($run_miniSlide_show)) {
                                            $productId_in_cart = $fetch_miniSlide_show['p_id'];
                                            $select_miniSlide_show_producttbl = "SELECT * FROM new_products WHERE p_id = '$productId_in_cart'";
                                            $run_miniSlide_show_pro = mysqli_query($link, $select_miniSlide_show_producttbl);
                                            while ($fetch_miniSlide_show_producttbl = mysqli_fetch_array($run_miniSlide_show_pro)) {
                                        ?>
                                                <li class="product-info">
                                                    <div class="p-left">
                                                        <a href="#" class="remove_link" data-id="<?php echo $fetch_miniSlide_show_producttbl['p_id']; ?>"></a>
                                                        <a href="MoreOnProduct.php?product_id=<?php echo $fetch_miniSlide_show_producttbl['p_id']; ?>">
                                                            <img class="img-responsive" src="Admin/Product_images/<?php echo $fetch_miniSlide_show_producttbl['p_image_01']; ?>" alt="Product">
                                                        </a>
                                                    </div>
                                                    <div class="p-right">
                                                        <p class="p-name">
                                                            <span style="display: inline-block;float: left"><?php echo $fetch_miniSlide_show_producttbl['p_title']; ?></span>
                                                            <a href="#" class="delete-link" data-id="<?php echo $fetch_miniSlide_show_producttbl['p_id']; ?>" style="display: inline-block;float: right;color: red;font-weight: bold">x</a>
                                                        </p>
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
       <div class="container">
        <div class="row">
            <div class="col-12">

            <div class="main-menu">
            <div class="container-fluid">
                <div class="row">
                    <!-- This is for navbar background color -->
                    <nav class="navbar" style="background-color:  rgb(77, 166, 255);" id="main-menu">
                        <div class="container-fluid">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <a class="navbar-brand" href="#">MENU</a>
                            </div>
                            <div id="navbar" class="navbar-collapse collapse">
                                <ul class="nav navbar-nav">
                                    <li class="active"><a style="color: white" href="index.php">Home <i class="fa fa-home"></i></a></li>
                                    <!--<li><a href="cart.php">My Cart items</a></li>-->
                                    <?php // if (!isset($_SESSION["employee_email"]) && !isset($_SESSION["employee_password"])) {  
                                    ?>
                                    <!--<li><a href="Login_registration.php">Sign Up</a></li>-->
                                    <!--<li><a href="checkout.php">Sign in</a></li>-->
                                    <?php // }  
                                    ?>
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

                                            <a style="color: white" href="all_categories_review.php?category_id=<?php echo $category_id; ?>" class="dropdown-toggle" data-toggle="dropdown"> <b> <?php echo $fetch["c_name"]; ?> <i class="caret"></i></b> </a>

                                            <ul class="dropdown-menu mega_dropdown container-fluid">

                                                <!--                                                    <li class="block-container">
                                                                                                            <ul class="block-megamenu-link">
                                                    <?php
                                                    $query_sub = "select * from new_products where p_categories = '$category_id'";
                                                    $run_query_sub = mysqli_query($link, $query_sub);
                                                    while ($fetch_sub_category = mysqli_fetch_array($run_query_sub)) {
                                                    ?>                                                                                                                                                     Here Bro                     <li class="link_container"><a href="all_categories_review.php?category_id=<?php echo $fetch_sub_category['p_categories']; ?>&product_id=<?php echo $fetch_sub_category["product_id"]; ?>"><?php echo $fetch_sub_category['sub_category_name']; ?></a></li>
                                                    <?php } ?>
                                                                                                            </ul>
                                                                                                        </li>-->
                                                <li class="block-container">
                                                    <ul class="block-megamenu-link">

                                                        <?php
                                                        $query_sub = "select * from sub_categories where category_id = '$category_id'";
                                                        $run_query_sub = mysqli_query($link, $query_sub);
                                                        while ($fetch_sub_category = mysqli_fetch_array($run_query_sub)) {
                                                        ?>
                                                            <li class="link_container"><a href="all_categories_review.php?category_id=<?php echo $fetch_sub_category['category_id']; ?>&sub_id=<?php echo $fetch_sub_category["id"]; ?>"><?php echo $fetch_sub_category['sub_category_name']; ?></a></li>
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

            </div>
        </div>
       </div>
        
        <!-- ./main menu-->
    </header>
    <!-- ./header -->