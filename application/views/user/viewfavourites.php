<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Favourites | Biz Directory</title>
  
    <?php $this->load->view('partial/head.php')?>

    <link href="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.css" rel="stylesheet">

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
          <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

          <div class="card">
            <div class="card-header bg-light">
              <div class="row justify-content-between">
                <div class="col-md-auto ">
                  <h5 class="mb-3 mb-md-0">View Favourites</h5>
                </div>
                <div class="col-md-auto"></div>
              </div>
            </div>

              <div class="card-body ">
                  <div class="row listing-container">

                      <?php if(!empty($Favourites)){ foreach($Favourites as $result){

                          $INkey = array_search($result->listing_id, array_column($reviews, 'listing_id'));

                          if(empty($reviews[$INkey]->score)){
                              $voted = '0';
                          }else{
                              $voted = $reviews[$INkey]->score;
                          }
                          ?>

                          <div class="mb-4 col-md-6 col-lg-4 main-listing" id="<?php echo $result->listing_id; ?>">
                              <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child" data-views="<?php echo $result->views; ?>" data-added="<?php echo date("dmY", strtotime($result->created_at)); ?>" data-voted="<?php echo  rand(10,100);?>">
                                  <div class="overflow-hidden">
                                      <div class="position-relative rounded-top overflow-hidden">
                                          <a class="d-block" href="<?php echo base_url('list/'.$result->listing_id.'/'.url_title($result->title,"dash",true));?>">
                                              <?php
                                              if(empty($result->listing_image)){ ?>
                                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>assets/img/noimgicon.jpg" width="100%" height="188px" alt="" /></a>
                                          <?php }else{?>
                                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>uploads/listing/<?php echo $result->listing_image; ?>" width="100%" height="188px" alt="" /></a>
                                          <?php }?>

                                          <?php if($result->payment_type == 1){
                                              if($result->package_id == 1){ ?>
                                                  <div class="badge badge-pill badge-success position-absolute t-0 r-0 mr-2 mt-2 fs--2 z-index-2">Verified</div>
                                              <?php }elseif($result->package_id == 2){ ?>
                                                  <div class="badge badge-pill badge-success position-absolute t-0 r-0 mr-2 mt-2 fs--2 z-index-2">Featured</div>
                                              <?php }?>
                                          <?php }?>
                                      </div>
                                      <div class="p-3">
                                          <h5 class="fs-0">
                                              <a class="text-dark Listing-title" href="<?php echo base_url('list/'.$result->listing_id.'/'.url_title($result->title,"dash",true));?>">
                                                  <?php echo ucfirst($result->title) ;?>
                                              </a>
                                          </h5>
                                          <div class="fs--1 mb-3 Listing-Description">
                                              <a class="text-500" >
                                                  <?php echo $result->description; ?></a>
                                          </div>
                                          <p class="fs--1 Listing-Location">Location: <strong class="text-success"> <?php echo $result->street; ?>, <?php echo $result->city; ?>, <?php echo $result->zip_code; ?></strong></p>
                                      </div>
                                  </div>
                                  <div class="d-flex align-items-center justify-content-between px-3">
                                      <div class="">
                                      </div>
                                      <a class="btn btn-sm btn-danger d-lg-block RemoveFavourite" value="<?php echo $result->listing_id; ?>" data-toggle="tooltip" data-placement="top" title="Remove Favourite" href="javascript:;">
                                          <span class="fas fa-info-circle"></span>
                                          <span class="ml-1 d-none d-md-inline-block">Remove Favourite</span>
                                      </a>

                                      <div>
                                      </div>
                                  </div>
                              </div>
                          </div>

                      <?php } }else{ ?>
                          <h5 class="pl-3">No records found</h5>
                      <?php } ?>
                  </div>
              </div>
            <div class="card-footer bg-light d-flex justify-content-end">
              <a class="btn btn-sm btn-primary" href="<?php echo base_url();?>">View listing</a>
            </div>
          </div>

          
         
          <?php $this->load->view('partial/footer.php')?>
        </div>
      </div>
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
   <?php $this->load->view('partial/footerscript.php')?>
 

   <script src="<?php echo base_url();?>assets/lib/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables.net-responsive/dataTables.responsive.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.js"></script>

<script>
    
    $('body').on('click', '.RemoveFavourite', function() {
          var listing_id = $(this).attr('value');
          var user_id = "<?php echo $this->session->userdata('user_id');?>";
          $.ajax({url: "<?php echo base_url();?>listing/RemoveFavourite/"+listing_id+"/"+user_id, success: function(result){
           $('#'+listing_id).remove();
          }
        });
      });

</script>



  </body>
</html>