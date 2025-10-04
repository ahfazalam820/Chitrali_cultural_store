<?php require_once './admin_header.php';?>

<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">



            <div class="col-md-10 offset-1">
                    <form id="RegisterValidation" enctype="multipart/form-data" action="update_product.php?upd_id=<?php echo $_GET['upd_id']; ?>" method="post">
                        <div class="card ">
                            <div class="card-header card-header-warning card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-edit fa-2x"></i>
                                </div>
                                <h4 class="card-title">Update Product Here</h4>
                            </div>
                            <div class="card-body ">


<!-- Update Start -->

                            <?php
            if (isset($_POST["update_record"])) {

                $upd_id = $_GET["upd_id"];
                $p_title = $_POST["p_title"];
                $p_price = $_POST["p_price"];
                $p_description = $_POST["p_description"];
                $p_categories = $_POST["p_categories"];
                $p_brand = $_POST["p_brand"];

                // New Image Names Start
                
                $new_image_name_01 = $_FILES["p_image_01"]["name"];
                $new_image_name_02 = $_FILES["p_image_02"]["name"];
                $new_image_name_03 = $_FILES["p_image_03"]["name"];    

                 // New Image Names endk
              
            
                $path = "Product_images/";

                // this query is for selecting old imaga name start

                $old_image_name_query = "select * from new_products where p_id = '$upd_id'";
                $old_image_name_query_exe = mysqli_query($link, $old_image_name_query);

                $old_image_name_query_fetch = mysqli_fetch_array($old_image_name_query_exe);

                $old_image_01 = $old_image_name_query_fetch[6];
                $old_image_02 = $old_image_name_query_fetch[7];
                $old_image_03 = $old_image_name_query_fetch[8];                          
                // this query is for selecting old imaga name start


      


             

                    if (empty($new_image_name_01) && empty($new_image_name_02) && empty($new_image_name_03)) {
                        $query_without_image = "update new_products set p_title = '$p_title',p_price = '$p_price',p_description='$p_description',p_brand='$p_brand',p_categories='$p_categories' where p_id = '$upd_id'";
                        if(mysqli_query($link, $query_without_image)){
                          header('location:edit_product.php?msg=product_update');
                        }else{
                          echo "error".mysqli_error($link);
                        }
                       
                    }elseif(empty($new_image_name_02) && empty($new_image_name_03)){
                      $query_without_image_new01 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_description='$p_description',p_brand='$p_brand',p_categories='$p_categories',p_image_01='$new_image_name_01' where p_id = '$upd_id'";

                        if (mysqli_query($link, $query_without_image_new01) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $new_image_name_01) && unlink("Product_images/$old_image_01")) {
                            header('Location:edit_product.php?msg=update');
                        } else {
                          echo "Error".mysqli_error($link);
                        }
                    }elseif(empty($new_image_name_01) && empty($new_image_name_03)){
                      $query_without_image_new02 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_description='$p_description',p_brand='$p_brand',p_categories='$p_categories',p_image_02='$new_image_name_02' where p_id = '$upd_id'";

                        if (mysqli_query($link, $query_without_image_new02) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $new_image_name_02) && unlink("Product_images/$old_image_02")) {
                            header('Location:edit_product.php?msg=update');
                        } else {
                          echo "Error".mysqli_error($link);
                        }
                    }elseif(empty($new_image_name_01) && empty($new_image_name_02)){
                      $query_without_image_new03 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_description='$p_description',p_brand='$p_brand',p_categories='$p_categories',p_image_03='$new_image_name_03' where p_id = '$upd_id'";

                        if (mysqli_query($link, $query_without_image_new03) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $new_image_name_03) && unlink("Product_images/$old_image_03")) {
                            header('Location:edit_product.php?msg=update');
                        } else {
                          echo "Error".mysqli_error($link);
                        }
                    }elseif(empty($new_image_name_01)){
                      $query_without_image05 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_decription='$p_decription',p_brand='$p_brand',p_categories='$p_categories',p_image_02='$new_image_name_02',p_image_03='$new_image_name_03' where p_id = '$upd_id'";
    
                      if (mysqli_query($link, $query_without_image05) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $new_image_name_02) && unlink("product_images/$old_image_02") && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $new_image_name_03) && unlink("product_images/$old_image_03")) {
                        header('Location:edit_product.php?msg=update');
                          echo 'Error'.mysqli_error($link);
                      }
                    }elseif(empty($new_image_name_02)){
                      $query_without_image06 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_decription='$p_decription',p_brand='$p_brand',p_categories='$p_categories',p_image_01='$new_image_name_01',p_image_03='$new_image_name_03' where p_id = '$upd_id'";
    
                      if (mysqli_query($link, $query_without_image06) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $new_image_name_01) && unlink("product_images/$old_image_01") && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $new_image_name_03) && unlink("product_images/$old_image_03")) {
                        header('Location:edit_product.php?msg=update');
                          echo 'Error'.mysqli_error($link);
                      }
                    }elseif(empty($new_image_name_03)){
                      $query_without_image07 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_decription='$p_decription',p_brand='$p_brand',p_categories='$p_categories',p_image_01='$new_image_name_01',p_image_02='$new_image_name_02' where p_id = '$upd_id'";
    
                      if (mysqli_query($link, $query_without_image07) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $new_image_name_01) && unlink("product_images/$old_image_01") && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $new_image_name_02) && unlink("product_images/$old_image_02")) {
                        header('Location:edit_product.php?msg=update');
                          echo 'Error'.mysqli_error($link);
                      }
                    }else{
                      $query_without_image_new04 = "update new_products set p_title = '$p_title',p_price = '$p_price',p_description='$p_description',p_brand='$p_brand',p_categories='$p_categories',p_image_01='$new_image_name_01',p_image_02='$new_image_name_02',p_image_03='$new_image_name_03' where p_id = '$upd_id'";

                      if (mysqli_query($link, $query_without_image_new04) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $new_image_name_01) && unlink("Product_images/$old_image_01") && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $new_image_name_02) && unlink("Product_images/$old_image_02") && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $new_image_name_03) && unlink("Product_images/$old_image_03")) {
                          header('Location:edit_product.php?msg=update');
                      } else {
                        echo "Error".mysqli_error($link);
                      }

                    }
                
            }
            ?>

            
