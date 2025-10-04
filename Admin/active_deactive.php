<?php require_once './admin_header.php';?>
<div class="content">
  <div class="content">
    <div class="container-fluid">



      <div class="row">
        <div class="col-md-12">

        
<?php 
        if(isset($_GET["id_active"])){
            $active_id =  $_GET["id_active"];
                                 $active_query = "update new_products set P_status = 1 where p_id = '$active_id' ";
                                if($activ_exe =  mysqli_query($link,$active_query)){
                                 echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                 <strong>Dear Admin!</strong> Product Activated SuccessFully.
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                   <span aria-hidden="true">&times;</span>
                                 </button>
                               </div>';
                                }else{
                                 echo 'Error'.mysqli_error($link);
                                }
 
         }



         if(isset($_GET["id_deactive"])){
            $deactive_id =  $_GET["id_deactive"];
                                 $deactive_query = "update new_products set P_status = 0 where p_id = '$deactive_id' ";
                                if($deactiv_exe =  mysqli_query($link,$deactive_query)){
                                 echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                 <strong>Dear Admin!</strong> Product DeActivated SuccessFully.
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                   <span aria-hidden="true">&times;</span>
                                 </button>
                               </div>';
                                }else{
                                 echo 'Error'.mysqli_error($link);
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
                      <th class="text-right">Status</th>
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
                            <?php
if ($sel_fetch["P_status"] == 0) {
        ?>

                          <a href="active_deactive.php?id_active=<?php echo $sel_fetch['p_id']; ?>" class="btn btn-primary btn-sm">Active</a>
                                        <?php

    } else {
        ?>
  <a a href="active_deactive.php?id_deactive=<?php echo $sel_fetch['p_id']; ?>" class="btn btn-danger btn-sm">Deactive</a>

                                        <?php

    }
    ?>
                        </td>
                      </tr>
                    <?php }?>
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

<?php require_once './admin_footer.php'?>