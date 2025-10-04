<?php require_once './admin_header.php'; ?>
<div class="content">
    <div class="content">
        <div class="container-fluid">



            <div class="row">
                <div class="col-md-12">

                    <!--  -->

                    <?php
                    if (isset($_GET["product_id"])) {
                        $product_id = $_GET["product_id"];
                        $del_brand = "delete from new_products where p_id = '$product_id'";

                        // Selecting old images start

                        $select_old_images = "select * from new_products where p_id = '$product_id'";
                        $exe_old_images = mysqli_query($link, $select_old_images);
                        $fetch_old_images = mysqli_fetch_array($exe_old_images);

                        $first_image_name = $fetch_old_images["p_image_01"] ?? "";
                        $second_image_name = $fetch_old_images["p_image_02"] ?? "";
                        $third_image_name = $fetch_old_images["p_image_03"] ?? "";

                        // print_r("First image [ $first_image_name ] , First image [ $second_image_name ], First image [ $third_image_name ]");
                        // Selecting old images End
                        // exit();

                        if (mysqli_query($link, $del_brand)) {
                            $first_image_name && unlink("Product_images/$first_image_name");
                            $second_image_name && unlink("Product_images/$second_image_name");
                            $third_image_name && unlink("Product_images/$third_image_name");
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Dear Admin!</strong> Brand Deleted SucessFully
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>';
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Dear Admin!</strong> Brand Not Deleted SucessFully
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>' . mysqli_error($link);
                        }
                    }
                    ?>


                    <?php
                    if (isset($_GET["msg"])) {
                        if ($_GET["msg"] == "update_record") {
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <strong>Dear Admin!</strong> Categories Updated SuccessFully.
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>';
                        }
                    }
                    ?>


                    <div class="card">
                        <div class="card-header card-header-primary card-header-icon">
                            <div class="card-icon">
                                <i class="fa fa-archive fa-2x"></i>
                            </div>
                            <h4 class="card-title">All Products</h4>
                        </div>
                        <div class="card-body">
                            <div class="toolbar">
                                <!--        Here you can write extra buttons/actions for the toolbar              -->
                            </div>
                            <div class="material-datatables">
                                <table id="datatables" class="table table-striped table-no-bordered table-hover" cellspacing="0" width="100%" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>P_Title</th>
                                            <th>P_Price</th>
                                            <th>P_Description</th>
                                            <th>P_Categories</th>
                                            <th>P_Brand</th>
                                            <th>P_Img_01</th>
                                            <th>P_Img_02</th>
                                            <th>P_Img_03</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sel_product = "select * from new_products";
                                        $sel_exe = mysqli_query($link, $sel_product);
                                        $sno = 1;
                                        while ($sel_fetch = mysqli_fetch_array($sel_exe)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $sno++; ?></td>
                                                <td><?php echo $sel_fetch[1]; ?></td>
                                                <td><?php echo $sel_fetch[2]; ?></td>
                                                <td><?php echo $sel_fetch[3]; ?></td>
                                                <td><?php
                                        $category_id = $sel_fetch[4];
                                        $selection_of_category = "select * from categories where c_id = '$category_id'";
                                        $selection_run = mysqli_query($link, $selection_of_category);
                                        $fetch_selection = mysqli_fetch_array($selection_run);

                                        echo $fetch_selection["c_name"];
                                            ?></td>
                                                <td><?php
                                                $brand_id = $sel_fetch[5];
                                                $selection_of_brand = "select * from brand where b_id = '$brand_id'";
                                                $selection_run = mysqli_query($link, $selection_of_brand);
                                                $fetch_selection = mysqli_fetch_array($selection_run);

                                                echo $fetch_selection["b_name"];
                                            ?></td>
                                                <td>
                                                    <img class="img" style="width: 100px; height: 100px; border-radius: 50%" src="Product_images/<?php echo $sel_fetch[8]; ?>" />
                                                </td>
                                                <td>
                                                    <img class="img" style="width: 100px; height: 100px; border-radius: 50%" src="Product_images/<?php echo $sel_fetch[9]; ?>" />
                                                </td>
                                                <td>
                                                    <img class="img" style="width: 100px; height: 100px; border-radius: 50%" src="Product_images/<?php echo $sel_fetch[10]; ?>" />
                                                </td>
                                                <td class="text-right">
                                                    <a href="update_product.php?upd_id=<?php echo $sel_fetch['p_id']; ?>" class="btn btn-link btn-warning btn-just-icon"><i class="material-icons">dvr</i></a>
                                                    <a href="edit_product.php?product_id=<?php echo $sel_fetch['p_id']; ?>" onclick=" return confirm('Are You Sure!')" class="btn btn-link btn-danger btn-just-icon"><i class="material-icons">close</i></a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- end content-->
                    </div>
                    <!--  end card  -->
                </div>
                <!-- end col-md-12 -->
            </div>
            <!-- end row -->




        </div>
    </div>
</div>

<?php require_once './admin_footer.php' ?>