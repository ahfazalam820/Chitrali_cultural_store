<?php require_once './panel_header.php'; ?>

<link rel="stylesheet" href="assets/css/more_images_style.css">
<div class="container">
    <div class="row">
        <?php
        if (isset($_GET["add_cart"])) {
            $ip_address = getIPAddress();
            $p_id = $_GET["add_cart"];

            // Specific user with specific id address Code and add product only once
            $check = "select * from cart where ip_address='$ip_address' and p_id = '$p_id'";
            $run_check = mysqli_query($link, $check);
            if (mysqli_num_rows($run_check) > 0) {
                echo "";       // Mean page will refresh and nothing will add
            } else {
                $cart_insert = "insert into cart(p_id,ip_address)values('$p_id','$ip_address')";
                $run_cart_insert = mysqli_query($link, $cart_insert);
                header("location:index.php");
            }
        }
        ?>
        <div class="col-sm-12 col-md-12 col-lg-12">
            <?php
            $query_slide = mysqli_query($link, "select * from slider");
            $count = mysqli_num_rows($query_slide); // 4
//                    echo "row count are : ".$count;
            ?>
            <!-- Home slide -->
            <div class="block block-slider">
                <ul class="home-slider kt-bxslider">
                    <?php
                    for ($i = 1; $i <= $count; $i++) {
                        $row = mysqli_fetch_array($query_slide);
                        ?>
                        <?php
                        if ($i == "1") {
                            ?>
                            <li class="active">
                                <img src="Admin/images/<?php echo $row["slider_image"]; ?>"  style="max-height:400px" width="100%" height="200px" alt="Slider">
                                <div class="carousel-caption">
                                    <b style="font-size: 17px"> <?php echo $row['slider_title']; ?> </b>
                                </div>     
                            </li>
                            <?php
                        } else {
                            ?>
                            <li><img src="Admin/images/<?php echo $row["slider_image"]; ?>" width="100%" style="max-height: 400px" height="300px" alt="Slider">
                                <div class="carousel-caption">
                                    <b  style="font-size: 17px"> <?php echo $row['slider_title']; ?> </b>
                                </div>
                            </li>                            
                            <?php
                        }
                        ?>
                    <?php } ?>
                </ul>
            </div>                        
        </div>
        <!--
                    <div class="col-sm-4 col-md-4 col-lg-3 col-lg-offset-1">
                         block category 
                        <div class="block block-category">
                            <div class="block-head">
                                <ul class="nav-tab">
                                    <li class="active"><a data-toggle="tab" href="#tab-categories">categories</a></li>
                                    <li><a data-toggle="tab" href="#tab-guarantee">Brands</a></li>
                                </ul>
                            </div>
                            <div class="block-inner">
                                <div class="tab-container">
                                    <div id="tab-categories" class="tab-panel active">
                                        <ul class="categories">
        <?php
//                                    $selection_categoreies = "select * from categories";
//                                    $exe_categories = mysqli_query($link, $selection_categoreies);
//                                    while ($fetch = mysqli_fetch_array($exe_categories)) {
        // Selecting amount start
//                                        $categories_id = $fetch["c_id"];
//                                        $select_totalProduct_category = "select * from new_products where p_categories = '$categories_id'";
//                                        $totalProduct_exe = mysqli_query($link, $select_totalProduct_category);
//                                        $count = mysqli_num_rows($totalProduct_exe);
        // Selecting amount End
        ?>
                                                <li>
                                                    <a href="all_categories_review.php?category_id=<?php echo $categories_id; ?>" title="Perfume &amp; Cologne">
                                                        <span class="text"><?php // echo $fetch["c_name"];     ?></span>
                                                        <span class="count"><?php // echo $count;     ?></span>
                                                    </a>
                                                </li>
        <?php // } ?> 
                                        </ul>
                                    </div>
                                    <div id="tab-guarantee" class="tab-panel">
                                        <div class="block-guarantee">
                                            <ul class="categories">
        <?php
//                                        $selection_brands = "select * from brand";
//                                        $exe_brand = mysqli_query($link, $selection_brands);
//                                        while ($fetch02 = mysqli_fetch_array($exe_brand)) {
        // Selecting amount start
//                                            $brand_id = $fetch02["b_id"];
//                                            $select_totalProduct_brand = "select * from new_products where p_brand = '$brand_id'";
//                                            $totalProduct_exe02 = mysqli_query($link, $select_totalProduct_brand);
//                                            $count02 = mysqli_num_rows($totalProduct_exe02);
        // Selecting amount End
        ?>
                                                    <li>
                                                        <a href="index.php?brand_id=<?php // echo $brand_id;     ?>#Yes_go_go" title="Perfume &amp; Cologne">
                                                            <span class="text"><?php // echo $fetch02["b_name"];     ?></span>
                                                            <span class="count"><?php // echo $count02;     ?></span>
                                                        </a>
                                                    </li>
        <?php // } ?> 
        
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <a  class="whats-app" href="https://wa.me/92 348 542 9215" target="_blank">         15551234567 is international number put Your Whatapp number here 
                            <i class="fa fa-whatsapp my-float"></i>
                        </a>
                    </div>-->


    </div>
</div>

