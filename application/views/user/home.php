<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | FeteB</title>
    <?php $this->load->view('partial/head.php')?>
    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">
  </head>
  <body>

   <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>
          <?php //$this->load->view('partial/searchform.php')?>

          <div class="card mb-3 mt-3">
            <div class="bg-holder  d-lg-block bg-card" style="background-image:url('<?php echo base_url();?>/assets/img/illustrations/corner-4.png');">
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="mb-0 fs-3">FeteB</h1>
                        <p class="mt-2 fs--1 text-600 w-100 mb-0">Niche culture based business directory with Live Streaming Shopping</p>
                    </div>
                </div>
            </div>
          </div>

          <div class="card mb-3">
            <div class="card-header bg-light d-flex ">
              <div class="row justify-content-between align-items-center w-100">
                <div class="col-sm-auto mb-2 mb-sm-0">
                  <h5>Featured Listings</h5>
                </div>
                <div class="col-sm-auto  pr-0">
                  <form class="d-inline-block ">
                    <div class="input-group input-group-sm d-flex align-items-center"><small class="mr-1">Sort by: </small><select id="Sort-top" class="custom-select custom-select-sm ">
                    <option value="" selected="selected">Select sort</option>
                    <option value='recently' >Recently added</option>
                    <option value='viewed'>Most viewed</option>
                    <option value='voted'>Most voted</option>
                  </select></div>
                  </form>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row listing-container-top">
                <?php foreach($listings as $listing){
                    $INkey =  array_search($listing->listing_id, array_column($reviews, 'listing_id'));
                    if(empty($reviews[$INkey]->score)){
                      $voted = '0';
                    }else{
                      $voted = $reviews[$INkey]->score;
                    } ?>
                <div class="mb-4 col-md-6 col-lg-4 main-listing">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child"  data-views="<?php echo $listing->views; ?>" data-added="<?php  echo date("dmY", strtotime($listing->created_at));   ?>" data-voted="<?php echo  rand(10,100);?>">
                    <div class="overflow-hidden">
                      <div class="position-relative rounded-top overflow-hidden">
                          <a class="d-block" href="<?php echo base_url('list/'.$listing->listing_id.'/'.url_title($listing->title,"dash",true));?>"> 
                              <?php
                              if(empty( $listing->listing_image)){ ?>
                              <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>assets/img/noimgicon.jpg" width="100%" height="188px" alt="" /></a>
                              <?php }else{ ?>
                                <img class="rounded-top  Cropped-border" src="<?php echo base_url();?>uploads/listing/<?php echo $listing->listing_image; ?>" width="100%" height="188px" alt="" /></a>
                                <?php }?>
                          <?php if($listing->payment_type == 1){?>
                          <div class="badge badge-pill badge-success position-absolute t-0 r-0 mr-2 mt-2 fs--2 z-index-2">Featured</div>
                          <?php }?>
                              </div>
                      <div class="p-3">
                        <h5 class="fs-0">
                            <a href="<?php echo base_url('list/'.$listing->listing_id.'/'.url_title($listing->title,"dash",true));?>" class="text-dark Listing-title" >
                                <?php echo ucfirst($listing->title); ?>
                            </a>
                        </h5>
                        <div class="fs--1 mb-3 Listing-Description">
                            <a class="text-500" >
                                <?php  echo $listing->description ; ?>
                            </a>
                        </div>
                        <p class="fs--1 Listing-Location mb-0">Location: <strong class="text-success"><?php echo $listing->street; ?>, <?php echo $listing->city; ?>, <?php echo $listing->zip_code; ?> </strong></p>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                     <div class="">
                         <?php if(in_array($listing->listing_id, array_column($userLikes, 'listing_id'))){ ?>
                             <p class="fs--1 m-0 ">
                                 <a id="ListingA<?php echo $listing->listing_id; ?>" value="<?php echo $listing->listing_id; ?>" class="rounded align-items-center " href="javascript:;" >
                                     <img class="LikeImage<?php echo $listing->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><!--    <span class="ml-1 LikeName<?php /*echo $listing->listing_id; */?>">Liked</span>
                                 --></a>
                                 <?php $key = array_search($listing->listing_id, array_column($AllLikes, 'listing_id'));
                                 if(is_numeric($key)){
                                     $likes = $AllLikes[$key]->likes;
                                 }else{
                                     $likes = '0';
                                 } ?>
                                 <span class="LikeCounter<?php echo $listing->listing_id; ?>" value="<?php echo $likes; ?>">(<?php echo $likes; ?>)</span>
                             </p>
                         <?php }else{ ?>
                             <p class="fs--1 m-0 ">
                                 <a id="ListingA<?php echo $listing->listing_id; ?>" value="<?php echo $listing->listing_id; ?>" class="rounded align-items-center LikeAdd" href="javascript:;" >
                                     <img class="LikeImage<?php echo $listing->listing_id; ?>" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><!-- <span class="ml-1 LikeName<?php /*echo $listing->listing_id; */?>">Like</span>--></a>
                                 <?php $key = array_search($listing->listing_id, array_column($AllLikes, 'listing_id'));

                                 if(is_numeric($key)){
                                     $likes = $AllLikes[$key]->likes;
                                 }else{
                                     $likes = '0';
                                 } ?>
                                 <span class="LikeCounter<?php echo $listing->listing_id; ?>" value="<?php echo $likes; ?>">(<?php echo $likes; ?>)</span>
                             </p>
                         <?php }?>
                         <?php /* if(!empty($this->session->userdata('user_id'))){
                        if (in_array($listing->listing_id, array_column($userLikes, 'listing_id')))
                          { */?><!--<a id="listing<?php /*echo $listing->listing_id; */?>" href="javascript:;" value="<?php /*echo $listing->listing_id; */?>" class="rounded d-flex align-items-center mr-3 RemoveLike" >
                          <img class="img<?php /*echo $listing->listing_id; */?>" src="<?php /*echo base_url();*/?>assets/img/illustrations/like-active.png" alt="" width="20"><span class="ml-1 LikeText<?php /*echo $listing->listing_id; */?>">Liked </span></a>
                          <?php /*} else
                          { */?><a id="listing<?php /*echo $listing->listing_id; */?>" href="javascript:;" value="<?php /*echo $listing->listing_id; */?>" class="rounded d-flex align-items-center mr-3 AddLike" >
                          <img class="img<?php /*echo $listing->listing_id; */?>" src="<?php /*echo base_url();*/?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1 LikeText<?php /*echo $listing->listing_id; */?>">Like </span></a>
                          <?php /*} }else{ */?>
                            <a class="rounded d-flex align-items-center mr-3" href="javascript:;" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Like this business?","message":"Sign in to make your opinion count."}'> 
                          <img src="<?php /*echo base_url();*/?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1">Like </span></a>
                          --><?php /*} */?>
                        </div>
                     <div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php }?>
            </div>
          </div>
          </div>
