<?php require_once './admin_header.php';?>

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
    $p_title = $_POST["p_title"];
    $p_price = $_POST["p_price"];
    $p_description = $_POST["p_description"];
    $p_categories = $_POST["p_categories"];
    $p_brand = $_POST["p_brand"];
    $p_image_01 = $_FILES["p_image_01"]['name'];
    $p_image_02 = $_FILES["p_image_02"]['name'];
    $p_image_03 = $_FILES["p_image_03"]['name'];
    $path = "Product_images/";

    $product_insertion = "insert into new_products(p_title,p_price,p_description,p_categories,p_brand,p_image_01,p_image_02,p_image_03)values('$p_title','$p_price','$p_description','$p_categories','$p_brand','$p_image_01','$p_image_02','$p_image_03')";
    if (mysqli_query($link, $product_insertion) && move_uploaded_file($_FILES["p_image_01"]["tmp_name"], $path . $p_image_01) && move_uploaded_file($_FILES["p_image_02"]["tmp_name"], $path . $p_image_02) && move_uploaded_file($_FILES["p_image_03"]["tmp_name"], $path . $p_image_03)) {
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
                                    <label for="exampleEmail" class="bmd-label-floating"> Product Description *</label>
                                   <textarea name="p_description" class="form-control" id="" cols="20" rows="5"></textarea>
                                </div>


                                <select name="p_categories" class="selectpicker" data-style="select-with-transition" multiple title="Product Category" data-size="7">
                            <option disabled value="-1"> Multiple Options</option>
                          <?php
$select_categories = "select * from categories";
$select_exe = mysqli_query($link, $select_categories);

while ($fetch_cat = mysqli_fetch_array($select_exe)) {
    ?>

                                <option value="<?php echo $fetch_cat[0]; ?>"> <?php echo $fetch_cat[1]; ?> </option>

                                    <?php }?>

                          </select>


                          </select>
                          <select name="p_brand" class="selectpicker" data-style="select-with-transition" multiple title="Product Brand" data-size="10">
                          <option disabled value="-1"> Multiple Options</option>
                            <?php
$select_brand = "select * from brand";
$select_exe = mysqli_query($link, $select_brand);
while ($fetch_cat = mysqli_fetch_array($select_exe)) {
    ?>
                           <option value="<?php echo $fetch_cat[0]; ?>"><?php echo $fetch_cat[1]; ?></option>

                    <?php }?>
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

<?php require_once './admin_footer.php';?>