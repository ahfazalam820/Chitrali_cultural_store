<?php require_once './admin_header.php'; ?>

<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">



                <div class="col-md-10 offset-1">
                    <form id="RegisterValidation" enctype="multipart/form-data" action="add_product.php" method="post">
                        <div class="card ">
                            <div class="card-header card-header-success card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-plus fa-2x"></i>
                                </div>
                                <h4 class="card-title">Add New Product Here</h4>
                            </div>
                            <div class="card-body ">
                                <?php
                                if (isset($_POST["add_now"])) {
                                    $p_title = mysqli_real_escape_string($link, $_POST["p_title"]);
                                    $p_price = mysqli_real_escape_string($link, $_POST["p_price"]);
                                    $p_Quantity = mysqli_real_escape_string($link, $_POST["p_Quantity"]);
                                    $r_Quantity = mysqli_real_escape_string($link, $_POST["p_Quantity"]);
                                    $p_description = mysqli_real_escape_string($link, $_POST["p_description"]);
                                    $p_categories = mysqli_real_escape_string($link, $_POST["p_categories"]);
                                    $p_brand = mysqli_real_escape_string($link, $_POST["p_brand"]);
                                    $sub_cat =  $_POST["sub_cat"];
                                    $p_image_01 = $_FILES["p_image_01"]['name'];
                                    $p_image_02 = $_FILES["p_image_02"]['name'];
                                    $p_image_03 = $_FILES["p_image_03"]['name'];
                                    $path = "Product_images/";
                                    
                                 


                                    // Image01 New Name
                                    $newNameImage01 = time() . "_" . $p_image_01;


                                    // Image02 New Name
                                    $newNameImage02 = time() . "_" . $p_image_02;


                                    // Image03 New Name
                                    $newNameImage03 = time() . "_" . $p_image_03;
                                    if(empty($p_image_01) && empty($p_image_02)){

                                        
                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) &&  move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }

                                    }else if(empty($p_image_02) && empty($p_image_03)){

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }


                                       
                                    }else if(empty($p_image_01) && empty($p_image_03)){

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_02,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage02','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }
                                        
                                    }else if(empty($p_image_01) && empty($p_image_03) && empty($p_image_01)){

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }

                                    }else if(empty($p_image_02)){

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage03','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }

                                    }else if(empty($p_image_01)){

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage02','$newNameImage03','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }

                                    }else if(empty($p_image_03)){


                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage02','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }
                                       
                                    }else{

                                        $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage02','$newNameImage03','$sub_cat')";
                                        if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                                  <strong>Dear Admin!</strong> Product Added SuccessFully.
                                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                  </button>
                                                </div>';
                                        } else {
                                            echo 'Error ' . mysqli_error($link);
                                        }

                                    }





                                    // if(empty($p_image_01)) && empty($p_image_02)
                                    // {

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage02','$newNameImage03','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }else if(empty($p_image_02)){

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage03','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }else if(empty($p_image_03)){


                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage02','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }
                                       
                                    // }else if(empty($p_image_01) && empty($p_image_02)){

                                        
                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) &&  move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }else if(empty($p_image_02) && empty($p_image_03)){

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }else if(empty($p_image_01) && empty($p_image_03)){

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_02,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage02','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }
                                        
                                    // }else if(empty($p_image_01) && empty($p_image_03) && empty($p_image_01)){

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }else{

                                    //     $product_insertion = "insert into new_products(p_title,p_price,total_Quantity,remaining_Quantity,p_description,p_categories,p_brand,p_image_01,p_image_02,p_image_03,sub_categorory_id)values('$p_title','$p_price','$p_Quantity','$r_Quantity','$p_description','$p_categories','$p_brand','$newNameImage01','$newNameImage02','$newNameImage03','$sub_cat')";
                                    //     if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $newNameImage01) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $newNameImage02) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $newNameImage03)) {
                                    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                    //               <strong>Dear Admin!</strong> Product Added SuccessFully.
                                    //               <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    //                 <span aria-hidden="true">&times;</span>
                                    //               </button>
                                    //             </div>';
                                    //     } else {
                                    //         echo 'Error ' . mysqli_error($link);
                                    //     }

                                    // }



                                   
                                }
                                ?>

                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Title *</label>
                                    <input type="text" name="p_title"  class="form-control" id="exampleEmail" required="true">
                                </div>

                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Price *</label>
                                    <input type="number" name="p_price"  class="form-control" id="exampleEmail" required="true">
                                </div>
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Quantity *</label>
                                    <input type="number" name="p_Quantity"  class="form-control" id="exampleEmail" required="true">
                                </div>

                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Description *</label>
                                    <textarea name="p_description" class="form-control" id="" cols="20" rows="5"></textarea>
                                </div>


                                <select name="p_categories" class="selectpicker" data-style="select-with-transition"  title="Product Category" data-size="7">
                                    <option disabled value="-1">Options</option>
                                    <?php
                                    $select_categories = "select * from categories";
                                    $select_exe = mysqli_query($link, $select_categories);

                                    while ($fetch_cat = mysqli_fetch_array($select_exe)) {
                                        ?>

                                        <option value="<?php echo $fetch_cat[0]; ?>"> <?php echo $fetch_cat[1]; ?> </option>

                                    <?php } ?>

                                </select>


                                <select name="p_brand" class="selectpicker" data-style="select-with-transition"  title="Product Brand" data-size="10">
                                    <option disabled value="-1">Options</option>
                                    <?php
                                    $select_brand = "select * from brand";
                                    $select_exe = mysqli_query($link, $select_brand);
                                    while ($fetch_cat = mysqli_fetch_array($select_exe)) {
                                        ?>
                                        <option value="<?php echo $fetch_cat[0]; ?>"><?php echo $fetch_cat[1]; ?></option>

                                    <?php } ?>
                                </select>

                                
                                <select name="sub_cat" class="selectpicker" data-style="select-with-transition"  title="Sub Categories" data-size="10">
                                    <option disabled value="-1">Options</option>
                                    <?php
                                    $select_sub_catories = "select * from sub_categories";
                                    $select_exe_sub = mysqli_query($link, $select_sub_catories);
                                    while ($fetch_sub_cat = mysqli_fetch_array($select_exe_sub)) {
                                        ?>
                                        <option value="<?php echo $fetch_sub_cat[0]; ?>"><?php echo $fetch_sub_cat[2]; ?></option>

                                    <?php } ?>
                                </select>

                                <div class="row">

                                    <div class="col-md-4 col-sm-4">
                                        <h4 class="title">Image 01 </h4>
                                        <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                            <div class="fileinput-new thumbnail">
                                                <img src="assets/img/image_placeholder.jpg" alt="...">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                            <div>
                                                <span class="btn btn-rose btn-round btn-file">
                                                    <span class="fileinput-new">Select image</span>
                                                    <span class="fileinput-exists">Change</span>
                                                    <input type="file" name="p_image_01" />
                                                </span>
                                                <a href="#pablo" class="btn btn-danger btn-round fileinput-exists" data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <h4 class="title">Image 02 </h4>
                                        <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                            <div class="fileinput-new thumbnail">
                                                <img src="assets/img/image_placeholder.jpg" alt="...">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                            <div>
                                                <span class="btn btn-rose btn-round btn-file">
                                                    <span class="fileinput-new">Select image</span>
                                                    <span class="fileinput-exists">Change</span>
                                                    <input type="file" name="p_image_02" />
                                                </span>
                                                <a href="#pablo" class="btn btn-danger btn-round fileinput-exists" data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <h4 class="title">Image 03 </h4>
                                        <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                                            <div class="fileinput-new thumbnail">
                                                <img src="assets/img/image_placeholder.jpg" alt="...">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail"></div>
                                            <div>
                                                <span class="btn btn-rose btn-round btn-file">
                                                    <span class="fileinput-new">Select image</span>
                                                    <span class="fileinput-exists">Change</span>
                                                    <input type="file" name="p_image_03" />
                                                </span>
                                                <a href="#pablo" class="btn btn-danger btn-round fileinput-exists" data-dismiss="fileinput"><i class="fa fa-times"></i> Remove</a>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" name="add_now" class="btn btn-success">Add Now</button>
                            </div>
                        </div>
                    </form>
                </div>




            </div>

        </div>
    </div>
</div>

<?php require_once './admin_footer.php'; ?>