<!-- Update End -->



<?php
$upd_id = $_GET["upd_id"];
$select_product_data = "select * from new_products where p_id = '$upd_id'";
$exe_product_data = mysqli_query($link, $select_product_data);
$run = mysqli_fetch_array($exe_product_data);

?>

                            <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Title *</label>
                                    <input type="text" name="p_title"  class="form-control" id="exampleEmail" value="<?php echo $run['p_title']; ?>" required="true">
                                </div>

                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Price *</label>
                                    <input type="number" name="p_price" value="<?php echo $run[2]; ?>"   class="form-control" id="exampleEmail" required="true">
                                </div>

                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Description *</label>
                                   <textarea name="p_description" class="form-control" id="" cols="20" rows="5"><?php echo $run[3]; ?></textarea>
                                </div>


                                <select name="p_categories" class="selectpicker" data-style="select-with-transition" multiple title="Product Category" data-size="7">
                            <option disabled value="-1"> Multiple Options</option>
                          <?php
$select_categories = "select * from categories";
$select_exe = mysqli_query($link, $select_categories);

while ($fetch_cat = mysqli_fetch_array($select_exe)) {
    ?>

                                <option <?php
$categories_selected = $run["p_categories"];
    if ($categories_selected == $fetch_cat[0]) {?> selected <?php }?> value="<?php echo $fetch_cat[0]; ?>"> <?php echo $fetch_cat[1]; ?> </option>

                                    <?php }?>

                          </select>


                          </select>
                          <select name="p_brand" class="selectpicker" data-style="select-with-transition" multiple title="Product Brand" data-size="10">
                          <option disabled value="-1"> Multiple Options</option>
                            <?php
$select_brand = "select * from brand";
$select_exe_brand = mysqli_query($link, $select_brand);
while ($fetch_cat_brand = mysqli_fetch_array($select_exe_brand)) {
    ?>
                           <option <?php $brand_selected = $run["p_brand"];
    if ($brand_selected == $fetch_cat_brand[0]) {?> selected <?php }?>
                            value="<?php echo $fetch_cat_brand[0]; ?>"><?php echo $fetch_cat_brand[1]; ?></option>

                    <?php }?>
                          </select>

                            <div class="row">

                            <div class="col-md-4 col-sm-4">
                      <h4 class="title">Image 01 </h4>
                      <div class="fileinput fileinput-new text-center" data-provides="fileinput">
                        <div class="fileinput-new thumbnail">
                          <img src="Product_images/<?php echo $run['p_image_01']; ?>" alt="first_image"  style="max-height: 200px;max-width: 300px">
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
                        <img src="Product_images/<?php echo $run['p_image_02']; ?>" alt="second image"   style="max-height: 200px;max-width: 300px">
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
                        <img src="Product_images/<?php echo $run['p_image_03']; ?>" alt="Third Image" style="max-height: 200px;max-width: 300px">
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
                                <button type="submit" name="update_record" class="btn btn-warning">Update Now</button>
                            </div>
                        </div>
                    </form>
                </div>




            </div>

        </div>
    </div>
</div>

<?php require_once './admin_footer.php';?>