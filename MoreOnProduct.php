<?php require_once './panel_header.php'; ?>
<div class="container">
    <div class="row">
        <div class="block block-breadcrumbs">
            <ul>
                <li class="home">
                    <a href="index.php"><i class="fa fa-home"></i></a>
                    <span></span>
                </li>
                <li>Product Details</li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-4 col-md-3">
            <div class="block block-widget">
                <div class="block-head" style="background-color: rgba(255,0,0,0.5);color:whitesmoke">
                    <h5 class="widget-title">All CATEGORIES</h5>
                </div>
                <div class="block-inner" style="border: 1px solid rgba(255,0,0,0.2);">
                    <ul class="list-link">
                        <?php
                        $selection_categoreies = "select * from categories";
                        $exe_categories = mysqli_query($link, $selection_categoreies);
                        while ($fetch = mysqli_fetch_array($exe_categories)) {
                            ?>
                            <li><a href="all_categories_review.php?category_id=<?php echo $fetch['c_id']; ?>"><?php echo $fetch["c_name"]; ?></a></li>
                        <?php } ?> 
                    </ul>
                </div>
            </div>
            <?php
            $id = $_GET["product_id"];
            $product_selection = "select * from new_products where p_id = '$id'";
            $exe_product = mysqli_query($link, $product_selection);
            $fetch_product = mysqli_fetch_array($exe_product);
//                   $fetch_product['p_image_01'];
            ?>
            <div class="block block-widget">
                <div class="block-head" style="background-color: rgba(0,0,255,0.5);color:whitesmoke">
                    <h5 class="widget-title">All Images Of Post</h5>
                </div>
                <div class="block-inner">
                    <ul class="list-posts-widget">
                        <li>
                            <div class="post-thumb">
                                <?php
                                if ($fetch_product['p_image_01'] == NULL) {
                                    ?>
                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/no_img.jpg" alt="Blog"></a>  
                                <?php } else {
                                    ?>

                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product['p_image_01']; ?>" alt="Blog"></a>                                                 
                                <?php } ?>
                            </div>
                            <div class="post-info">
                                <h5 class="entry_title"><a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>">PIC 1</a></h5>
                                <div class="post-meta">
                                    <span class="date"><i class="fa fa-calendar"></i> 2024-08-05</span>

                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="post-thumb">
                                <?php
                                if ($fetch_product['p_image_02'] == NULL) {
                                    ?>
                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/no_img.jpg" alt="Blog"></a>  
                                <?php } else {
                                    ?>

                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product['p_image_02']; ?>" alt="Blog"></a>                                                 
                                <?php } ?>
                            </div>
                            <div class="post-info">
                                <h5 class="entry_title"><a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>">PIC 2</a></h5>
                                <div class="post-meta">
                                    <span class="date"><i class="fa fa-calendar"></i> 2024-08-05</span>

                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="post-thumb">
                                <?php
                                if ($fetch_product['p_image_03'] == NULL) {
                                    ?>
                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/no_img.jpg" alt="Blog"></a>  
                                <?php } else {
                                    ?>

                                    <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product['p_image_03']; ?>" alt="Blog"></a>                                                 
                                <?php } ?>
                            </div>
                            <div class="post-info">
                                <h5 class="entry_title"><a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>">PIC 3</a></h5>
                                <div class="post-meta">
                                    <span class="date"><i class="fa fa-calendar"></i> 2024-08-05</span>

                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>


        </div>
        <div class="col-sm-8 col-md-9">

            <div class="main-page" style="margin-left: 20px">
                <h1 class="page-title"><?php echo $fetch_product["p_title"]; ?></h1>
                <div class="page-content clearfix">
                    <article class="entry-detail">
                        <div class="entry-meta-data">
                            <span class="author">
                                <i class="fa fa-user"></i> 
                                by: Admin</span>
<!--                            <span class="cat">
                                <i class="fa fa-folder-o"></i>
                                <a href="#">News, </a>
                            </span>-->
<!--                            <span class="comment-count">
                                <i class="fa fa-comment-o"></i> 3
                            </span>-->
                            <span class="date"><i class="fa fa-calendar"></i> 2024-08-05 07:01:49</span>
<!--                            <span class="post-star">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-o"></i>
                                <span>(7 votes)</span>
                            </span>-->
                        </div>
                        <div class="entry-photo">
                            <?php
                            if ($fetch_product['p_image_01'] == NULL) {
                                ?>
                                <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/no_img.jpg" alt="Blog"></a>  
                            <?php } else {
                                ?>

                                <a href="MoreOnProduct.php?product_id=<?php echo $_GET["product_id"]; ?>"><img src="Admin/Product_images/<?php echo $fetch_product['p_image_01']; ?>" alt="Blog"></a>                                                 
                            <?php } ?>
                        </div>
                        <div class="entry-content clearfix" style="text-align: justify">
                            <p><?php echo $fetch_product["p_description"]; ?></p>
                        </div>

                         <div class="product-button mb-10">
                            <a class="button-radius btn-add-cart" title="Add to Cart" href="index.php?add_cart=<?php echo $_GET["product_id"]; ?>">Buy<span class="icon"></span></a>
                        </div>

                    </article>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once './panel_footer.php'; ?>