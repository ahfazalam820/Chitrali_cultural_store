<?php require_once './admin_header.php'; ?>
<div class="content">
  <div class="content">
    <div class="container-fluid">



      <div class="row">
        <div class="col-md-12">

       

          <div class="card">
            <div class="card-header card-header-primary card-header-icon">
              <div class="card-icon">
                  <i class="fa fa-sliders fa-3x"></i>
              </div>
              <h4 class="card-title">All Sliders</h4>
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
                                        <th>Title</th>
                                        <th>Sport Image</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                  </thead>
                  
                  <tbody>
                   <?php
                                    $res = mysqli_query($link, "select * from slider");
                                    $count = mysqli_num_rows($res);
                                    $sno = 1;
                                    if ($count > 0) {
                                        while ($fetch = mysqli_fetch_array($res)) {
                                            ?> 
                      <tr>
                                                <td>
                                                    <label><?php echo $sno++; ?></label>   
                                                </td>
                                                <td><b style="color: blue"><?php echo $fetch['slider_title']; ?></b></td>
                                                <td><img src="images/<?php echo $fetch["slider_image"]; ?>" alt="User Image" height="50" width="300px"></td>                                               
                                                <td style="vertical-align: middle">
                                                    <a class="btn btn-success btn-sm" href="update_slider.php?id=<?php echo $fetch['slider_id']; ?>"><i class="fa fa-pencil"></i></a>
                                                </td>
                                                <td style="vertical-align: middle">
                                                    <a onclick="return confirm('Are You Sure To Delete This Record !')" class="btn btn-danger btn-sm" href="slideShow.php?id=<?php echo $fetch['slider_id']; ?>"><i class="fa fa-trash-o"></i></a>
                                                </td>
                                            </tr>
                                    <?php } 
                                        } else {
                                        ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-danger" style="font-weight: bold">No Sports Added</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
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