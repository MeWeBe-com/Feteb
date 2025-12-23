<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $category[0]->category_name;?> | FeteB</title>

    <?php $this->load->view('partial/head.php')?>

    <link href="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php  $this->load->view('partial/topbar.php')?>
          <?php // $this->load->view('partial/searchform.php')?>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <li class="breadcrumb-item fs--1"><a href="<?php echo base_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item fs--1 active" aria-current="page"><?php echo $category[0]->category_name;?></li>
                </ol>
            </nav>

           <div class="card bg-light mb-3">
                <div class="card-body p-3">
                    <form action="" id="MilesFilter" method="post">
                    <div class="row">
                       <div class="col-lg-4 mb-3 mb-lg-0">
                           <div class="input-group input-group-sm d-flex align-items-center">
                               <small class="mr-1">Postcode / Area: </small>
                               <input type="search" id="Zippy" class="form-control form-control-sm" name="zipcode" value="<?php if(!empty($zipcode)){ echo $zipcode;}?>" placeholder="Search by Postcode / Area" required>
                           </div>
                       </div>
<!--                        <div class="col-lg-3 mb-3 mb-lg-0">-->
<!--                            <div class="input-group input-group-sm d-flex align-items-center">-->
<!--                                <small class="mr-1">Country: </small>-->
<!--                                <select id="country" class="custom-select custom-select-sm " name="country" required>-->
<!--                                    <option value="">Choose Country</option>-->
<!--                                    --><?php //foreach($countries as $country){?>
<!--                                        <option --><?php //if(!empty($country_code) && $country_code ==$country->country_code){ echo 'selected';}?><!-- value="--><?php //echo $country->country_code?><!--" >--><?php //echo $country->country_name;?><!--</option>-->
<!--                                    --><?php //}?>
<!---->
<!--                                </select>-->
<!--                            </div>-->
<!--                        </div>-->
                       <div class="col-lg-4 mb-3 mb-lg-0">
                           <div class="input-group input-group-sm d-flex align-items-center">
                               <small class="mr-1">Within: </small>
                               <select id="Sort" class="custom-select custom-select-sm " name="distance">
                                   <option <?php if(!empty($miles) && $miles == '5'){ echo 'selected';}?> value="5" selected="selected">5 Miles</option>
                                   <option <?php if(!empty($miles) && $miles == '10'){ echo 'selected';}?> value="10">10 Miles</option>
                                   <option <?php if(!empty($miles) && $miles == '20'){ echo 'selected';}?> value="20">20 Miles</option>
                               </select>
                           </div>
                       </div>
                        <input type="hidden" class="form-control form-control-sm" name="search_lat" value="<?php if(!empty($searchlat)){ echo $searchlat;}?>" id="search_lat" >
                        <input type="hidden" class="form-control form-control-sm" name="search_long" value="<?php if(!empty($searchlong)){ echo $searchlong;}?>" id="search_long" >
                       <div class="col-lg-4">
                           <input type="submit" id="submit" class="btn btn-sm btn-falcon-default" name="submit" value="Submit" />
                       </div>
                    </div>
                    </form>
                </div>
            </div>

            <?php if(!empty($PromotingLsiting)){ /* ?>

              <div class="card mb-3">
             <div class="card-header bg-light d-flex ">

              <div class="row justify-content-between align-items-center w-100">
                <div class="col-sm-auto mb-2 mb-sm-0">
                  <h5>Promoted Listings</h5>
                </div>
                <div class="col-sm-auto  pr-0">
                 
                </div>
              </div>
            </div>

            <div class="card-body">
              <div class="row listing-container-promoting">

                <?php foreach($PromotingLsiting as $promote){ 

                  $INkey =  array_search($promote->listing_id, array_column($reviews, 'listing_id'));

                    if(empty($reviews[$INkey]->score)){
                      $voted = '0';
                    }else{
                      $voted = $reviews[$INkey]->score;
                    }
                  ?>

                <div class="mb-4 col-md-6 col-lg-6 main-listing">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child"  data-views="<?php echo $promote->views; ?>" data-added="<?php  echo date("dmY", strtotime($promote->created_at)); ?>" data-voted="<?php echo $voted;?>">
                    <div class="overflow-hidden">
                      <div class="position-relative rounded-top overflow-hidden">
                          <a class="d-block" href="<?php echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?>">
                              <?php  if(empty( $promote->listing_image)){ ?>
                                   <img class="img-fluid Cropped-border rounded-top" src="<?php echo base_url();?>assets/img/noimgicon.jpg" alt="" />
                              <?php }else{?>
                              <img class="img-fluid Cropped-border rounded-top" src="<?php echo base_url();?>uploads/listing/<?php echo $promote->listing_image;?>" alt="" />
                          <?php }?>
                             </a>
                      </div>
                      <div class="p-3">
                        <h5 class="fs-0 ">
                            <a class="text-dark Listing-title" href="<?php echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?>">
                                <?php echo ucfirst($promote->title) ; ?>
                            </a>
                        </h5>
                        <div class="fs--1 mb-3 Listing-Description">
                            <a class="text-500" >
                                <?php echo $promote->description ;  ?>
                            </a>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                      <div class=""><?php  if(!empty($this->session->userdata('user_id'))){ 
                        if (in_array($promote->listing_id, array_column($userLikes, 'listing_id')))
                          { ?><a id="listing<?php echo $promote->listing_id; ?>" href="javascript:;" value="<?php echo $promote->listing_id; ?>" class="rounded d-flex align-items-center mr-3 RemoveLike" >
                          <img class="img<?php echo $promote->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><span class="ml-1 LikeText<?php echo $promote->listing_id; ?>">Liked </span></a>
                          <?php } else
                          { ?><a id="listing<?php echo $promote->listing_id; ?>" href="javascript:;" value="<?php echo $promote->listing_id; ?>" class="rounded d-flex align-items-center mr-3 AddLike" >
                          <img class="img<?php echo $promote->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1 LikeText<?php echo $promote->listing_id; ?>">Like </span></a>
                          <?php } }else{ ?>
                            <a class="rounded d-flex align-items-center mr-3" href="javascript:;" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Like this business?","message":"Sign in to make your opinion count."}'>
                          <img src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1">Like </span></a>
                          <?php } ?>

                      </div>
                      <div>
                      <a class="btn btn-sm btn-primary d-lg-block" data-toggle="tooltip" data-placement="top" title="View Details" href="<?php echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?>"><span class="fas fa-info-circle"></span><span class="ml-1 d-none d-md-inline-block">View</span></a></div>
                    </div>
                  </div>
                </div>
              <?php }?>
              </div>
            </div>
          </div>
            <?php */}?>

           <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div class="row justify-content-between align-items-center w-100">
                <div class="col-sm-auto mb-2 mb-sm-0">
                  <h5>All Listings in <?php echo $category[0]->category_name;?></h5>
                </div>
                <div class="col-sm-auto  pr-0">
                  <form class="d-inline-block mb-0">
                    <div class="input-group input-group-sm d-flex align-items-center"><small class="mr-1">Sort by: </small><select id="Sort" class="custom-select custom-select-sm ">
                    <option value='recently' selected="selected">Recently added</option>
                    <option value='viewed'>Most viewed</option>
                    <option value='voted'>Most voted</option>
                  </select></div>
                  </form>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row listing-container">

                <?php if(!empty($Listings)){ foreach($Listings as $result){

                  $INkey = array_search($result->listing_id, array_column($reviews, 'listing_id'));

                    if(empty($reviews[$INkey]->score)){
                      $voted = '0';
                    }else{
                      $voted = $reviews[$INkey]->score;
                    }
                ?>

                  <div class="mb-4 col-md-6 col-lg-4 main-listing">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child" data-views="<?php echo $result->views; ?>" data-added="<?php echo date("dmY", strtotime($result->created_at)); ?>" data-voted="<?php echo  rand(10,100);?>">
                    <div class="overflow-hidden">
                      <div class="position-relative rounded-top overflow-hidden">
                          <a class="d-block" href="<?php echo base_url('list/'.$result->listing_id.'/'.url_title($result->title,"dash",true));?>">
                          <?php
                          if(empty($result->listing_image)){ ?>
                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>assets/img/noimgicon.jpg" width="100%" height="188px" alt="" /></a>
                          <?php }else{?>
                              <img class="rounded-top  Cropped-border" src="<?php  echo base_url();?>uploads/listing/<?php echo $result->listing_image; ?>" width="100%" height="188px" alt="" /></a>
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
                          <p class="fs--1 Listing-Location mb-0">Location: <strong class="text-success"> <?php echo $result->street; ?>, <?php echo $result->city; ?>, <?php echo $result->zip_code; ?></strong></p>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                      <div class="">

                          <?php if(in_array($result->listing_id, array_column($userLikes, 'listing_id'))){ ?>
                          <p class="fs--1 m-0 ">
                              <a id="ListingA<?php echo $result->listing_id; ?>" value="<?php echo $result->listing_id; ?>" class="rounded align-items-center " href="javascript:;" >
                                  <img class="LikeImage<?php echo $result->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><!--<span class="ml-1 LikeName--><?php //echo $result->listing_id; ?><!--">Liked</span>--></a>

                              <?php $key = array_search($result->listing_id, array_column($AllLikes, 'listing_id'));

                              if(is_numeric($key)){
                                  $likes = $AllLikes[$key]->likes;
                              }else{
                                  $likes = '0';
                              }

                              ?>

                              <span class="LikeCounter<?php echo $result->listing_id; ?>" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>
                          </p>
                          <?php }else{?>

                              <p class="fs--1 m-0 ">
                                  <a id="ListingA<?php echo $result->listing_id; ?>" value="<?php echo $result->listing_id; ?>" class="rounded align-items-center LikeAdd" href="javascript:;" >
                                      <img class="LikeImage<?php echo $result->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><!--<span class="ml-1 LikeName--><?php //echo $result->listing_id; ?><!--">Like</span>--></a>
                                  <?php $key = array_search($result->listing_id, array_column($AllLikes, 'listing_id'));

                                  if(is_numeric($key)){
                                      $likes = $AllLikes[$key]->likes;
                                  }else{
                                      $likes = '0';
                                  }

                                  ?>

                                  <span class="LikeCounter<?php echo $result->listing_id; ?>" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>
                              </p>

                          <?php }?>
                            </div>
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
            <div class="card-footer border-top d-flex justify-content-center">  <?php echo $pagination?>
            </div>
          </div>
          <?php  $this->load->view('partial/footer.php')?>
        </div>
      </div>
    </main>
    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
   <?php  $this->load->view('partial/footerscript.php')?>
   <script src="<?php echo base_url()?>assets/lib/toastr/toastr.min.js"></script>
   <script src="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.js"></script>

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
       var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
       $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id+"/", success: function(result){
               $('.LikeImage'+listing_id).attr('src','<?php echo base_url();?>assets/img/illustrations/like-active.png');
               $('.LikeName'+listing_id).html('');

               var likeCounter = $('.LikeCounter'+listing_id).attr('value') ;
               likeCounter = parseInt(likeCounter) + 1;
               $('.LikeCounter'+listing_id).attr('value',likeCounter );
               $('.LikeCounter'+listing_id).text('('+likeCounter+')');

               $('#ListingA'+listing_id).toggleClass("LikeAdd ");
           }
       });
   });

   $('body').on('click', '.LikeRemove', function() {
       var listing_id = $(this).attr('value');
       var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
       $.ajax({url: "<?php echo base_url();?>listing/RemoveLike/"+listing_id+"/", success: function(result){
               $('.LikeImage'+listing_id).attr('src','<?php echo base_url();?>assets/img/illustrations/like-inactive.png');
               $('.LikeName'+listing_id).html('');

               var likeCounter = $('.LikeCounter'+listing_id).attr('value') ;
               likeCounter = parseInt(likeCounter) - 1;
               $('.LikeCounter'+listing_id).attr('value',likeCounter );
               $('.LikeCounter'+listing_id).text('('+likeCounter+')');

               $('#ListingA'+listing_id).toggleClass("LikeAdd LikeRemove");
           }
       });
   });
   </script>
  </body>
</html>