<!--          <div class="card mb-3">-->
<!--             <div class="card-header bg-light d-flex ">-->
<!--              <div class="row justify-content-between align-items-center w-100">-->
<!--                <div class="col-sm-auto mb-2 mb-sm-0">-->
<!--                  <h5>Promoted listings</h5>-->
<!--                </div>-->
<!--                <div class="col-sm-auto  pr-0">-->
<!--                  <form class="d-inline-block ">-->
<!--                    <div class="input-group input-group-sm d-flex align-items-center"><small class="mr-1">Sort by: </small><select id="Sort-promoting" class="custom-select custom-select-sm ">-->
<!--                    <option value="" selected="selected">Select sort</option>-->
<!--                    <option value='recently' >Recently added</option>-->
<!--                    <option value='viewed' >Most viewed</option>-->
<!--                    <option value='voted' >Most voted</option>-->
<!--                  </select></div>-->
<!--                  </form>-->
<!--                </div>-->
<!--              </div>-->
<!--            </div>-->
<!--            <div class="card-body">-->
<!--              <div class="row listing-container-promoting">-->
<!--                --><?php //foreach($Promotings as $promote){
//                  $INkey =  array_search($promote->listing_id, array_column($reviews, 'listing_id'));
//                    if(empty($reviews[$INkey]->score)){
//                      $voted = '0';
//                    }else{
//                      $voted = $reviews[$INkey]->score;
//                    } ?>
<!--                <div class="mb-4 col-md-6 col-lg-6 main-listing">-->
<!--                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child"  data-views="--><?php //echo $promote->views; ?><!--" data-added="--><?php // echo date("dmY", strtotime($promote->created_at)); ?><!--" data-voted="--><?php //echo  rand(10,100);?><!--">-->
<!--                    <div class="overflow-hidden">-->
<!--                      <div class="position-relative rounded-top overflow-hidden">-->
<!--                          <a class="d-block" href="--><?php //echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?><!--">-->
<!--                              --><?php
//                              if(empty($promote->listing_image)){ ?>
<!--                                  <img class="img-fluid Cropped-border rounded-top" src="--><?php //echo base_url();?><!--assets/img/noimgicon.jpg" alt="" />-->
<!--                              --><?php //}else{?>
<!--                              <img class="img-fluid Cropped-border rounded-top" src="--><?php //echo base_url();?><!--uploads/listing/--><?php //echo $promote->listing_image;?><!--" alt="" />-->
<!--                          --><?php //}?>
<!--                               </a>-->
<!--                      </div>-->
<!--                      <div class="p-3">-->
<!--                        <h5 class="fs-0">-->
<!--                            <a href="--><?php //echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?><!--" class="text-dark Listing-title" >-->
<!--                                --><?php //echo ucfirst($promote->title) ; ?>
<!--                            </a>-->
<!--                        </h5>-->
<!--                        <div class="fs--1 mb-3 Listing-Description">-->
<!--                            <a class="text-500" >-->
<!--                          --><?php //echo $promote->description  ;  ?><!--</a></div>-->
<!--                          --><?php //if($promote->payment_type == 1){?>
<!--                              <span class="badge badge rounded-capsule badge-soft-success">-->
<!--                              <span class="mr-1 fas fa-check" data-fa-transform="shrink-2"></span>-->
<!--                              Verified Listing-->
<!--                          </span>-->
<!--                          --><?php //}?>
<!--                      </div>-->
<!--                    </div>-->
<!--                    <div class="d-flex align-items-center justify-content-between px-3">-->
<!--                      <div class="">-->
<!--                          --><?php //if(in_array($promote->listing_id, array_column($userLikes, 'listing_id'))){ ?>
<!--                              <p class="fs--1 mt-3 ">-->
<!--                                  <a id="ListingA--><?php //echo $promote->listing_id; ?><!--" value="--><?php //echo $promote->listing_id; ?><!--" class="rounded align-items-center LikeRemove" href="javascript:;" >-->
<!--                                      <img class="LikeImage--><?php //echo $promote->listing_id; ?><!--" src="--><?php //echo base_url();?><!--assets/img/illustrations/like-active.png" alt="" width="20">-->
<!--                                      <span class="ml-1 LikeName--><?php //echo $promote->listing_id; ?><!--">Liked</span>-->
<!--                                  </a>-->
<!--                                  --><?php //$key = array_search($promote->listing_id, array_column($AllLikes, 'listing_id'));
//                                  if(is_numeric($key)){
//                                      $likes = $AllLikes[$key]->likes;
//                                  }else{
//                                      $likes = '0';
//                                  }
//                                  ?>
<!--                                  <span class="LikeCounter--><?php //echo $promote->listing_id; ?><!--" value="--><?php //echo $likes;?><!--">(--><?php //echo $likes;?><!--)</span>-->
<!--                              </p>-->
<!--                          --><?php //}else{ ?>
<!--                              <p class="fs--1 mt-3 ">-->
<!--                                  <a id="ListingA--><?php //echo $promote->listing_id; ?><!--" value="--><?php //echo $promote->listing_id; ?><!--" class="rounded align-items-center LikeAdd" href="javascript:;" >-->
<!--                                      <img class="LikeImage--><?php //echo $promote->listing_id; ?><!--" src="--><?php //echo base_url();?><!--assets/img/illustrations/like-inactive.png" alt="" width="20">-->
<!--                                      <span class="ml-1 LikeName--><?php //echo $promote->listing_id; ?><!--">Like</span>-->
<!--                                  </a>-->
<!--                                  --><?php //$key = array_search($promote->listing_id, array_column($AllLikes, 'listing_id'));
//                                  if(is_numeric($key)){
//                                      $likes = $AllLikes[$key]->likes;
//                                  }else{
//                                      $likes = '0';
//                                  }  ?>
<!--                                  <span class="LikeCounter--><?php //echo $promote->listing_id; ?><!--" value="--><?php //echo $likes;?><!--">(--><?php //echo $likes;?><!--)</span>-->
<!--                              </p>-->
<!--                          --><?php //}?>
<!---->
<!--                          --><?php ///* if(!empty($this->session->userdata('user_id'))){
//                        if (in_array($promote->listing_id, array_column($userLikes, 'listing_id')))
//                          { */?><!--<!--<a id="listing--><?php ///*echo $promote->listing_id; */?><!--" href="javascript:;" value="--><?php ///*echo $promote->listing_id; */?><!--" class="rounded d-flex align-items-center mr-3 RemoveLike" >-->
<!--                          <img class="img--><?php ///*echo $promote->listing_id; */?><!--" src="--><?php ///*echo base_url();*/?><!--assets/img/illustrations/like-active.png" alt="" width="20"><span class="ml-1 LikeText--><?php ///*echo $promote->listing_id; */?><!--">Liked </span></a>-->
<!--                          --><?php ///*} else
//                          { */?><!--<a id="listing--><?php ///*echo $promote->listing_id; */?><!--" href="javascript:;" value="--><?php ///*echo $promote->listing_id; */?><!--" class="rounded d-flex align-items-center mr-3 AddLike" >-->
<!--                          <img class="img--><?php ///*echo $promote->listing_id; */?><!--" src="--><?php ///*echo base_url();*/?><!--assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1 LikeText--><?php ///*echo $promote->listing_id; */?><!--">Like </span></a>-->
<!--                          --><?php ///*} }else{ */?>
<!--                            <a class="rounded d-flex align-items-center mr-3" href="javascript:;" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Like this business?","message":"Sign in to make your opinion count."}'>-->
<!--                          <img src="--><?php ///*echo base_url();*/?><!--assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1">Like </span></a>-->
<!--                          --><?php ///*} */?><!--</div>-->
<!--                      <div>-->
<!--                      <a class="btn btn-sm btn-primary d-lg-block" data-toggle="tooltip" data-placement="top" title="View Details" href="--><?php //echo base_url('list/'.$promote->listing_id.'/'.str_replace(' ','-',$promote->title));?><!--"><span class="fas fa-info-circle"></span><span class="ml-1 d-none d-md-inline-block">View</span></a></div>-->
<!--                    </div>-->
<!--                  </div>-->
<!--                </div>-->
<!--              --><?php //}?>
<!--              </div>-->
<!--            </div>-->
<!--          </div>-->
          <div class="row no-gutters">
            <h5>Popular Categories</h5>
          </div>
          <div class="row no-gutters">
            <div class="col-md-6 col-xxl-6 mb-3 pr-md-2">
              <ul>
                <?php foreach ($PopularCategories as $key => $popular){
                    if($key <= 5){?>
                        <li>
                            <a href="<?php echo base_url('category/'.$popular->category_id.'/'.str_replace(' ','-',$popular->category_name))?>" class="btn btn-primary d-inline-block w-100 badge-pill mt-3">
                                <?php echo $popular->category_name; ?>
                            </a>
                        </li>
                <?php }  }?>
              </ul>
            </div>
            <div class="col-md-6 col-xxl-6 mb-3 pl-md-2 pr-xxl-2">
              <ul>
                  <?php foreach ($PopularCategories as $key => $popular){
                      if($key > 5){ ?>
                          <li>
                              <a href="<?php echo base_url('category/'.$popular->category_id.'/'.str_replace(' ','-',$popular->category_name));?>" class="btn btn-primary d-inline-block w-100 badge-pill mt-3">
                                  <?php echo $popular->category_name; ?>
                              </a>
                          </li>
                      <?php }  }?>
              </ul>
            </div>
          </div>
          <?php $this->load->view('partial/footer.php')?>
        </div>
      </div>
    </main>

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
   <?php $this->load->view('partial/footerscript.php')?>
   <script src="<?php echo base_url();?>assets/lib/toastr/toastr.min.js"></script>


<script type="text/javascript">
   <?php if(isset($_GET['Success'])){ ?>
           $(document).ready(function() {
               $(function () {
                   toastr.options = {
                       "debug": false,
                       "newestOnTop": false,
                       "positionClass": "toast-top-right",
                       "closeButton": true,
                       "toastClass": "animated  fadeInDown",
                   };
                   toastr.success('User Registration Succesful! Please verify your Email.');
               });
           });
<?php  }?>

<?php if(isset($_GET['Fail'])){ ?>
           $(document).ready(function() {
               $(function () {
                   toastr.options = {
                       "debug": false,
                       "newestOnTop": false,
                       "positionClass": "toast-top-right",
                       "closeButton": true,
                       "toastClass": "animated  fadeInDown",
                   };
                   toastr.warning('User Registration Fail! Please try again later.');
               });
           });
<?php  }?>

<?php if(!empty($this->session->userdata('user_id')) && $this->session->userdata('status') == "0"){ ?>
  
  $(document).ready(function() { 
      $(function () {
          toastr.options = {
              "debug": false,
              "newestOnTop": false,
              "positionClass": "toast-top-right",
              "closeButton": true,
              "toastClass": "animated  fadeInDown",
          };
          toastr.warning('Please Verify your account.<br /><a href="<?php echo base_url('login/ResendVerification/'.$this->session->userdata('user_id'))?>" class="btn-sm btn-primary">Send Verification Email</a>');
      });
  });

<?php }?>

<?php if(isset($_GET['active'])){ ?>
    $(document).ready(function() {
        $(function () {
            toastr.options = {
                "debug": false,
                "newestOnTop": false,
                "positionClass": "toast-top-right",
                "closeButton": true,
                "toastClass": "animated  fadeInDown",
            };
            toastr.success('Email Verification Successfully.');
        });
    });
<?php  }?>

          $('body').on('change', '#Sort-top', function () {
              sort = $(this).val();

              var cont = $(".listing-container-top");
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

          $('body').on('change', '#Sort-promoting', function () {
              sort = $(this).val();

              var cont = $(".listing-container-promoting");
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
              $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id, success: function(result){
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
              $.ajax({url: "<?php echo base_url();?>listing/RemoveLike/"+listing_id, success: function(result){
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