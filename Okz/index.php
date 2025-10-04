<?php require_once './panel_header.php'; ?>

<style>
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

    .my-float {
        margin-top: 10px;
    }
</style>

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


        <div class="row">
            <div class="col-sm-8 col-md-8 col-lg-8">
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
                                    <img src="Admin/images/<?php echo $row["slider_image"]; ?>" width="100%" height="200px" alt="Slider">
                                    <div class="carousel-caption">
                                        <b style="font-size: 17px"> <?php echo $row['slider_title']; ?> </b>
                                    </div>     
                                </li>
                                <?php
                            } else {
                                ?>
                                <li><img src="Admin/images/<?php echo $row["slider_image"]; ?>" width="100%" height="200px" alt="Slider">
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

            <div class="col-sm-4 col-md-4 col-lg-3 col-lg-offset-1">
                <!-- block category -->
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
                                            <a href="index.php?category_id=<?php echo $categories_id; ?>#ok" title="Perfume &amp; Cologne">
                                                <span class="text"><?php echo $fetch["c_name"]; ?></span>
                                                <span class="count"><?php echo $count; ?></span>
                                            </a>
                                        </li>
                                    <?php } ?> 
                                </ul>
                            </div>
                            <div id="tab-guarantee" class="tab-panel">
                                <div class="block-guarantee">
                                    <ul class="categories">
                                        <?php
                                        $selection_brands = "select * from brand";
                                        $exe_brand = mysqli_query($link, $selection_brands);
                                        while ($fetch02 = mysqli_fetch_array($exe_brand)) {
                                            // Selecting amount start
                                            $brand_id = $fetch02["b_id"];
                                            $select_totalProduct_brand = "select * from new_products where p_brand = '$brand_id'";
                                            $totalProduct_exe02 = mysqli_query($link, $select_totalProduct_brand);
                                            $count02 = mysqli_num_rows($totalProduct_exe02);
                                            // Selecting amount End
                                            ?>
                                            <li>
                                                <a href="index.php?brand_id=<?php echo $brand_id; ?>#ok" title="Perfume &amp; Cologne">
                                                    <span class="text"><?php echo $fetch02["b_name"]; ?></span>
                                                    <span class="count"><?php echo $count02; ?></span>
                                                </a>
                                            </li>
                                        <?php } ?> 

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <a  class="whats-app" href="https://wa.me/92 348 542 9215" target="_blank">       <!--  15551234567 is international number put Your Whatapp number here -->
                    <i class="fa fa-whatsapp my-float"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<?php
//        $id = getIPAddress();
//        echo $id;
//Function for creating the script for cart
?>

