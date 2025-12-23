<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add/Edit Offers | Biz Directory</title>
    
    <meta name="theme-color" content="#ffffff">   <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <?php if ($this->session->userdata('role') == 1){ ?>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('admin/listing'); ?>">Listings</a>
                        </li>
                    <?php }else{ ?>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('user/dashboard'); ?>">My Listings</a>
                        </li>
                    <?php }?>
                    <li class="breadcrumb-item fs--1">
                        <a href="<?php echo base_url('listing/Details/'.$Listing_Details[0]->listing_id); ?>">
                            <?php echo ($Listing_Details[0]->title);?>
                        </a>
                    </li>
                    <li class="breadcrumb-item fs--1 " >
                        <a href="<?php echo base_url('listing/ManageOffers/'.$Listing_Details[0]->listing_id); ?>">
                            Manage Offers
                        </a>
                    </li>

                    <li class="breadcrumb-item fs--1 active" aria-current="page">
                        Add/Edit Offers
                    </li>

                </ol>
            </nav>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Add/Edit Offers</h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo base_url();?>listing/AddNewListingOffer" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                              <label for="first-name">Title *</label>
                              <input class="form-control" id="first-name" type="text" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->offer_title; }  ?>" name="offer_title" required="">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="w-100" for="offer-link">Offer Link  <span class="float-right fa fa-question-circle ml-2" data-toggle="tooltip" data-placement="top" title="Add offer link here. So user can directly view the offer from your site or page"></span></label>
                                <input class="form-control" id="offer-link" type="url" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->offer_link; } ?>" name="offer_link" >
                            </div>
                        </div>

                        <div class="col-lg-12 mb-3">
                            <label for="first-name">Upload Picture *</label>
                            <div class="custom-file">
                                <label class="custom-file-label" id="customLabel" for="customFile">Choose Picture </label>
                                <input class="custom-file-input" id="customFile" type="file" name="offer_image" <?php if(empty($ListingDetails)){ echo "required"; }  ?> >
                            </div>
                        </div>

                       <input type="hidden" value="<?php echo $Listing_id; ?>" name="listing_id">
                       <input type="hidden" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->id; } ?>" name="offer_id">

                      <div class="col-12">
                        <div class="form-group">
                          <label for="intro">Description *</label>
                          <textarea class="form-control" id="intro"  cols="30" rows="13" name="offer_description" required="" ><?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->offer_description; }  ?></textarea>
                        </div>
                      </div>

                      <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Save </button>
                      </div>
                    </div>
                  </form>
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

   <script>


       $(document).ready(function(){
           $('#customFile').change(function(e){
               var fileName = e.target.files[0].name;
               $('#customLabel').text(fileName);
           });
       });

      Dropzone.autoDiscover = false;
      jQuery(document).ready(function() {

    $("div#my-awesome-dropzone").dropzone({
      url: "/file/post"
    });

  });

   </script>

  </body>
</html>