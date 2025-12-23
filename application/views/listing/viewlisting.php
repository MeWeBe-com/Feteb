<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> <?php echo ucfirst($listingDetails[0]->title)  ;?> Listing | FeteB</title>
    <link href="<?php echo base_url();?>assets/lib/owl.carousel/owl.carousel.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>
    <link href="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/lib/lightbox2/css/lightbox.min.css" rel="stylesheet">

  </head>
  <body>

  <?php
  $API_key    = 'AIzaSyBB6IWoOVJHZ9851o-2UjSuIKAe1a3ZRzY'; //my API key
  if (!empty($listingDetails[0]->youtube)) {
      $channelID = str_replace('https://www.youtube.com/channel/','',$listingDetails[0]->youtube); //my channel ID
  }else{
      $channelID = ''; //my channel ID
  }
  $maxResults = 10;

  $video_list = json_decode(file_get_contents('https://www.googleapis.com/youtube/v3/search?order=date&part=snippet&channelId='.$channelID.'&maxResults='.$maxResults.'&key='.$API_key.''));

  ?>

  <?php if(!empty($listingDetails[0]->number)){?>
  <a href="https://api.whatsapp.com/send?phone=<?php echo $listingDetails[0]->number;?>" class="float" target="_blank">
      <i class="fab fa-whatsapp my-float"></i>
  </a>
  <?php }?>

  <!--<a href="https://api.whatsapp.com/send?phone=+923332499998&text=Hello%20Sir,%0D%0AI%20have%20watched%20your%20business%20listing%20(<?php /*echo ucfirst($listingDetails[0]->title)  ;*/?>)%20on%20BizDirectory%0D%0ACan%20we%20chat%20sir
