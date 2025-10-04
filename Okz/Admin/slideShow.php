<?php require_once './admin_header.php'; ?>
<div class="content">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 offset-1">
                    
                    <?php
                            if (isset($_POST['add_slider'])) {
                                $slide_title = mysqli_real_escape_string($link, $_POST['slide_title']);
                                $slide_image = $_FILES['slide_image']['name'];
                                $image_size = $_FILES['slide_image']['size'];
//                                echo "File Name :" . $slide_image . "<br>";
//                                echo "File Size :" . $image_size . "<br>";
//                                exit();
                                $image_extension = pathinfo($slide_image, PATHINFO_EXTENSION);
//                                echo "IMAGE EXTENSION :" . $image_extension . "<br>";
//                                exit();
                                $image_extension = strtolower($image_extension);
//                                  echo "IMAGE EXTENSION :" . $image_extension . "<br>";
//                                  exit();
                                $path = "images/";
//                                 echo 'File tempory name'.$_FILES['sport_image']['tmp_name'];
//                                 exit();

                                if (empty($slide_title)) {
                                    ?>
                                    <div class="alert alert-danger alert-dismissible" role="alert">
                                        <button type="button" class="close text-white" style="padding-top: 23px" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <strong>Dear Admin!</strong> Slider Title Field is Required
                                    </div> 
                                    <?php
                                } else {
                                    // Step 2 : Create Query
                                    $q = "insert into slider(slider_title,slider_image) values('$slide_title','$slide_image')";

                                    //step 3 : Execute Query
                                    if (mysqli_query($link, $q) && move_uploaded_file($_FILES['slide_image']['tmp_name'], $path . $slide_image)) {
                                        ?>
                                        <div class="alert alert-success alert-dismissible show" role="alert">
                                            <strong>Dear Admin</strong> Slider And Title Are Added to database successfully 
                                            <button type="button" class="close text-white"  style="padding-top: 16px" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <?php
                                    } else {
                                        ?>
                                        <div class="alert alert-danger alert-dismissible show" role="alert">
                                            <strong>Dear Admin</strong> Slider Not Added to database successfully 
                                            <button type="button" class="close text-white"  style="padding-top: 16px" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <?php
                                    }
                                }
                            }
                            //  Code For SignUp Trainer End 
                            ?> 
                    
                    <form id="RegisterValidation" action="slideShow.php" method="post" enctype="multipart/form-data">
                        <div class="card ">
                            <div class="card-header card-header-warning card-header-icon">
                                <div class="card-icon">
                                    <i class="fa fa-plus fa-2x"></i>
                                </div>
                                <h4 class="card-title">Add Slide Show Here</h4>
                            </div>
                            <div class="card-body ">
                                <div class="form-group">
                                    <label for="exampleEmail" class="bmd-label-floating"> Slide Show Title </label>
                                    <input type="text" name="slide_title" class="form-control" id="exampleEmail" required="true">
                                </div>
                                <br>
                                <div>
                                    <label for="exampleEmail" class="bmd-label-floating"> Slide Show Image </label><br>
                                    <input type="file" name="slide_image" id="exampleEmail" required="true">
                                </div>
                            </div>
                            <div class="card-footer text-right">                               
                                <button type="submit" name="add_slider" class="btn btn-warning">Add Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div></div></div>

<?php require_once './admin_footer.php'; ?>