<div class="container">
    <div class="row">
        <!-- block  host deals -->
        <div class="block block-hot-deals">
            <div class="block-head">
                <div class="block-title">
                    <div class="block-icon">
                        <img src="data/offers-icon.png" alt="store icon">
                    </div>
                    <div class="block-title-text text-sm">All </div>
                    <div class="block-title-text text-lg">Products</div>
                </div>
                <!--                <div class="block-countdownt">
                                    <span class="countdown-lastest" data-y="2016" data-m="10" data-d="1" data-h="00" data-i="00" data-s="00"></span>
                                </div>-->
            </div>
            <div class="block-inner">
                <ul class="products kt-owl-carousel" data-margin="20" data-loop="true" data-nav="true" data-responsive='{"0":{"items":1},"600":{"items":3},"1000":{"items":5}}'>
                    <?php
                    if (isset($_GET["category_id"])) {
                        $cat_id = $_GET["category_id"];
                        $product_selection_cat = "select * from new_products where p_categories = '$cat_id'";
                        $exe_product_cat = mysqli_query($link, $product_selection_cat);
                        if (mysqli_num_rows($exe_product_cat) > 0) {
                            while ($fetch_product_cat = mysqli_fetch_array($exe_product_cat)) {
                                ?>
                                <li class="product">
                                    <div class="product-container">
                                        <div class="product-left">
                                            <div class="product-thumb">
                                                <a class="product-img" href="MoreOnProduct.php?product_id=<?php echo $fetch_product_cat["p_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product_cat["p_image_01"]; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px" alt="Product"></a>
                                                <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product_cat["p_id"]; ?>" class="btn-quick-view">View More</a>
                                            </div>
                                        </div>
                                        <div class="product-right">
                                            <div class="product-name">
                                                <a href="#" id="ok"><?php echo $fetch_product_cat["p_title"]; ?></a>
                                            </div>
                                            <div class="price-box">
                                                <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_cat["p_price"]; ?> RS </span></span>

                                            </div>
                                            <div class="product-star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i>
                                            </div>
                                             <div class="product-button mb-10">
                                                <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_cat["p_id"]; ?>">Buy<span class="icon"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <?php
                            }
                        }
                    } elseif (isset($_GET["brand_id"])) {
                        $brand_id = $_GET["brand_id"];
                        $product_selection_brand = "select * from new_products where p_brand = '$brand_id'";
                        $exe_product_brand = mysqli_query($link, $product_selection_brand);
                        if (mysqli_num_rows($exe_product_brand) > 0) {
                            while ($fetch_product_brand = mysqli_fetch_array($exe_product_brand)) {
                                ?>
                                <li class="product">
                                    <div class="product-container">
                                        <div class="product-left">
                                            <div class="product-thumb">
                                                <a class="product-img" href="MoreOnProduct.php?product_id=<?php echo $fetch_product_cat["p_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product_brand["p_image_01"]; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px" alt="Product"></a>
                                                <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product_cat["p_id"]; ?>" class="btn-quick-view">View More</a>
                                            </div>
                                        </div>
                                        <div class="product-right">
                                            <div class="product-name">
                                                <a href="#"><?php echo $fetch_product_brand["p_title"]; ?></a>
                                            </div>
                                            <div class="price-box">
                                                <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_brand["p_price"]; ?> RS </span></span>

                                            </div>
                                            <div class="product-star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-half-o"></i>
                                            </div>
                                             <div class="product-button mb-10">
                                                <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_cat["id"]; ?>">Buy<span class="icon"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </li>

                                <?php
                            }
                        }
                    } elseif (isset($_POST["search_btn"])) {
                        $searchdata = $_POST["table_search"];
                        if (empty($searchdata)) {
                            $q = "select * from new_products";
                        } else {
                            $q = "select * from new_products where p_title like '%$searchdata%' or p_price like '%$searchdata%'";
                        }
                        $qok = mysqli_query($link, $q);
                        while ($fetch_product_search = mysqli_fetch_array($qok)) {
                            ?>

                            <li class="product">
                                <div class="product-container">
                                    <div class="product-left">
                                        <div class="product-thumb">
                                            <a class="product-img" href="MoreOnProduct.php?product_id=<?php echo $fetch_product_search["p_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product_search["p_image_01"]; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px" alt="Product"></a>
                                            <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product_search["p_id"]; ?>" class="btn-quick-view">View More</a>
                                        </div>
                                    </div>
                                    <div class="product-right">
                                        <div class="product-name">
                                            <a href="#"><?php echo $fetch_product_search["p_title"]; ?></a>
                                        </div>
                                        <div class="price-box">
                                            <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_search["p_price"]; ?> RS </span></span>

                                        </div>
                                        <div class="product-star">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-half-o"></i>
                                        </div>
                                         <div class="product-button mb-10">
                                            <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_search["p_id"]; ?>">Buy<span class="icon"></span></a>
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <?php
                        }
                    } else {
                        $product_selection = "select * from new_products";
                        $exe_product = mysqli_query($link, $product_selection);
                        if (mysqli_num_rows($exe_product) > 0) {
                            while ($fetch_product = mysqli_fetch_array($exe_product)) {
                                ?>


                                <li class="product">
                                    <div class="product-container">
                                        <div class="product-left">
                                            <div class="product-thumb">
                                                <a class="product-img" href="MoreOnProduct.php?product_id=<?php echo $fetch_product["p_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product["p_image_01"]; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px" alt="Product"></a>
                                                <a title="View More.." href="MoreOnProduct.php?product_id=<?php echo $fetch_product["p_id"]; ?>" class="btn-quick-view">View More</a>
                                            </div>
                                        </div>
                                        <div class="product-right">
                                            <div class="product-name">
                                                <a href="#"><?php echo $fetch_product["p_title"]; ?></a>
                                            </div>
                                            <div class="price-box">
                                                <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product["p_price"]; ?> RS </span></span>

                                            </div>
                                            <?php
                                            if (isset($_SESSION["employee_email"]) and isset($_SESSION["employee_password"])) {
                                                ?>
                                                <a href="product_rating.php?product_id=<?php echo $fetch_product['p_id']; ?>">
                                                    <div class="product-star">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-half-o"></i>
                                                    </div>
                                                </a>

                                            <?php } else { ?>
                                                <a href="product_rating.php?product_id=<?php echo $fetch_product['p_id']; ?>">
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
                                                <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product["p_id"]; ?>">Buy<span class="icon"></span></a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <?php
                            }
                        } else {
                            ?>
                            <p style="color: red;text-align: center">Sorry No Product has been added !</p>
                            <?php
                        }
                    }
                    ?>
                </ul>

            </div>

        </div>
        <!-- ./block hot deals -->


    </div>

    <!--All Product Image will show here--> 

    <!--  <div class="container">
        <div class="row">-->

    <h1>Product With Show More and Show Less Buttons</h1>



    <div class="block block-hot-deals">
        <div class="block-head">
            <div class="block-title">
                <div class="block-icon">
                    <img src="data/offers-icon.png" alt="store icon">                  
                </div>
                <div class="block-title-text text-sm">All </div>
                <div class="block-title-text text-lg">Products</div>
            </div>

        </div>
        <div class="block-inner">
            <div class="row">
                <?php
                $query_product_data = "select * from new_products";
                $run_product_data = mysqli_query($link, $query_product_data);
                while ($fetch_product_details = mysqli_fetch_array($run_product_data)) {
                    ?>
                    <div class="col-sm-3" >
                        <ul class="gallery">
                            <li><img src="Admin/Product_images/<?php echo $fetch_product_details['p_image_01']; ?>" style="max-width: 250px;max-height: 250px;height: 250px;width: 250px">



                                <div class="product-right">
                                    <div class="product-name">
                                        <a href="#"><?php echo $fetch_product_details["p_title"]; ?></a>
                                    </div>

                                    <div class="price-box">
                                        <span class="product-price"><span style="color:blue">Price &nbsp;&nbsp; <span style="color: red"><?php echo $fetch_product_details["p_price"]; ?> RS </span></span>

                                    </div>                  


                                     <div class="product-button mb-10">
                                        <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $fetch_product_details["p_id"]; ?>">Buy<span class="icon"></span></a>
                                    </div>
                                </div>


                            </li>

                        </ul>





                    </div>

                <?php } ?>


            </div>
            <div class="more" style="background-color: #6666ff">Show more</div>
            <div class="less" style="background-color: #ff4d4d">Show less</div>

        </div>
    </div>
</div>



<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
crossorigin="anonymous"></script>

<script>

    $(document).ready(function () {
        $('.gallery li:lt(4)').show();
        $('.less').hide();
        var items = 9;
        var shown = 4;
        $('.more').click(function () {
            $('.less').show();
            shown = $('.gallery li:visible').length + 4;
            if (shown < items) {
                $('.gallery li:lt(' + shown + ')').show(300);
            } else {
                $('.gallery li:lt(' + items + ')').show(300);
                $('.more').hide();
            }
        });
        $('.less').click(function () {
            $('.gallery li').not(':lt(4)').hide(300);
            $('.more').show();
            $('.less').hide();
        });
    });

</script>

<?php require_once './panel_footer.php'; ?>