<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add/Edit Gallery | Biz Directory</title>
    
    <meta name="theme-color" content="#ffffff">
      <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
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
                        <a href="<?php echo base_url('listing/Details/'.$ListingDetails[0]->listing_id); ?>">
                            <?php echo ($ListingDetails[0]->title);?>
                        </a>
                    </li>
                    <li class="breadcrumb-item fs--1">
                        <a href="<?php echo base_url();?>listing/ManageAwards/<?php echo $listing_id;?>">
                            Manage Awards
                        </a>
                    </li>

                    <li class="breadcrumb-item fs--1 active" aria-current="page">
                        Add/Edit Gallery
                    </li>
                </ol>
            </nav>
          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Add/Edit Gallery</h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo base_url();?>listing/AddgalleryForm/<?php echo $listing_id;?>" enctype="multipart/form-data"> 
                    <div class="col-lg-12  mb-3">
                        <div class="card-body bg-light">
                            <div class="dropzone dropzone-multiple p-0" data-dropzone data-options='{"url":"<?php echo base_url();?>listing/UploadGalleryImages/<?php echo $listing_id?>"}'>
                              <div class="fallback">
                                <input type="file" name="gallery[]">
                              </div>
                              <div class="dz-message" data-dz-message> <img class="mr-2" src="<?php echo base_url();?>assets/img/icons/cloud-upload.svg" width="25" alt="">Drop your files here</div>

                              <?php if(!empty($listing_gallery)){ ?>
                                  <div id="" class="dz-preview dz-preview-multiple m-0 d-flex flex-column"></div>
                                
                                <?php foreach($listing_gallery as $gallery){   ?>

                                <div id="Remove<?php echo $gallery->id;?>" class="dz-preview dz-preview-multiple m-0 d-flex flex-column">
                                <div class="media align-items-center mb-3 pb-3 border-bottom btn-reveal-trigger">
                                    <img class="dz-image" src="<?php echo base_url();?>/uploads/listing/<?php echo $gallery->gallery;?>" alt="..." data-dz-thumbnail>
                                  <div class="media-body d-flex flex-between-center">
                                    <div>
                                      <h6 data-dz-name> <?php echo $gallery->gallery;?></h6>
                                      <div class="d-flex align-items-center">
                                        <p class="mb-0 fs--1 text-400 line-height-1" data-dz-size></p>
                                        <div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div>
                                      </div>
                                    </div>
                                    <div class="dropdown text-sans-serif">
                                      <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h"></span></button>
                                      <div class="dropdown-menu dropdown-menu-right border py-0">
                                        <div class="bg-white py-2 px-2 cursor-pointer"><span class="Remove" value="<?php echo $gallery->id;?>">Remove File</span></div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>

                               <?php } }else{?>
                                <div  class="dz-preview dz-preview-multiple m-0 d-flex flex-column">
                                <div class="media align-items-center mb-3 pb-3 border-bottom btn-reveal-trigger"><img class="dz-image" src="..." alt="..." data-dz-thumbnail>
                                  <div class="media-body d-flex flex-between-center">
                                    <div>
                                      <h6 data-dz-name></h6>
                                      <div class="d-flex align-items-center">
                                        <p class="mb-0 fs--1 text-400 line-height-1" data-dz-size></p>
                                        <div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress=""></span></div>
                                      </div>
                                    </div>
                                    <div class="dropdown text-sans-serif">
                                      <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal dropdown-caret-none" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h"></span></button>
                                      <div class="dropdown-menu dropdown-menu-right border py-0">
                                        <div class="bg-white py-2"><a class="dropdown-item" value="" href="#!"  data-dz-remove>Remove File</a></div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                               
                               <?php }?>

                          </div>
                      </div>

                      <div class="col-12 d-flex justify-content-end mt-3">
                        <button class="btn btn-primary" type="submit">Save </button>
                      </div>
                  </form>
              </div>
          </div></div>
         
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
          $('.Remove').on('click', function() {
            var gallery_id = $(this).attr('value');
            $.ajax({url: "<?php echo base_url();?>listing/DeleteListingGalleryById/"+gallery_id, success: function(result){
             $('#Remove'+gallery_id).remove();
          }
        });
        });
       });

   </script>

  </body>
</html>