<?php
//        $id = getIPAddress();
//        echo $id;
//Function for creating the script for cart
?>
<div class="container">
    <div class="row">
        <div class="block block-hot-deals">
            <div class="block-head" style="background-color: rgba(255,0,0,0.5);">
                <div class="block-title">
                    <div class="block-icon">
                        <img src="data/offers-icon.png" alt="store icon">                  
                    </div>
                    <div class="block-title-text text-sm">All </div>
                    <div class="block-title-text text-lg">Products</div>
                </div>

            </div>
            <div class="block-inner" style="border: 1px solid rgba(255,0,0,0.2);">
                <div class="row" style="padding: 20px;">
                    
                    
                    <?php
                        if (isset($_POST["search_btn"])) {
                             $searchdata = $_POST["table_search"];
                        if (empty($searchdata)) {
                            $q = "select * from new_products";
                        } else {
                            $q = "select * from new_products where p_title like '%$searchdata%' or p_price like '%$searchdata%'";
                        }
                        $qok = mysqli_query($link,$q);
                        while ($fetch_product_search = mysqli_fetch_array($qok)) {
                        //    echo "<pre>";
                        //     print_r($fetch_product_search);
                        //     exit();
                    ?>
                    
                    
                   



                    <div class="col-sm-3" style="margin-bottom:0px;">
                            <ul class="gallery">
                                <li>                                  
                                    <div class="product-thumb">
                                        <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product_search["p_id"]; ?>" class="product">
                                            <img src="Admin/Product_images/<?php echo $fetch_product_search['p_image_01']; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px">
                                        </a>
                                    </div>
                                    <div class="product-right">
                                        <div class="product-name">
                                            <a href="#"><?php echo $fetch_product_search["p_title"]; ?></a>
                                        </div>

                                        <div class="price-box">
                                            <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_search["p_price"]; ?> RS </span></span>
                                        </div> 

                                        <?php
                                        if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {
                                            ?>
                                            <a href="product_rating.php?product_id=<?php echo $fetch_product_search['p_id']; ?>">
                                                <div class="product-star">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-half-o"></i>
                                                </div>
                                            </a>

                                        <?php } else { ?>
                                            <a href="product_rating.php?product_id=<?php echo $fetch_product_search['p_id']; ?>">
                                                <div class="product-star">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-half-o"></i>
                                                </div>
                                            </a>
                                        <?php } ?>




                                         <div class="product-button mb-10">
                                            <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_search["p_id"]; ?>">Buy<span class="icon"></span></a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>







                    
                    
                    
                        <?php

                        
                        
                        }

                        

                        }else{ ?>
                    
                    
                    
                    <?php
                    $query_product_data = "select * from new_products";
                    $run_product_data = mysqli_query($link, $query_product_data);
                    while ($fetch_product_details = mysqli_fetch_array($run_product_data)) {
                        ?>
                        <div class="col-sm-3" style="margin-bottom:0px;">
                            <ul class="gallery">
                                <li>                                  
                                    <div class="product-thumb">
                                        <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product_details["p_id"]; ?>" class="product">
                                            <img src="Admin/Product_images/<?php echo $fetch_product_details['p_image_01']; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px">
                                        </a>
                                    </div>
                                    <div class="product-right">
                                        <div class="product-name">
                                            <a href="#"><?php echo $fetch_product_details["p_title"]; ?></a>
                                        </div>

                                        <div class="price-box">
                                            <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_details["p_price"]; ?> RS </span></span>
                                        </div> 

                                        <?php
                                        if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {
                                            ?>
                                            <a href="product_rating.php?product_id=<?php echo $fetch_product_details['p_id']; ?>">
                                                <div class="product-star">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-half-o"></i>
                                                </div>
                                            </a>

                                        <?php } else { ?>
                                            <a href="product_rating.php?product_id=<?php echo $fetch_product_details['p_id']; ?>">
                                                <div class="product-star">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-half-o"></i>
                                                </div>
                                            </a>
                                        <?php } ?>




                                         <div class="product-button mb-10">
                                            <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_details["p_id"]; ?>">Buy<span class="icon"></span></a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <?php } } ?>
                
                    </div>
                <div class="more"  style="background-color: rgba(255,0,0,0.7);width: 20%;padding: 15px;margin: auto;clear: both;">Show more <i class="fa fa-long-arrow-right"></i></div>
                <!--<div class="less" style="background-color: #ff4d4d">Show less</div>-->

            </div>
        </div>
    </div>
</div>
<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
crossorigin="anonymous"></script>
<script>

    $(document).ready(function () {
        $('.gallery li:lt(8)').show();
        $('.less').hide();
        var items = 2000;
        var shown = 8;
        $('.more').click(function () {
            $('.less').show();
            shown = $('.gallery li:visible').length + 8;
            if (shown < items) {
                $('.gallery li:lt(' + shown + ')').show(300);
            } else {
                $('.gallery li:lt(' + items + ')').show(4);
                $('.more').hide();
            }
        });
//        $('.less').click(function () {
//            $('.gallery li').not(':lt(4)').hide(4);
//            $('.more').show();
//            $('.less').hide();
//        });
    });

</script>

<?php require_once './panel_footer.php'; ?>