" class="float" target="_blank">
      <i class="fab fa-whatsapp my-float"></i>
  </a>-->

    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <li class="breadcrumb-item fs--1">
                        <a href="<?php echo base_url(); ?>">Home</a>
                    </li>
                    <li class="breadcrumb-item fs--1">
                        <a href="<?php echo base_url('category/'.$listingDetails[0]->category_id.'/'.str_replace(' ','-',$listingDetails[0]->category_name));?>">
                            <?php echo ucfirst($listingDetails[0]->category_name)  ;?>
                        </a>
                    </li>
                    <li class="breadcrumb-item fs--1 active" aria-current="page">
                        <?php echo ucfirst($listingDetails[0]->title)  ;?>
                    </li>
                </ol>
            </nav>

          <div class="card mb-3">

            <div class="card-body">

              <?php if($listingDetails[0]->payment_type == 0){?>

                <div class="row">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="product-slider position-relative main_image">
                            <div class="owl-carousel owl-theme position-lg-absolute l-0 t-0 h-100 product-images" data-owl-carousel-controller=".product-thumbs" data-options='{"items":1,"nav":false,"dots":false,"slideBy":1}'>
                                <div class="item h-100">
                                <?php if(empty($listingDetails[0]->listing_image)){ ?>
                                    <img class="rounded h-100 fit-cover" src="<?php echo base_url();?>assets/img/noimg.jpg" style="width:100%;" /> </div>
                                <?php }else{?>
                                    <img class="rounded h-100 fit-cover" src="<?php  echo base_url();?>uploads/listing/<?php echo $listingDetails[0]->listing_image; ?>" alt=""></div>
                                <?php }?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h5>
                        <?php echo ucfirst($listingDetails[0]->title)  ;?>
                        <?php if($listingDetails[0]->user_id == $this->session->userdata('user_id')){ ?>
                            <div class="d-none d-lg-inline-block px-0 float-right">
                                <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0" value="40">
                                    <span class="ml-2 d-none d-md-inline-block">
                                        <a class="text-white" href="<?php echo base_url();?>listing/Addlisting/<?php  if($listingDetails[0]->payment_type == 1){ echo md5("1") ;}else{ echo md5("0") ; }?>/<?php echo $listingDetails[0]->listing_id ;?>">Edit Listing</a>
                                    </span>
                                </span>
                            </div>
                        <?php }?>
                    </h5>

                    <p class="fs--1 mb-3 mt-3">Category:
                        <a class="ml-2"  href="<?php echo base_url('category/'.$listingDetails[0]->category_id.'/'.str_replace(' ','-',$listingDetails[0]->category_name)); ?>">
                            <?php echo ucfirst($listingDetails[0]->category_name); ?>
                        </a>
                    </p>
                    <!--  <p class="fs--1 mb-3 mt-3">Distance: <?php /*echo number_format($listingDetails[0]->distance,2)."M"  ;*/?></p>-->

                    <?php if(!empty($this->session->userdata('lat'))){?>
                     <a class=" mb-2 mt-2 d-inline-block text-decoration-none" href="#review" data-tab-target="#review" data-fancyscroll data-offset="80">
                         <span class=" text-600">
                             <img class="cursor-pointer" src="<?php echo base_url();?>assets/img/illustrations/location.svg" alt="" width="17"> <?php echo number_format($listingDetails[0]->distance,2) ;?>  miles away
                         </span>
                     </a>
                   <?php }?>

                    <p class="fs--1 mb-1 <?php if(empty($this->session->userdata('lat'))){?> mt-3 <?php }?>"> <span><?php echo $listingDetails[0]->street ;?> </span></p>
                    <p class="fs--1 mb-1"><?php echo $listingDetails[0]->city ;?></p>
                    <p class="fs--1 mb-3"><?php echo $listingDetails[0]->zip_code ;?> </p> 

                   <?php if(!empty($listingDetails[0]->number)){?>
                      <p class="fs--1 mb-0 "> <span>Mobile Number: </span> <span id="number">** ** *******</span> <a id="numberlink" href="javascript:;" onclick="showNumber('number','<?php echo $listingDetails[0]->number;?>')">Show Number</a>
                    <?php }?>


                    <?php if(!empty($listingDetails[0]->number_two)){?>
                      <p class="fs--1 mb-0 "> <span>Phone Number: </span> <a href="tel:<?php echo $listingDetails[0]->number_two ;?>"> <?php echo $listingDetails[0]->number_two ;?></a></p>
                    <?php }?>

                    <?php  if(!empty($listingDetails[0]->website)){?>
                        <p class="fs--1 mb-0 "><span>Web: </span> <a target="_blank"  href="<?php echo base_url('listing/web/'.$listingDetails[0]->listing_id) ; ?>">Visit Website</a> </p>
                    <?php }?>

                    <div class="fs--1 mt-3 ">
                    <?php if(in_array($listingDetails[0]->listing_id, array_column($userLikes, 'listing_id'))){ ?>
                        <a id="ListingA" value="<?php echo $listingDetails[0]->listing_id; ?>" class="rounded align-items-center " href="javascript:;" >
                            <img class="LikeImage" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><!--<span class="ml-1 LikeName">Liked</span>--></a>
                        <?php $key = array_search($listingDetails[0]->listing_id, array_column($AllLikes, 'listing_id'));
                        if(is_numeric($key)){
                            $likes = $AllLikes[$key]->likes;
                        }else{
                            $likes = '0';
                        } ?>
                            <span class="LikeCounter" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>

                    <?php }else{?>


                            <a id="ListingA" value="<?php echo $listingDetails[0]->listing_id; ?>" class="rounded align-items-center LikeAdd" href="javascript:;" >
                                <img class="LikeImage" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><!--                                <span class="ml-1 LikeName">Like</span>-->                            </a>
                            <?php $key = array_search($listingDetails[0]->listing_id, array_column($AllLikes, 'listing_id'));

                            if(is_numeric($key)){
                                $likes = $AllLikes[$key]->likes;
                            }else{
                                $likes = '0';
                            }

                            ?>

                            <span class="LikeCounter" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>

                    <?php }?>
                    <div class=" d-none d-lg-inline-block px-0 float-right">
                        <?php if(!empty($this->session->userdata('user_id'))){
                            if($already == 'No'){ ?><span class="btn btn-sm btn-outline-primary border-300 d-lg-block  mr-2 mr-lg-0 AddtoFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Add to Favourites</span></span>
                            <?php }else{?>
                                <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0 RemoveFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Remove Favourites</span></span>
                            <?php }
                        }else{ ?>

                            <span class="btn btn-sm btn-outline-primary border-300 d-lg-block mr-2 mr-lg-0" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Add to Favourites","message":"Sign in to Add this Business to Favourites."}' value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block ">Add to Favourites</span></span>

                        <?php }?>

                    </div>
                    </div>

                    <!--<p class="fs--1 mt-3 "> <?php /* if(!empty($this->session->userdata('user_id'))){
                        if (in_array($listingDetails[0]->listing_id, array_column($userLikes, 'listing_id')))
                          { */?><a id="listing<?php /*echo $listingDetails[0]->listing_id; */?>" href="javascript:;" value="<?php /*echo $listingDetails[0]->listing_id; */?>" class="rounded  align-items-center ml-3 RemoveLike" >
                          <img class="img<?php /*echo $listingDetails[0]->listing_id; */?>" src="<?php /*echo base_url();*/?>assets/img/illustrations/like-active.png" alt="" width="20"><span class="ml-1 LikeText<?php /*echo $listingDetails[0]->listing_id; */?>">Liked </span></a>
                          <?php /*} else
                          { */?><a id="listing<?php /*echo $listingDetails[0]->listing_id; */?>" href="javascript:;" value="<?php /*echo $listingDetails[0]->listing_id; */?>" class="rounded  align-items-center ml-3 AddLike" >
                          <img class="img<?php /*echo $listingDetails[0]->listing_id; */?>" src="<?php /*echo base_url();*/?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1 LikeText<?php /*echo $listingDetails[0]->listing_id; */?>">Like </span></a>
                          <?php /*} }else{ */?>
                            <a class="rounded  align-items-center ml-3" href="javascript:;" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Like this business?","message":"Sign in to make your opinion count."}'>
                          <img src="<?php /*echo base_url();*/?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1">Like</span></a>
                          <?php /*} */?> (56)
                    </p>-->

                </div>
              </div>

               <div class="row">
                <div class="col-12">
                  <div class="fancy-tab overflow-hidden mt-3">
                    <div class="nav-bar">
                      <div class="nav-bar-item active pl-0 pr-2 pr-sm-4">
                        <div class="mt-1 fs--1">About</div>
                      </div>
                      <div class="nav-bar-item px-2 px-sm-4" id="review">
                        <div class="mt-1 fs--1">Comments</div>
                      </div>
                    </div>
                    <div class="tab-contents">
                      <div class="tab-content active">
                        <div class="row">
                          <div class="col-lg-6">
                              <div class="fs--1">
                                  <?php echo $listingDetails[0]->description ;?>
                              </div>

                              <div class="col-lg-12 pl-0">
                                  <?php if(!empty($listingDetails[0]->payment_method)){?>
                                      <h5 class="mb-2 fs-0 mt-3">Methods of Payment:</h5>

                                      <?php $payments = json_decode($listingDetails[0]->payment_method);

                                      foreach($payments as $payment){

                                          $key = array_search(ucfirst($payment), array_column($PaymentMethods, 'method_name')) ; ?>


                                          <i class="<?php echo $PaymentMethods[$key]->method_icon;?> fs-5" data-toggle="tooltip" data-placement="top" title="<?php echo $PaymentMethods[$key]->method_name;?>"></i>

                                      <?php  }

                                  }?>
                              </div>

                             <!-- <div class="col-lg-12 pl-0">
                                  <h5 class="mb-2 fs-0 mt-3">Opening hours:</h5>
                                  <?php
/*                                  $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                  $hours = json_decode($listingDetails[0]->opening_hours);
                                  foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  */?>
                                      <p class=" mb-2 fs--1"><span class="pl-0 col-sm-4 col-6 d-inline-block"><?php /*echo $days[$key];*/?></span>  <?php /*echo  $time ;*/?> </p>
                                  <?php /*} */?>
                              </div>-->

                          </div>

                            <div class="col-lg-6 ">
                                <div class="googlemap min-vh-50 rounded-soft" id="view-map" data-latlng="<?php echo $listingDetails[0]->lat ;?>,<?php echo $listingDetails[0]->long ;?>" data-scrollwheel="false" data-icon="<?php echo base_url();?>assets/img/icons/map-marker.png" data-zoom="17" data-theme="Midnight">
                                    <div class="marker-content py-3">
                                        <div id="content">
                                            <div id="siteNotice">
                                            </div>
                                            <h4 id="firstHeading" class="text-light">
                                                <?php echo $listingDetails[0]->title ;?>

                                                <?php if($listingDetails[0]->user_id == $this->session->userdata('user_id')){ ?>
                                                    <div class="d-none d-lg-inline-block px-0 float-right">
                                                        <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0" value="40">
                                                            <span class="ml-2 d-none d-md-inline-block favourText">
                                                                <a class="text-white" href="<?php echo base_url();?>listing/Addlisting/<?php  if($listingDetails[0]->payment_type == 1){ echo md5("1") ;}else{ echo md5("0") ; }?>/<?php echo $listingDetails[0]->listing_id ;?>">Edit Listing</a>
                                                            </span>
                                                        </span>
                                                    </div>
                                                <?php }?>
                                                
                                            </h4>
                                            <div id="bodyContent">
                                                <p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>
                                                <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>
                                                <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>
                                                <p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if(!empty($listingDetails[0]->opening_hours)){?>

                            <div class="table-responsive mt-3">
                                <table class="table ">
                                    <thead class="">
                                    <tr>
                                        <th scope="col" class="pl-4">Days</th>
                                        <th scope="col">Opening Time</th>
                                        <th scope="col">Closing Time</th>

                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php

                                    $todaysday = date("l");
                                    $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                    $hours = json_decode($listingDetails[0]->opening_hours);
                                    foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  ?>

                                        <tr class="<?php if($todaysday == $days[$key]){ echo 'text-white bg-dark'; }?>">
                                            <th scope="row" class="pl-4"><?php echo $days[$key];?></th>
                                            <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{  $date=date_create($hour->start_time); echo date_format($date,"H:i A");  }?></td>
                                            <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{   $date=date_create($hour->end_time); echo date_format($date,"H:i A"); }?></td>
                                        </tr>
                                    <?php } ?>


                                    </tbody>
                                </table>
                            </div>

                            <?php }?>

                        </div>

                      </div>

                      <div class="tab-content">
                          <?php if(isset($_GET['Done'])){?>
                          <div class="card bg-light mb-3">
                            <div class="card-body p-3">
                              <p class="fs--1 mb-0 text-success"><a><strong>Thank you </strong>, your review has been submitted for moderation.</a></p>
                            </div>
                          </div>
                        <?php }?>

                        <div class="row mr-0">
                          <div class="col-lg-6 mb-4 mb-lg-0">
                            <?php if(!empty($comments)){ foreach($comments as $comment){ ?>
                            <div class="mb-1">
                                <span class="text-dark font-weight-semi-bold mb-2 d-block"> <?php echo $comment->review_title ; ?></span>

                            </div>
                            <p class="fs--1 mb-2 text-600">By <?php echo $comment->user_name ; ?> • <?php  

                            $date=date_create($comment->created_at);
                            echo date_format($date,"F d, Y");?></p>
                            <p class="mb-0 fs--1"><?php echo $comment->review_text ; ?></p>
                            <hr class="my-4">

                            <?php } }else{ ?>

                            <div class="card bg-light mb-3">
                            <div class="card-body p-3">
                              <p class="fs--1 mb-0"><a> There are no reviews for this business, be the first to write a review!</a></p>
                            </div>
                          </div>
                              
                          <?php  }?>


                          </div>
                          <div class="col-lg-6 pl-lg-3 pr-1">
                            <form method="post" action="<?php echo base_url();?>listing/AddComments"> 
                              <h5 class="mb-0">Write your Comment</h5>
                              <p class="text-500 fs--1 mb-3">Your comment will be moderated before making live.</p>
                                <input class="form-control" type="hidden" name="listing_id" value="<?php echo $listingDetails[0]->listing_id ;?>" >

                                <?php if(!empty($this->session->userdata('user_name'))){ ?>
                              
                                <input class="form-control" type="hidden" name="user_name" value="<?php if(!empty($this->session->userdata('user_name'))){ echo $this->session->userdata('user_name'); }?>" >
                             
                                <input class="form-control" type="hidden" name="user_email" value="<?php if(!empty($this->session->userdata('user_email'))){ echo $this->session->userdata('user_email'); }?>" >
                             
                              <?php }else{ ?> 

                                 <div class="form-group">
                                <label>Name:</label>
                                <input class="form-control" type="text" name="user_name" value="" required="">
                              </div>
                              <div class="form-group">
                                <label>Email:</label>
                                <input class="form-control" type="email" name="user_email" value="" required="">
                              </div>

                              <?php } ?>


                              <div class="form-group">
                                <label>Title:</label>
                                <input class="form-control" type="text" name="review_title" required="">
                              </div>
                              <div class="form-group">
                                <label>Comment:</label>
                                <textarea class="form-control" rows="2" name="review_text" resize="none" required=""></textarea>
                              </div>
                              <button class="btn btn-primary" type="submit" >Submit</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php } else{ ?> 

               <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">

                 <!-- <div class="position-relative rounded overflow-hidden">
                      <a class="d-block" href="<?php /*echo base_url();*/?>listing/Details/<?php /*echo $listingDetails[0]->listing_id; */?>"><img class="rounded-top" src="<?php /*echo base_url();*/?>uploads/listing/<?php /*echo $listingDetails[0]->listing_image; */?>" width="100%" height="200px" alt="" /></a>
                      </div>-->
                    <div class="product-slider main_image position-relative">
                        <div class="owl-carousel owl-theme position-lg-absolute l-0 t-0 h-100 product-images" data-owl-carousel-controller=".product-thumbs" data-options='{"items":1,"nav":false,"dots":false,"slideBy":1}'>
                            <div class="item h-100">
                                <?php
                                if(empty($listingDetails[0]->listing_image)){ ?>
                                <img class="rounded h-100 fit-cover" src="<?php echo base_url();?>assets/img/noimg.jpg" style="width:100%;" /> </div>
                            <?php }else{?>
                            <img class="rounded h-100 fit-cover" src="<?php echo base_url();?>uploads/listing/<?php echo $listingDetails[0]->listing_image; ?>" alt=""></div>
                        <?php }?>
                    </div>
                    </div>
                  
                </div>
                <div class="col-lg-6">
                  <h5><?php echo ucfirst($listingDetails[0]->title)  ;?></h5>

                    <a class="fs--1 mb-3 mt-3"  href="<?php echo base_url('category/'.$listingDetails[0]->category_id.'/'.str_replace(' ','-',$listingDetails[0]->category_name)); ?>">
                        <?php echo ucfirst($listingDetails[0]->category_name); ?>
                    </a>

                    <?php if(!empty($this->session->userdata('lat'))){?>
                        <a class=" mb-2 mt-2 d-inline-block text-decoration-none" href="#review" data-tab-target="#review" data-fancyscroll data-offset="80">
                         <span class=" text-600">
                             <img class="cursor-pointer" src="<?php echo base_url();?>assets/img/illustrations/location.svg" alt="" width="17"> <?php echo number_format($listingDetails[0]->distance,2) ;?>  miles away
                         </span>
                        </a>
                    <?php }?>
                    <p class="fs--1 mb-1  <?php if(empty($this->session->userdata('lat'))){?> mt-3 <?php }?>"> <span><?php echo $listingDetails[0]->street ;?> </span></p>
                    <p class="fs--1 mb-1"><?php echo $listingDetails[0]->city ;?> </p>
                    <p class="fs--1 mb-3"><?php echo $listingDetails[0]->zip_code ;?></p>
                    
                     <?php if(!empty($listingDetails[0]->number)){?>
                    <p class="fs--1 mb-0 "> <span>Mobile Number: </span> <span id="number2">** ** *******</span> <a id="numberlink" href="javascript:;" onclick="showNumber('number2','<?php echo $listingDetails[0]->number;?>')">Show Number</a>
                        <?php }?>

                    <?php if(!empty($listingDetails[0]->website)){?>  
                      <p class="fs--1 mb-0 "> <span>Web: </span> <a target="_blank" href="<?php echo base_url('listing/web/'.$listingDetails[0]->listing_id) ; ?>">Visit Website</a> </p>
                    <?php }?>

                    <?php if(in_array($listingDetails[0]->listing_id, array_column($userLikes, 'listing_id'))){ ?>
                        <div class="fs--1 mt-3 "><a id="ListingA" value="<?php echo $listingDetails[0]->listing_id; ?>" class="rounded align-items-center " href="javascript:;" >
                                <img class="LikeImage" src="<?php echo base_url();?>assets/img/illustrations/like-active.png" alt="" width="20"><!--<span class="ml-1 LikeName">Liked</span>--></a>

                            <?php $key = array_search($listingDetails[0]->listing_id, array_column($AllLikes, 'listing_id'));

                            if(is_numeric($key)){
                                $likes = $AllLikes[$key]->likes;
                            }else{
                                $likes = '0';
                            }

                            ?><span class="LikeCounter" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>
                            <div class=" d-none d-lg-inline-block px-0 float-right">
                                <?php if(!empty($this->session->userdata('user_id'))){
                                    if($already == 'No'){ ?><span class="btn btn-sm btn-outline-primary border-300 d-lg-block  mr-2 mr-lg-0 AddtoFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Add to Favourites</span></span>
                                <?php }else{?>
                                    <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0 RemoveFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Remove Favourites</span></span>
                                <?php }
                                }else{ ?>

                                    <span class="btn btn-sm btn-outline-primary border-300 d-lg-block mr-2 mr-lg-0" data-notification='{"type":"error","positionClass":"toast-top-right","title":"Add to Favourites","message":"Sign in to Add this Business to Favourites."}' value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block ">Add to Favourites</span></span>

                                <?php }?>

                            </div>
                        </div>
                    <?php }else{?>

                        <div class="fs--1 mt-3 ">
                            <a id="ListingA" value="<?php echo $listingDetails[0]->listing_id; ?>" class="rounded align-items-center LikeAdd" href="javascript:;" >
                                <img class="LikeImage" src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><!--<span class="ml-1 LikeName">Like</span>--></a>
                            <?php $key = array_search($listingDetails[0]->listing_id, array_column($AllLikes, 'listing_id'));

                            if(is_numeric($key)){
                                $likes = $AllLikes[$key]->likes;
                            }else{
                                $likes = '0';
                            }
                            ?>

                            <span class="LikeCounter" value="<?php echo $likes;?>">(<?php echo $likes;?>)</span>

                            <div class=" d-none d-lg-inline-block px-0 float-right">

                                <?php if(!empty($this->session->userdata('user_id'))){ if($already == 'No'){ ?>

                                    <span class="btn btn-sm btn-outline-primary border-300 d-lg-block  mr-2 mr-lg-0 AddtoFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Add to Favourites</span></span>

                                <?php }else{ ?>

                                    <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0 RemoveFavourite" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block favourText">Remove Favourites</span></span>

                                <?php }
                                }else{ ?>

                                    <span data-notification='{"type":"error","positionClass":"toast-top-right","title":"Add to Favourites","message":"Sign in to Add this Business to Favourites."}' class="btn btn-sm btn-outline-primary border-300 d-lg-block  mr-2 mr-lg-0" value="<?php echo $listingDetails[0]->listing_id ;?>"><span class="ml-2 d-none d-md-inline-block ">Add to Favourites</span></span>

                                <?php }?>

                            </div>
                        </div>

                    <?php }?>


                </div>
              </div>

          <?php if($listingDetails[0]->pageoption == 0){?>
              <div class="row">
                <div class="col-lg-12 col-12">
                  <div class="fancy-tab overflow-hidden mt-3">
                    <div class="nav-bar col-lg-12 px-0">
                      <div class="nav-bar-item active  px-2 pr-sm-4">
                        <div class="mt-1 fs--1">About</div>
                      </div>
                        <?php if(!empty($listingOffers)){?>
                      <div class="nav-bar-item px-2 px-sm-4">
                        <div class="mt-1 fs--1">Offers</div>
                      </div>
                        <?php }?>
                      <div class="nav-bar-item px-2 px-sm-4" id="review">
                        <div class="mt-1 fs--1">Location</div>
                      </div>
                        <?php if(!empty($branches)){?>
                        <div class="nav-bar-item px-2 px-sm-4" >
                            <div class="mt-1 fs--1">Branches</div>
                        </div>
                        <?php }?>
                        <div class="nav-bar-item px-2 px-sm-4" >
                            <div class="mt-1 fs--1">Youtube Feed</div>
                        </div>
                       <div class="nav-bar-item px-2 px-sm-4" >
                        <div class="mt-1 fs--1">Comments</div>
                      </div>
                    </div>

                    <div class="tab-contents">
                      <div class="tab-content active">
                          <div class="row">
                              <div class="col-lg-6">
                                  <div class="fs--1 pb-3 pb-sm-3 pb-md-3 pb-lg-0">
                                      <?php echo $listingDetails[0]->description ;?>
                                  </div>
                                  <?php if(!empty($listingDetails[0]->payment_method)){?>

                                      <h5 class="mb-2 fs-0 mt-3">Methods of Payment:</h5>

                                      <?php $payments = json_decode($listingDetails[0]->payment_method);

                                      foreach($payments as $payment){

                                          $key = array_search(ucfirst($payment), array_column($PaymentMethods, 'method_name')) ; ?>

                                          <i class="<?php echo $PaymentMethods[$key]->method_icon;?> fs-5 mb-2" data-toggle="tooltip" data-placement="top" title="<?php echo $PaymentMethods[$key]->method_name;?>"></i>

                                      <?php  }

                                  }?>

                                  <!--<div class="row ">
                                      <div class="col-lg-12 ">
                                          <h5 class="mb-2 fs-0">Opening hours:</h5>
                                          <?php
/*                                          $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                          $hours = json_decode($listingDetails[0]->opening_hours);
                                          foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  */?>
                                              <p class="mb-2 fs--1"><span class="pl-0 col-sm-4 col-6 d-inline-block "><?php /*echo $days[$key];*/?></span>  <?php /*echo  $time ;*/?> </p>
                                          <?php /*} */?>

                                      </div>

                                  </div>-->
                              </div>

                              <div class="col-lg-6 pb-3 pb-sm-3 pb-md-3 pb-lg-0">
                                  <div class="googlemap min-vh-50 rounded-soft" id="view-map" data-latlng="<?php echo $listingDetails[0]->lat ;?>,<?php echo $listingDetails[0]->long ;?>" data-scrollwheel="false" data-icon="<?php echo base_url();?>assets/img/icons/map-marker.png" data-zoom="17" data-theme="Midnight">
                                      <div class="marker-content py-3">
                                          <div id="content">
                                              <div id="siteNotice">
                                              </div>
                                                <h4 id="firstHeading" class="text-light">
                                                    <?php echo $listingDetails[0]->title ;?>
                                                    <?php if($listingDetails[0]->user_id == $this->session->userdata('user_id')){ ?>
                                                        <div class="d-none d-lg-inline-block px-0 float-right">
                                                            <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0" value="40">
                                                                <span class="ml-2 d-none d-md-inline-block favourText">
                                                                    <a class="text-white" href="<?php echo base_url();?>listing/Addlisting/<?php  if($listingDetails[0]->payment_type == 1){ echo md5("1") ;}else{ echo md5("0") ; }?>/<?php echo $listingDetails[0]->listing_id ;?>">Edit Listing</a>
                                                                </span>
                                                            </span>
                                                        </div>
                                                    <?php }?>
                                                </h4>
                                              <div id="bodyContent">
                                                  <p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>
                                                  <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>
                                                  <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>
                                                  <p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>

                              <?php if(!empty($listingDetails[0]->opening_hours)){?>

                              <div class="table-responsive mt-3">
                                  <table class="table ">
                                      <thead class="">
                                      <tr>
                                          <th scope="col" class="pl-4">Days</th>
                                          <th scope="col">Opening Time</th>
                                          <th scope="col">Closing Time</th>

                                      </tr>
                                      </thead>
                                      <tbody>

                                      <?php

                                      $todaysday = date("l");
                                      $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                      $hours = json_decode($listingDetails[0]->opening_hours);
                                      foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  ?>

                                      <tr class="<?php if($todaysday == $days[$key]){ echo 'text-white bg-dark'; }?>">
                                          <th scope="row" class="pl-4"><?php echo $days[$key];?></th>
                                          <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{ $date=date_create($hour->start_time); echo date_format($date,"H:i A"); }?></td>
                                          <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{ $date=date_create($hour->end_time); echo date_format($date,"H:i A"); }?></td>
                                      </tr>
                                      <?php } ?>

                                      </tbody>
                                  </table>
                              </div>

                              <?php }?>
                          </div>

                         <?php if(!empty($listingGallery)){?>
                         <div class="row mt-3">

                          <div class="col-lg-12">
                            <h5 class="mb-3 fs-0">Gallery</h5>
                          </div>

                          <div class="col-lg-12 mb-4 mb-lg-0">
                            <div class="product-slider position-relative" style="height:318px;">
                              <div class="owl-carousel owl-theme position-lg-absolute l-0 t-0 h-100 product-images" data-owl-carousel-controller=".product-thumbs" data-options='{"items":1,"nav":true,"dots":false,"slideBy":1}'>

                                <?php foreach($listingGallery as $slide){ ?>
                                   <div class="item h-100"><img class="rounded h-100 fit-cover" src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->gallery; ?>" alt=""></div>
                                <?php }?>

                              </div>
                            </div>
                            <div class="owl-carousel owl-theme mt-1 product-thumbs" data-options='{"items":5,"nav":true,"mouseDrag":false,"dots":false,"slideBy":1,"margin":4}'>

                              <?php foreach($listingGallery as $slide){ ?>
                                  <div class="item"><img class="rounded" src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->gallery;?>" alt=""></div>
                                <?php }?>

                            </div>
                          </div>
                        </div> <?php }?>

                         <?php if(!empty($listingAwards)){?>

                         <div class="row mt-3">

                          <div class="col-lg-12">
                            <h5 class="mb-0 fs-0">Awards</h5>
                          </div>

                          <div class="row no-gutters text-center fs--1">

                               <?php foreach($listingAwards as $slide){ ?>
                                    <div class="col-6 col-md-4 col-lg-3 col-xxl-2 mb-1">
                                <div class="bg-white p-3 h-100"><img src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->awards;?>" alt="" class="img-thumbnail img-fluid  mb-3 shadow-sm" width="300">
                                </div>
                              </div>
                           <?php }?>

                         </div>
                        </div> <?php }?>

                      </div>
                        <?php if(!empty($listingOffers)){?>
                      <div class="tab-content">
                       <?php if(!empty($listingOffers)){ ;?>
                          <?php foreach($listingOffers as $offer){ ?>
                          <div class="row no-gutters align-items-center px-1 border-dashed-bottom  ">
                              <div class="col-10 py-3 ">
                                  <div class="media align-items-center">

                                  <a href="<?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" data-lightbox="Image" data-title="caption">
                                  <img width="60" class="rounded mr-3 d-none d-md-block" src="<?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" alt=""></a>

                                        <!-- <img class="rounded mr-3 d-none d-md-block" src="
                                        <?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" alt="" width="60">
                                             -->

                                            <div class="media-body">
                                                <h5 class="fs-0 text-900"><?php echo $offer->offer_title ?></h5>
                                                <div class="fs--2 fs-md--1"><?php echo $offer->offer_description ?></div>
                                            </div>
                                  </div>
                              </div>
                              <?php if(!empty($offer->offer_link)){ ?>
                              <div class="col-2 py-3 ">
                                  <div class="row">
                                      <div class="col-md-12 d-flex justify-content-end justify-content-md-center px-2 px-md-3 order-1 order-md-0">
                                          <div>
                                              <div class="input-group input-group-sm">
                                                  <a target="_blank" class="btn btn-sm btn-outline-primary border-300 d-block  mr-1" href="<?php echo base_url('listing/offerweb/'.$offer->id)?>">
                                                      <span class="ml-2 ">Get Offer</span>
                                                  </a>
                                              </div>
                                          </div>
                                      </div>

                                  </div>
                              </div><?php }?>
                          </div>
                          <?php } }else{ ?>
                            <h6 class="col-lg-12">No Offers Available</h6>
                          <?php }?>

                      </div>
                        <?php }?>
                      <div class="tab-content">
                      <!--   <p class="fs--1"><?php echo $listingDetails[0]->description ;?></p> -->

                        <div class="googlemap min-vh-50 rounded-soft" id="view-map" data-latlng="<?php echo $listingDetails[0]->lat ;?>,<?php echo $listingDetails[0]->long ;?>" data-scrollwheel="false" data-icon="<?php echo base_url();?>assets/img/icons/map-marker.png" data-zoom="8" data-theme="Midnight">
                          <div class="marker-content py-3">
                              <div id="content">
                                  <div id="siteNotice">
                                  </div>
                                  <h4 id="firstHeading" class="text-light">
                                    <?php echo $listingDetails[0]->title ;?>
                                    <div class="d-none d-lg-inline-block px-0 float-right">
                                        <span class="btn btn-sm btn-outline-primary border-300 active d-lg-block  mr-2 mr-lg-0" value="40">
                                            <span class="ml-2 d-none d-md-inline-block favourText">
                                               <a href="<?php echo base_url();?>listing/Addlisting/<?php  if($listingDetails[0]->payment_type == 1){ echo md5("1") ;}else{ echo md5("0") ; }?>/<?php echo $listingDetails[0]->listing_id ;?>">Edit Listing</a>
                                            </span>
                                        </span>
                                    </div>
                                  </h4>
                                  <div id="bodyContent">
                                      <p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>
                                      <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>
                                      <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>
                                      <p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>
                                  </div>
                              </div>
                          </div>
                        </div>
                      </div>
                        <?php if(!empty($branches)){?>
                        <div class="tab-content">
                            <div class="row mr-0">
                                <div class="col-lg-6 mb-4 mb-lg-0">
                                    <table class="table table-borderless fs--1 mb-0">
                                        <tbody>
                                        <tr class="border-bottom">
                                            <th class="pl-0 ">
                                                1.
                                                <a href="javascript:;" class="branch" value="<?php echo $listingDetails[0]->lat;?>,<?php echo $listingDetails[0]->long;?>">
                                                    <?php echo $listingDetails[0]->street;?>,<?php echo $listingDetails[0]->city;?>,<?php echo $listingDetails[0]->zip_code;?>
                                                </a> <br />
                                            </th>
                                        </tr>
                                        <?php
                                         $number = 1;
                                        foreach($branches as $key => $branch){?>
                                            <tr class="border-bottom">
                                                <th class="pl-0 ">
                                                    <?php echo $number + 1;?>.
                                                    <a href="javascript:;" class="branch" value="<?php echo $branch->lat;?>,<?php echo $branch->lng;?>">
                                                        <?php echo $branch->street;?>,<?php echo $branch->city;?>,<?php echo $branch->zipcode;?>
                                                    </a> <br />

                                                    <?php if(!empty($branch->number)){?>
                                                    <span>Tel:</span><a href="tel:<?php echo $branch->number;?>" >
                                                        <?php echo $branch->number;?>
                                                    </a><?php }?>

                                                    <?php if(!empty($branch->number_two)){?>
                                                    <span class="ml-3">Mobile:</span><a href="tel:<?php echo $branch->number_two;?>" >
                                                        <?php echo $branch->number_two;?>
                                                    </a> <?php }?>
                                                </th>
                                            </tr>
                                        <?php }?>
                                        </tbody></table>
                                </div>
                                <div class="col-lg-6 pl-lg-3 pr-1">

                                    <div id="map"  style="height:320px;">
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php }?>

                        <div class="tab-content row">
                            <?php if(!empty($video_list)){
                            foreach($video_list->items as $item){ //  <h6>'. $item->snippet->title .'</h6>
                                if(isset($item->id->videoId)){
                                    echo '<div class="col-lg-6 mt-3 mb-3">
                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/'.$item->id->videoId.'" frameborder="0" allowfullscreen></iframe>
                             
                            </div>';
                                }
                            } }else{ ?>
                                <h6 class="col-lg-12">No Records Found</h6>
                            <?php }?>
                        </div>

                      <div class="tab-content">

                        <?php if(isset($_GET['Done'])){?>

                          <div class="card bg-light mb-3">
                            <div class="card-body p-3">
                              <p class="fs--1 mb-0 text-success"><a><strong>Thank you </strong>, your review has been submitted for moderation.</a></p>
                            </div>
                          </div>

                        <?php }?>

                        <div class="row mr-0">

                          <div class="col-lg-6 mb-4 mb-lg-0">
                            <?php if(!empty($comments)){ foreach($comments as $comment){ ?>

                            <div class="mb-1">
                             <span class="text-dark font-weight-semi-bold mb-2 d-block"> <?php echo $comment->review_title ; ?></span>
                            </div>
                            <p class="fs--1 mb-2 text-600">By <?php echo $comment->user_name ; ?> • <?php  

                            $date=date_create($comment->created_at);
                            echo date_format($date,"F d, Y");?></p>
                            <p class="mb-0 fs--1"><?php echo $comment->review_text ; ?></p>
                            <hr class="my-4">

                            <?php } }else{ ?>

                            <div class="card bg-light mb-3">
                            <div class="card-body p-3">
                              <p class="fs--1 mb-0"><a> There are no reviews for this business, be the first to write a review!</a></p>
                            </div>
                          </div>
                              
                          <?php  }?>

                          </div>
                          <div class="col-lg-6 pl-lg-3 pr-1">
                            <form method="post" action="<?php echo base_url();?>listing/AddComments"> 
                              <h5 class="mb-0">Write your Comment</h5>
                              <p class="text-500 fs--1 mb-3">Your comment will be moderated before making live.</p>
                                <input class="form-control" type="hidden" name="listing_id" value="<?php echo $listingDetails[0]->listing_id ;?>" >

                                <?php if(!empty($this->session->userdata('user_name'))){ ?>
                              
                                <input class="form-control" type="hidden" name="user_name" value="<?php if(!empty($this->session->userdata('user_name'))){ echo $this->session->userdata('user_name'); }?>" >
                                <input class="form-control" type="hidden" name="user_email" value="<?php if(!empty($this->session->userdata('user_email'))){ echo $this->session->userdata('user_email'); }?>" >
                             
                              <?php }else{ ?> 

                                 <div class="form-group">
                                <label>Name:</label>
                                <input class="form-control" type="text" name="user_name" value="" required="">
                              </div>
                              <div class="form-group">
                                <label>Email:</label>
                                <input class="form-control" type="email" name="user_email" value="" required="">
                              </div>

                              <?php } ?>

                              <div class="form-group">
                                <label>Title:</label>
                                <input class="form-control" type="text" name="review_title" required="">
                              </div>
                              <div class="form-group">
                                <label>Comment:</label>
                                <textarea class="form-control" rows="2" name="review_text" resize="none" required=""></textarea>
                              </div>
                              <button class="btn btn-primary" type="submit" >Submit</button>
                            </form>
                          </div>
                        </div>
                      </div>




                    </div>
                  </div>
                </div>


              </div>

          <?php }else{ ?>

              <div class="row">
                  <div class="col-lg-12 col-12">
                      <div class="fancy-tab overflow-hidden mt-3">

                          <h4  class="border-dashed-bottom pb-3">About</h4>

                                  <div class="row">
                                      <div class="col-lg-6">
                                          <div class="fs--1 pb-3 pb-sm-3 pb-md-3 pb-lg-0">
                                              <?php echo $listingDetails[0]->description ;?>
                                          </div>

                                          <?php if(!empty($listingDetails[0]->payment_method)  ){?>

                                              <h5 class="mb-2 fs-0 mt-3">Methods of Payment:</h5>

                                              <?php $payments = json_decode($listingDetails[0]->payment_method);

                                              foreach($payments as $payment){

                                                  $key = array_search(ucfirst($payment), array_column($PaymentMethods, 'method_name')) ; ?>

                                                  <i class="<?php echo $PaymentMethods[$key]->method_icon;?> fs-5 mb-2" data-toggle="tooltip" data-placement="top" title="<?php echo $PaymentMethods[$key]->method_name;?>"></i>

                                              <?php  }

                                          }?>

                                        <!--  <div class="row ">
                                              <div class="col-lg-12 ">
                                                  <h5 class="mb-2 fs-0">Opening hours:</h5>
                                                  <?php
/*                                                  $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                                  $hours = json_decode($listingDetails[0]->opening_hours);
                                                  foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  */?>
                                                      <p class="mb-2 fs--1"><span class="pl-0 col-sm-4 col-6 d-inline-block "><?php /*echo $days[$key];*/?></span>  <?php /*echo  $time ;*/?> </p>
                                                  <?php /*} */?>

                                              </div>

                                          </div>-->
                                      </div>

                                      <div class="col-lg-6 pb-3 pb-sm-3 pb-md-3 pb-lg-0">
                                          <div class="googlemap min-vh-50 rounded-soft" id="view-map" data-latlng="<?php echo $listingDetails[0]->lat ;?>,<?php echo $listingDetails[0]->long ;?>" data-scrollwheel="false" data-icon="<?php echo base_url();?>assets/img/icons/map-marker.png" data-zoom="17" data-theme="Midnight">
                                              <div class="marker-content py-3">
                                                  <div id="content">
                                                      <div id="siteNotice">
                                                      </div>
                                                      <h4 id="firstHeading" class="text-light"><?php echo $listingDetails[0]->title ;?>
                                                    </h4>
                                                      <div id="bodyContent">
                                                          <p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>
                                                          <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>
                                                          <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>
                                                          <p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>

                                      <?php if(!empty($listingDetails[0]->opening_hours)){?>

                                      <div class="table-responsive mt-3">
                                          <table class="table ">
                                              <thead class="">
                                                  <tr>
                                                      <th scope="col" class="pl-4">Days</th>
                                                      <th scope="col">Opening Time</th>
                                                      <th scope="col">Closing Time</th>

                                                  </tr>
                                              </thead>
                                              <tbody>

                                              <?php

                                              $todaysday = date("l");
                                              $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );
                                              $hours = json_decode($listingDetails[0]->opening_hours);
                                              foreach($hours as $key => $hour){ if(!empty($hour->start_time) && !empty($hour->end_time)){ $time = $hour->start_time." - ".$hour->end_time; }else{ $time = "Closed"; }  ?>

                                                  <tr class="<?php if($todaysday == $days[$key]){ echo 'text-white bg-dark'; }?>">
                                                      <th scope="row" class="pl-4"><?php echo $days[$key];?></th>
                                                      <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{ $date=date_create($hour->start_time); echo date_format($date,"H:i A"); }?></td>
                                                      <td><?php if(empty($hour->start_time) || empty($hour->end_time)){ echo  "Closed"; }else{ $date=date_create($hour->end_time); echo date_format($date,"H:i A"); }?></td>
                                                  </tr>
                                              <?php } ?>
                                              </tbody>
                                          </table>
                                      </div>

                                      <?php }?>
                                  </div>

                                  <?php if(!empty($listingGallery)){?>
                                      <div class="row mt-3">

                                          <div class="col-lg-12">
                                              <h5 class="mb-3 fs-0">Gallery</h5>
                                          </div>

                                          <div class="col-lg-12 mb-4 mb-lg-0">
                                              <div class="product-slider position-relative" style="height:318px;">
                                                  <div class="owl-carousel owl-theme position-lg-absolute l-0 t-0 h-100 product-images" data-owl-carousel-controller=".product-thumbs" data-options='{"items":1,"nav":true,"dots":false,"slideBy":1}'>

                                                      <?php foreach($listingGallery as $slide){ ?>
                                                          <div class="item h-100"><img class="rounded h-100 fit-cover" src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->gallery; ?>" alt=""></div>
                                                      <?php }?>

                                                  </div>
                                              </div>
                                              <div class="owl-carousel owl-theme mt-1 product-thumbs" data-options='{"items":5,"nav":true,"mouseDrag":false,"dots":false,"slideBy":1,"margin":4}'>

                                                  <?php foreach($listingGallery as $slide){ ?>
                                                      <div class="item"><img class="rounded" src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->gallery;?>" alt=""></div>
                                                  <?php }?>

                                              </div>
                                          </div>
                                      </div> <?php }?>

                                  <?php if(!empty($listingAwards)){?>

                                      <div class="row mt-3">

                                          <div class="col-lg-12">
                                              <h5 class="mb-0 fs-0">Awards</h5>
                                          </div>

                                          <div class="row no-gutters text-center fs--1">

                                              <?php foreach($listingAwards as $slide){ ?>
                                                  <div class="col-6 col-md-4 col-lg-3 col-xxl-2 mb-1">
                                                      <div class="bg-white p-3 h-100"><img src="<?php echo base_url();?>uploads/listing/<?php echo  $slide->awards;?>" alt="" class="img-thumbnail img-fluid  mb-3 shadow-sm" width="300">
                                                      </div>
                                                  </div>
                                              <?php }?>

                                          </div>
                                      </div> <?php }?>


                                <h4 class="border-dashed-bottom pb-3 mt-3">Offers</h4>

                                  <?php if(empty($listingOffers)){ ?>
                                    <h6 class="col-lg-12">No Offers Available</h6>
                                  <?php }else{

                                   foreach($listingOffers as $offer){ ?>
                                      <div class="row no-gutters align-items-center px-1 border-dashed-bottom  ">
                                          <div class="col-10 py-3 ">
                                              <div class="media align-items-center">
                                                  <!-- <a href="javascript:;">
                                                      <img class="rounded mr-3 d-none d-md-block" src="
                                          <?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" alt="" width="60"></a>
                                                   -->

                                                   <a href="<?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" data-lightbox="Image" data-title="caption">
                                  <img width="60" class="rounded mr-3 d-none d-md-block" src="<?php if(!empty($offer->offer_image)){ echo base_url('uploads/offers/'.$offer->offer_image); }else{ echo base_url('assets/img/noimgicon.jpg'); } ?>" alt=""></a>

                                          
                                                    <div class="media-body">
                                                      <h5 class="fs-0"><a class="text-900" href="javascript:;"><?php echo $offer->offer_title ?></a></h5>
                                                      <div class="fs--2 fs-md--1"><?php echo $offer->offer_description ?></div>
                                                    </div>
                                              </div>
                                          </div>
                                          <?php if(!empty($offer->offer_link)){ ?>
                                              <div class="col-2 py-3 ">
                                              <div class="row">
                                                  <div class="col-md-12 d-flex justify-content-end justify-content-md-center px-2 px-md-3 order-1 order-md-0">
                                                      <div>
                                                          <div class="input-group input-group-sm">
                                                              <a class="btn btn-sm btn-outline-primary border-300 d-block  mr-1" href="<?php echo base_url('listing/offerweb/'.$offer->id)?>">
                                                                  <span class="ml-2 ">Get Offer</span></a>
                                                          </div>
                                                      </div>
                                                  </div>

                                              </div>
                                              </div><?php }?>
                                      </div>
                                  <?php } }?>

                          <h4 class="mt-3 pb-3 border-dashed-bottom">Location</h4>

                                  <div class="googlemap min-vh-50 rounded-soft mt-3" id="view-map" data-latlng="<?php echo $listingDetails[0]->lat ;?>,<?php echo $listingDetails[0]->long ;?>" data-scrollwheel="false" data-icon="<?php echo base_url();?>assets/img/icons/map-marker.png" data-zoom="8" data-theme="Midnight">
                                      <div class="marker-content py-3">
                                          <div id="content">
                                              <div id="siteNotice">
                                                  </div>
                                              <h4 id="firstHeading" class="text-light"><?php echo $listingDetails[0]->title ;?></h4>
                                              <div id="bodyContent">
                                                  <p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>
                                                  <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>
                                                  <p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>
                                                  <p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>
                                                  </div>
                                          </div>

                                      </div>
                                  </div>


                          <?php  if(!empty($branches)){ ?>
                          <h4 class="mt-3 pb-3 border-dashed-bottom">Branches</h4>

                          <div class="row mr-0">
                              <div class="col-lg-6 mb-4 mb-lg-0">
                                  <table class="table table-borderless fs--1 mb-0">
                                      <tbody>
                                      <?php foreach($branches as $key => $branch){?>
                                          <tr class="border-bottom">
                                              <th class="pl-0 ">
                                                  <?php echo $key + 1;?>.
                                                  <a href="javascript:;" class="branch" value="<?php echo $branch->lat;?>,<?php echo $branch->lng;?>">
                                                      <?php echo $branch->street;?>,<?php echo $branch->city;?>,<?php echo $branch->zipcode;?>
                                                  </a> <br />

                                                  <?php if(!empty($branch->number)){?>
                                                      <span>Tel:</span><a href="tel:<?php echo $branch->number;?>" >
                                                      <?php echo $branch->number;?>
                                                      </a><?php }?>

                                                  <?php if(!empty($branch->number_two)){?>
                                                      <span class="ml-3">Mobile:</span><a href="tel:<?php echo $branch->number_two;?>" >
                                                          <?php echo $branch->number_two;?>
                                                      </a> <?php }?>
                                              </th>
                                          </tr>
                                      <?php }?>
                                      </tbody></table>
                              </div>
                              <div class="col-lg-6 pl-lg-3 pr-1">

                                  <div id="map"  style="height:320px;">
                                  </div>

                              </div>
                          </div>
                          <?php  } if(!empty($video_listive)){ ?>

                          <h4 class="mt-3 pb-3 border-dashed-bottom">Youtube Feed</h4>

                          <div class="row">

                          <?php
                          foreach($video_list->items as $item){ //  <h6>'. $item->snippet->title .'</h6>
                              if(isset($item->id->videoId)){
                                  echo '<div class="col-lg-6 mt-3 mb-3">
                                <iframe width="100%" height="200" src="https://www.youtube.com/embed/'.$item->id->videoId.'" frameborder="0" allowfullscreen></iframe>
                             
                            </div>';
                              }
                          } ?>
                          </div>

                          <?php  } ?>

                          <h4 class="mt-3 pb-3 border-dashed-bottom">Comments</h4>

                                  <?php if(isset($_GET['Done'])){?>

                                      <div class="card bg-light mb-3">
                                          <div class="card-body p-3">
                                              <p class="fs--1 mb-0 text-success"><a><strong>Thank you </strong>, your review has been submitted for moderation.</a></p>
                                          </div>
                                      </div>

                                  <?php }?>

                                  <div class="row mr-0">

                                      <div class="col-lg-6 mb-4 mb-lg-0">
                                          <?php if(!empty($comments)){ foreach($comments as $comment){ ?>

                                              <div class="mb-1">
                                                  <span class="text-dark font-weight-semi-bold mb-2 d-block"> <?php echo $comment->review_title ; ?></span>
                                              </div>
                                              <p class="fs--1 mb-2 text-600">By <?php echo $comment->user_name ; ?> • <?php

                                                  $date=date_create($comment->created_at);
                                                  echo date_format($date,"F d, Y");?></p>
                                              <p class="mb-0 fs--1"><?php echo $comment->review_text ; ?></p>
                                              <hr class="my-4">

                                          <?php } }else{ ?>

                                              <div class="card bg-light mb-3">
                                                  <div class="card-body p-3">
                                                      <p class="fs--1 mb-0"><a> There are no reviews for this business, be the first to write a review!</a></p>
                                                  </div>
                                              </div>

                                          <?php  }?>

                                      </div>
                                      <div class="col-lg-6 pl-lg-3 pr-1">
                                          <form method="post" action="<?php echo base_url();?>listing/AddComments">
                                              <h5 class="mb-0">Write your Comment</h5>
                                              <p class="text-500 fs--1 mb-3">Your comment will be moderated before making live.</p>
                                              <input class="form-control" type="hidden" name="listing_id" value="<?php echo $listingDetails[0]->listing_id ;?>" >

                                              <?php if(!empty($this->session->userdata('user_name'))){ ?>

                                                  <input class="form-control" type="hidden" name="user_name" value="<?php if(!empty($this->session->userdata('user_name'))){ echo $this->session->userdata('user_name'); }?>" >
                                                  <input class="form-control" type="hidden" name="user_email" value="<?php if(!empty($this->session->userdata('user_email'))){ echo $this->session->userdata('user_email'); }?>" >

                                              <?php }else{ ?>

                                                  <div class="form-group">
                                                      <label>Name:</label>
                                                      <input class="form-control" type="text" name="user_name" value="" required="">
                                                  </div>
                                                  <div class="form-group">
                                                      <label>Email:</label>
                                                      <input class="form-control" type="email" name="user_email" value="" required="">
                                                  </div>

                                              <?php } ?>

                                              <div class="form-group">
                                                  <label>Title:</label>
                                                  <input class="form-control" type="text" name="review_title" required="">
                                              </div>
                                              <div class="form-group">
                                                  <label>Comment:</label>
                                                  <textarea class="form-control" rows="2" name="review_text" resize="none" required=""></textarea>
                                              </div>
                                              <button class="btn btn-primary" type="submit" >Submit</button>
                                          </form>
                                      </div>
                                  </div>

                          </div>
                      </div>
                  </div>


              </div>


          <?php }?>
             
            </div>

            <?php }?>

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
   <script src="<?php echo base_url();?>assets/lib/owl.carousel/owl.carousel.js"></script>
   <script src="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.js"></script>
   <script src="<?php echo base_url()?>assets/lib/toastr/toastr.min.js"></script>
   <script src="<?php echo base_url()?>assets/lib/lightbox2/js/lightbox.min.js"></script>
   <script>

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

        $('body').on('click', '.AddtoFavourite', function() {
            console.log('AddtoFavourite')
            var listing_id = $(this).attr('value');
            var user_id = "<?php echo $this->session->userdata('user_id');?>";
            $.ajax({url: "<?php echo base_url();?>listing/AddtoFavourite/"+listing_id+"/"+user_id, success: function(result){
              $('.AddtoFavourite').addClass('active');
              $('.favourText').html('Remove Favourite');

              $('.AddtoFavourite').toggleClass("AddtoFavourite RemoveFavourite");

            } 
          });
        });

        $('body').on('click', '.RemoveFavourite', function() {
            var listing_id = $(this).attr('value');
            var user_id = "<?php echo $this->session->userdata('user_id');?>";
            $.ajax({url: "<?php echo base_url();?>listing/RemoveFavourite/"+listing_id+"/"+user_id, success: function(result){
             $('.RemoveFavourite').removeClass('active');
            $('.favourText').html('Add to Favourite');

            $('.RemoveFavourite').toggleClass("AddtoFavourite RemoveFavourite");
          }
        });
      });

        $('body').on('click', '.LikeAdd', function() {

            var listing_id = $(this).attr('value');
            var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
            $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id, success: function(result){
                    $('.LikeImage').attr('src','<?php echo base_url();?>assets/img/illustrations/like-active.png');
                    $('.LikeName').html('');
                    var likeCounter = $('.LikeCounter').attr('value') ;
                    likeCounter = parseInt(likeCounter) + 1;
                    $('.LikeCounter').attr('value',likeCounter );
                    $('.LikeCounter').text('('+likeCounter+')');
                    $('#ListingA').toggleClass("LikeAdd ");
                }
            });
        });

        $('body').on('click', '.LikeRemove', function() {
            var listing_id = $(this).attr('value');
            var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
            $.ajax({url: "<?php echo base_url();?>listing/RemoveLike/"+listing_id, success: function(result){
            $('.LikeImage').attr('src','<?php echo base_url();?>assets/img/illustrations/like-inactive.png');
            $('.LikeName').html('');

                    var likeCounter = $('.LikeCounter').attr('value') ;
                    likeCounter = parseInt(likeCounter) - 1;
                    $('.LikeCounter').attr('value',likeCounter );
                    $('.LikeCounter').text('('+likeCounter+')');

            $('#ListingA').toggleClass("LikeAdd LikeRemove");
          }
        });
      }); 

        <?php if(isset($_GET['Done'])){ if($listingDetails[0]->payment_type == 1){ ?>
          //$( "ul li:nth-child(2)" ).append( "<span> - 2nd!</span>" );
          $(document).ready(function() {
            $(".nav-bar-item:nth-child(6)").trigger("click");
          });

      <?php  }else{ ?> 

         $(document).ready(function() {
            $(".nav-bar-item:nth-child(2)").trigger("click");
          });

      <?php } }?>


        $(document).ready(function() {
            $(".branch").on("click", function(){
                var values = $(this).attr('value');
                var res = values.split(",");


                var lats = parseFloat(res[0]);
                var long = parseFloat(res[1]);

                initMap(lats,long);


            });
        });

        var latsss = <?php echo $listingDetails[0]->lat ;?>;
        var longss = <?php echo $listingDetails[0]->long ;?>;

        initMap(latsss,longss);
        function initMap(lats,long) {

            var myLatlng = {lat: lats, lng: long };
            console.log(myLatlng);

            var map = new google.maps.Map(
                document.getElementById('map'), {zoom: 4, center: myLatlng});

            const contentString =
                '<div id="content">' +
                '<div id="siteNotice">' +
                "</div>" +
                '<h4 id="firstHeading" class="text-light"><?php echo $listingDetails[0]->title ;?></h4>' +
                '<div id="bodyContent">' +
                '<p class="fs--1 mb-3 mt-3 text-light">Category:  <?php echo $listingDetails[0]->category_name ;?></p>' +
                '<p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->street ;?></p>' +
                '<p class="fs--1 text-light mb-0"><?php echo $listingDetails[0]->city ;?></p>' +
                '<p class="fs--1 mb-3 text-light"><?php echo $listingDetails[0]->zip_code ;?></p>' +
                "</div>" +
                "</div>";


            // Create the initial InfoWindow.
            var infoWindow = new google.maps.InfoWindow(
                {content: contentString , position: myLatlng});


            const marker = new google.maps.Marker({
                position: myLatlng,
                map,
                title: "Uluru (Ayers Rock)",
            });
            marker.addListener("click", () => {
                infoWindow.open(map, marker);
            });


            // Configure the click listener.
            map.addListener('click', function(mapsMouseEvent) {

                // Close the current InfoWindow.
                infoWindow.close();

                // Create a new InfoWindow.
                infoWindow = new google.maps.InfoWindow({position: mapsMouseEvent.latLng});

                infoWindow.setContent(mapsMouseEvent.latLng.toString());
                infoWindow.open(map);
            });
        }




   </script>

  <script>
      function showNumber(name, number){
          $('#'+name).html('<a href="tel:'+number+'">'+number+'</a>');
          $('#numberlink').hide();
      }

  </script>



  </body>
</html>