<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search | FeteB </title>
    
    <?php $this->load->view('partial/head.php')?>

    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/filterbar.php')?>
        <div class="content">
          <?php  $this->load->view('partial/topbar.php')?>

          <?php  //$this->load->view('partial/searchform.php')?>

           <div class="card mb-3">
             <div class="card-header bg-light d-flex ">

              <div class="row justify-content-between align-items-center w-100">
                <div class="col-sm-auto mb-2 mb-sm-0">
                  <h5>Search Result For: <?php echo $keyword;?><?php if(!empty($keyword) && !empty($location) ){ echo " & Location: "; }?> <?php if(!empty($location)){ echo $location; }?></h5>
                </div>
                <div class="col-sm-auto  pr-0">
                  <form class="d-inline-block ">
                    <div class="input-group input-group-sm d-flex align-items-center"><small class="mr-1">Sort by: </small><select id="Sort" class="custom-select custom-select-sm ">
                    <option value='' selected="selected">Select sort</option>
                    <option value='recently' >Recently added</option>
                    <option value='viewed'>Most viewed</option>
                    <option value='voted'>Most voted</option>
                  </select></div>
                  </form>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row listing-container">

                <?php foreach($Results as $result){ 

                  $INkey =  array_search($result->listing_id, array_column($reviews, 'listing_id'));

                    if(empty($reviews[$INkey]->score)){
                      $voted = '0';
                    }else{
                      $voted = $reviews[$INkey]->score;
                    }

                  ?>

                  <div class="mb-4 col-md-6 col-lg-4 main-listing">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child" data-views="<?php echo $result->views; ?>" data-added="<?php  echo date("dmY", strtotime($result->created_at)); ?>" data-voted="<?php echo  rand(10,100);?>">
                    <div class="overflow-hidden">
                      <div class="position-relative rounded-top overflow-hidden"><a class="d-block" href="<?php echo base_url('list/'.$result->listing_id.'/'.url_title($result->title,"dash",true));?>">

                          <?php
                          if(empty($result->listing_image)){ ?>
                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>assets/img/noimgicon.jpg" width="100%" height="188px" alt="" /></a>
                          <?php }else{?>
                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>uploads/listing/<?php echo $result->listing_image; ?>" width="100%" height="188px" alt="" /></a>
                          <?php }?>

                          <?php if($result->payment_type == 1){?>
                              <div class="badge badge-pill badge-success position-absolute t-0 r-0 mr-2 mt-2 fs--2 z-index-2">Verified</div>
                          <?php }?>
                      </div>
                      <div class="p-3">
                        <h5 class="fs-0">
                            <a href="<?php echo base_url('list/'.$result->listing_id.'/'.url_title($result->title,"dash",true));?>" class="text-dark Listing-title" >
                                <?php echo ucfirst($result->title); ?>
                            </a>
                        </h5>
                        <div class="fs--1 mb-3 Listing-Description">
                            <a class="text-500" >
                                <?php echo $result->description ; ?>
                            </a>
                        </div>
                        <p class="fs--1 Listing-Location mb-0">Location: <strong class="text-success"><?php echo $result->street; ?>, <?php echo $result->city; ?>, <?php echo $result->zip_code; ?></strong></p>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                     <div class="">
                         <?php if(in_array($result->listing_id, array_column($userLikes, 'listing_id'))){ ?>
                             <p class="fs--1 m-0 ">
                                 <a id="ListingA<?php echo $result->listing_id; ?>" value="<?php echo $result->listing_id; ?>" class="rounded align-items-center " href="javascript:;" >
                                     <img class="LikeImage<?php echo $result->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><!--<span class="ml-1 LikeName<?php /*echo $result->listing_id; */?>">Liked</span>--></a>
                                 <?php $key = array_search($result->listing_id, array_column($AllLikes, 'listing_id'));

                                 if(is_numeric($key)){
                                     $likes = $AllLikes[$key]->likes;
                                 }else{
                                     $likes = '0';
                                 } ?>
                                 <span class="LikeCounter<?php echo $result->listing_id; ?>" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>
                             </p>
                         <?php }else{?>

                             <p class="fs--1 m-0 ">
                                 <a id="ListingA<?php echo $result->listing_id; ?>" value="<?php echo $result->listing_id; ?>" class="rounded align-items-center LikeAdd" href="javascript:;" >
                                     <img class="LikeImage<?php echo $result->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><!--<span class="ml-1 LikeName<?php /*echo $result->listing_id; */?>">Like</span>--></a>
                                 <?php $key = array_search($result->listing_id, array_column($AllLikes, 'listing_id'));

                                 if(is_numeric($key)){
                                     $likes = $AllLikes[$key]->likes;
                                 }else{
                                     $likes = '0';
                                 } ?>

                                 <span class="LikeCounter<?php echo $result->listing_id; ?>" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>
                             </p>
                         <?php }?>
                     </div>
                      <div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php } ?>
              </div>
            </div>
          </div>
          <?php  $this->load->view('partial/footer.php')?>
        </div>
      </div>
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
   <?php  $this->load->view('partial/footerscript.php')?>
    <script src="<?php echo base_url()?>assets/lib/toastr/toastr.min.js"></script>

    <script>
      
   $('body').on('change', '#Sort', function () {
      sort = $(this).val();

      var cont = $(".listing-container");
      var arr = $.makeArray(cont.children(".main-listing"));

      if(sort == 'viewed'){
       
        arr.sort(function(a, b) {                              
          var textA = +$(a).find('.listing-child').attr('data-views');
          var textB = +$(b).find('.listing-child').attr('data-views');

          if (textA < textB) return 1;
          if (textA > textB) return -1;

          return 0;
        });

        cont.empty();

        $.each(arr, function() {
            cont.append(this);
        });
      }

      if(sort == 'recently'){

          arr.sort(function(a, b) {
            var dateA = $(a).find('.listing-child').attr('data-added');
            var dateB = $(b).find('.listing-child').attr('data-added');
           
           if (dateA < dateB) return 1;
           if (dateA > dateB) return -1;

          return 0;
          });

        cont.empty();

        $.each(arr, function() {
            cont.append(this);
        });
      }

      if(sort == 'voted'){

          arr.sort(function(a, b) {
            var dateA = $(a).find('.listing-child').attr('data-voted');
            var dateB = $(b).find('.listing-child').attr('data-voted');
           
           if (dateA < dateB) return 1;
           if (dateA > dateB) return -1;

          return 0;
          });

        cont.empty();

        $.each(arr, function() {
            cont.append(this);
        });
      }

    });

   $('body').on('click', '.LikeAdd', function() {
    
            var listing_id = $(this).attr('value');
            var user_id = "<?php echo $this->session->userdata('user_id');?>";
            $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id, success: function(result){
              $('.img'+listing_id).attr('src','<?php echo base_url();?>assets/img/illustrations/like-active.png');
              $('.LikeText'+listing_id).html('');

                    var likeCounter = $('.LikeCounter'+listing_id).attr('value') ;
                    likeCounter = parseInt(likeCounter) + 1;
                    $('.LikeCounter'+listing_id).attr('value',likeCounter );
                    $('.LikeCounter'+listing_id).text('('+likeCounter+')');

              $('#listing'+listing_id).toggleClass("LikeAdd ");

            } 
          });
        });

   $('body').on('click', '.LikeRemove', function() {
           
            var listing_id = $(this).attr('value');
            var user_id = "<?php echo $this->session->userdata('user_id');?>";
            $.ajax({url: "<?php echo base_url();?>listing/RemoveLike/"+listing_id, success: function(result){
             $('.img'+listing_id).attr('src','<?php echo base_url();?>assets/img/illustrations/like-inactive.png');
            $('.LikeText'+listing_id).html('');

                    var likeCounter = $('.LikeCounter'+listing_id).attr('value') ;
                    likeCounter = parseInt(likeCounter) - 1;
                    $('.LikeCounter'+listing_id).attr('value',likeCounter );
                    $('.LikeCounter'+listing_id).text('('+likeCounter+')');

            $('#listing'+listing_id).toggleClass("LikeAdd LikeRemove");
          }
        });
      }); 

   </script>

  </body>
</html>