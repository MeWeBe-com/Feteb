<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add/Edit Awards | Biz Directory</title>
    
    <meta name="theme-color" content="#ffffff">   <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/adminsidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url(); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('admin/Packages'); ?>">Packages</a>
                        </li>
                        <li class="breadcrumb-item fs--1 active" aria-current="page">
                            Add/Edit Package
                        </li>
                </ol>
            </nav>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Add/Edit Package</h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo base_url();?>admin/AddPackageForm" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="package_title">Package Title *</label>
                                <input class="form-control" id="package_title" type="text" value="<?php if(!empty($PackageDetails)){ echo $PackageDetails[0]->package_title; }  ?>" name="package_title" required="">
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="package_amount">Package Amount *</label>
                                <input class="form-control" id="package_amount" type="text" value="<?php if(!empty($PackageDetails)){ echo $PackageDetails[0]->package_amount; } ?>" name="package_amount" required>
                            </div>
                        </div>

                        <input type="hidden" value="<?php if(!empty($PackageDetails)){ echo $PackageDetails[0]->package_id; } ?>" name="package_id">

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="intro">Package Duration *</label>
                                <select name="package_duration" class="custom-select">
                                    <option value="">Select Duration </option>
                                    <option value="D" <?php $package_duration = !empty($PackageDetails) && $PackageDetails[0]->package_duration == "D"  ? 'selected' : '' ; echo $package_duration; ?>>Daily  </option>
                                    <option value="W" <?php $package_duration = !empty($PackageDetails) && $PackageDetails[0]->package_duration == "W"  ? 'selected' : '' ; echo $package_duration; ?>>Weekly</option>
                                    <option value="M" <?php $package_duration = !empty($PackageDetails) && $PackageDetails[0]->package_duration == "M"  ? 'selected' : '' ; echo $package_duration; ?>>Monthly</option>
                                    <option value="Y" <?php $package_duration = !empty($PackageDetails) && $PackageDetails[0]->package_duration == "Y"  ? 'selected' : '' ; echo $package_duration; ?>>Yearly </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="intro">Package Description *</label>
                                <textarea class="form-control" id="intro"  cols="15" rows="7" name="package_description" required="" ><?php if(!empty($PackageDetails)){ echo $PackageDetails[0]->package_description; } ?></textarea>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="business_listing" type="checkbox" name="business_listing" value="1" <?php $business_listing = !empty($PackageDetails) && $PackageDetails[0]->business_listing == 1  ? 'checked' : '' ; echo $business_listing; ?>>
                                <label class="custom-control-label" for="business_listing">Business listing</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="business_offers" type="checkbox" name="business_offers" value="1" <?php $business_offers = !empty($PackageDetails) && $PackageDetails[0]->business_offers == 1  ? 'checked' : '' ; echo $business_offers; ?>>
                                <label class="custom-control-label" for="business_offers">Business offers</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="business_awards" type="checkbox" name="business_awards" value="1" <?php $business_awards = !empty($PackageDetails) && $PackageDetails[0]->business_awards == 1  ? 'checked' : '' ; echo $business_awards; ?>>
                                <label class="custom-control-label" for="business_awards">Business awards</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="business_gallery" type="checkbox" name="business_gallery" value="1" <?php $business_gallery = !empty($PackageDetails) && $PackageDetails[0]->business_gallery == 1  ? 'checked' : '' ; echo $business_gallery; ?>>
                                <label class="custom-control-label" for="business_gallery">Business gallery</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="business_profile" type="checkbox" name="business_profile" value="1" <?php $business_profile = !empty($PackageDetails) && $PackageDetails[0]->business_profile == 1  ? 'checked' : '' ; echo $business_profile; ?>>
                                <label class="custom-control-label" for="business_profile">Business information page</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="top_of_category" type="checkbox" name="top_of_category" value="1" <?php $top_of_category = !empty($PackageDetails) && $PackageDetails[0]->top_of_category == 1  ? 'checked' : '' ; echo $top_of_category; ?>>
                                <label class="custom-control-label" for="top_of_category">Top of category listing</label>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" id="homepage_feature" type="checkbox" name="homepage_feature" value="1" <?php $homepage_feature = !empty($PackageDetails) && $PackageDetails[0]->homepage_feature == 1  ? 'checked' : '' ; echo $homepage_feature; ?>>
                                <label class="custom-control-label" for="homepage_feature">Homepage feature listing</label>
                            </div>
                        </div>

                      <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary mt-3" type="submit">Save </button>
                      </div>
                  </form>
              </div>
          </div> </div>
         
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
            $.ajax({url: "<?php echo base_url();?>listing/DeleteListingAwardsById/"+gallery_id, success: function(result){
             $('#Remove'+gallery_id).remove();
          }
        });
        });
       });



   </script>

  </body>
</html>