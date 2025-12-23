<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Biz Directory</title>
    
    <meta name="theme-color" content="#ffffff">   <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Add Comments</h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo base_url();?>listing/AddNewComments" >

                    <input type="hidden" value="<?php if(!empty($Comments)){ echo $Comments[0]->review_id; } ?>" name="review_id">
                    
                    <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group">
                            <label for="user-name">User Name *</label>
                            <input class="form-control" id="user-name" type="text" value="<?php if(!empty($Comments)){ echo $Comments[0]->user_name; }  ?>" name="user_name" required="">
                          </div>
                        </div>

                        <div class="col-lg-6">
                          <div class="form-group">
                            <label for="user-email">User Email *</label>
                            <input class="form-control" id="user-email" type="text" value="<?php if(!empty($Comments)){ echo $Comments[0]->user_email; }  ?>" name="user_email" required="">
                          </div>
                        </div>

                        <div class="col-lg-6">
                          <div class="form-group">
                            <label for="first-name">Review Title *</label>
                            <input class="form-control" id="first-name" type="text" value="<?php if(!empty($Comments)){ echo $Comments[0]->review_title; }  ?>" name="review_title" required="">
                          </div>
                        </div>

                        <div class="col-lg-6">
                          <div class="form-group">
                            <label for="listing-name">Listing *</label>

                            <select class="custom-select" id="listing-name" name="listing_id" required="">
                              <?php foreach($Listings as $listing ){  ?>
                                <option <?php if(!empty($Comments) && $Comments[0]->listing_id == $listing->listing_id ){ echo "selected" ;} ?>  value="<?php echo $listing->listing_id;?>"><?php echo $listing->title;?></option>
                              <?php }?>
                            </select>
                          </div>
                        </div>

                         <div class="col-lg-6">
                          <div class="form-group">
                            <label >Status *</label>

                            <select class="custom-select" name="review_status" required="">
                              <option value="0" <?php if(!empty($Comments)  && $Comments[0]->review_status == 0 ){ echo "selected" ;} ?> >Pending</option>
                              <option value="1" <?php if(!empty($Comments) && $Comments[0]->review_status  == 1 ){ echo "selected" ;} ?>>Published</option>
                            </select>
                          </div>
                        </div>

                       <div class="col-12">
                        <div class="form-group">
                          <label for="intro">Comments *</label>
                          <textarea class="form-control" id="intro"  cols="15" rows="4" name="review_text" required="" ><?php if(!empty($Comments)){ echo $Comments[0]->review_text; }  ?></textarea>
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
   <script src="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.js"></script>

   <script>
      
      Dropzone.autoDiscover = false;
  jQuery(document).ready(function() {

    $("div#my-awesome-dropzone").dropzone({
      url: "/file/post"
    });

  });

   </script>

  </body>
</html>