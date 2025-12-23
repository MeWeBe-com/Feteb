<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> About & Pricing  | FeteB </title>
    <link href="<?php echo base_url();?>assets/lib/owl.carousel/owl.carousel.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>
    <link href="<?php echo base_url();?>assets/lib/raty-js/jquery.raty.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">
  </head>
  <body>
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
                    <li class="breadcrumb-item fs--1 active" aria-current="page">
                         <?php echo "About & Pricing"; ?>
                    </li>
                </ol>
            </nav>
            <div class="">
                <div class="card mb-3">
                    <div class="card-header bg-light text-center">
                        <h2 class="fs-2 fs-md-3">A plan for every price</h2>
                    </div>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-12 col-lg-12">
                                <div class="row">
                                    <?php foreach($packages as $package){?>
                                        <div class="col-12 col-md">
                                            <div class="border rounded-soft overflow-hidden mb-3 mb-md-0">
                                                <div class="d-flex justify-content-between align-items-center p-4">
                                                    <div>
                                                        <h3 class="font-weight-light fs-5 mb-0 text-primary">
                                                            <?php echo ucfirst($package->package_title); ?>
                                                        </h3>
                                                        <h2 class="font-weight-light mt-0 text-primary">
                                                            <sup class="fs-1">&dollar;</sup>
                                                            <span class="fs-3">
                                                                <?php echo $package->package_amount;?>
                                                            </span>
                                                            <span class="fs--2 mt-1">/
                                                                <?php echo($package->package_duration == "D" ? "Daily" : ($package->package_duration == "W" ? "Weekly" : ($package->package_duration == "M" ? "Monthly" : "Yearly"))); ?>
                                                            </span>
                                                        </h2>
                                                    </div>

                                                </div>
                                                <div class="p-4 bg-light">
                                                    <ul class="list-unstyled">
                                                         <li class="border-bottom py-2 fs--1">

                                                             <?php $servcies = explode(PHP_EOL ,$package->package_description); ?>

                                                             <?php echo($package->business_listing == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                                <?php echo $servcies[0];?>

                                                         </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->business_offers == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[1];?>
                                                        </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->business_awards == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[2];?>
                                                        </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->business_gallery == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[3];?>
                                                        </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->business_profile == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[4];?>
                                                        </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->top_of_category == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[5];?>
                                                        </li>
                                                        <li class="border-bottom py-2 fs--1">
                                                            <?php echo($package->homepage_feature == 1 ?
                                                                "<span class='fas fa-check text-success'></span>" :
                                                                "<span class='fas fa-times text-danger'></span>") ;?>
                                                            <?php echo $servcies[6];?>
                                                        </li>
                                                    </ul>
                                                    <?php if(empty($this->session->userdata('user_id'))){ ?>
                                                        <a class="btn btn-outline-primary btn-block" href="<?php echo base_url('user/register/'); ?>">Create Listing</a>
                                                    <?php }else{ ?>
                                                        <a class="btn btn-outline-primary btn-block" href="<?php echo base_url();?>listing/Addlisting/<?php echo md5($package->package_id)?>">Create Listing</a>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }?>



                                  <!--  <div class="col-12 col-md">
                                        <div class="border rounded-soft overflow-hidden mb-3 mb-md-0">
                                            <div class="d-flex justify-content-between align-items-center p-4">
                                                <div>
                                                    <h3 class="font-weight-light fs-5 mb-0 text-primary">
                                                        <?php /*echo ucfirst('Premium'); */?>
                                                    </h3>
                                                    <h2 class="font-weight-light mt-0 text-primary">
                                                        <sup class="fs-1">&dollar;</sup>
                                                        <span class="fs-3">
                                                                <?php /*echo "5";*/?>
                                                            </span>
                                                        <span class="fs--2 mt-1">/ Month</span>
                                                    </h2>
                                                </div>

                                            </div>
                                            <div class="p-4 bg-light">
                                                <ul class="list-unstyled">

                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business listing  </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business offers  </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business awards </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business gallery </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business information page </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Top of category listing </li>
                                                    <li class="border-bottom py-2 fs--1"><span class="mr-2 fas fa-check text-success"></span> Homepage feature listing </li>

                                                </ul>
                                                <?php /*if(empty($this->session->userdata('user_id'))){ */?>
                                                    <a class="btn btn-outline-primary btn-block" href="<?php /*echo base_url('user/register/'); */?>">Create Listing</a>
                                                <?php /*}else{ */?>
                                                    <a class="btn btn-outline-primary btn-block" href="<?php /*echo base_url();*/?>listing/Addlisting/<?php /*echo md5('0')*/?>">Create Listing</a>
                                                <?php /*}*/?>
                                            </div>
                                        </div>
                                    </div>-->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <!--<div class="row no-gutters">
                    <div class="col-lg-12 col-xl-12 col-xxl-12 mb-3 ">
                        <div class="card h-lg-100">
                            <div class="bg-holder bg-card" style="background-image:url('assets/img/illustrations/corner-1.png');"></div>
                            <div class="card-body position-relative text-center">
                                <h5 class="text-warning">Try free for 14 days</h5>
                                <p class="fs--1 mb-0">Description of service here that goes over a few lines Lorem ipsum dolor sit amet, consecte-
                                    <br />tur adipiscing elit. Pellentesque id velit accumsan, rutrum urna sed, fringilla nunc.</p>
                                <a class="btn btn-link fs--1 text-warning mt-4 mt-lg-3 pl-0" href="#!"> Upgrade storage <span class="fas fa-chevron-right ml-1" data-fa-transform="shrink-4 down-1"></span> </a>
                            </div>
                        </div>
                    </div>
                </div>-->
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
   <script>

        $('body').on('click', '.AddtoFavourite', function() {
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

        $('body').on('click', '.AddLike', function() { 
    
            var listing_id = $(this).attr('value');
            var user_id = "<?php echo $this->session->userdata('user_id');?>";
            $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id+"/"+user_id, success: function(result){
              $('.img'+listing_id).attr('src','<?php echo base_url();?>assets/img/illustrations/like-active.png');
              $('.LikeText'+listing_id).html('Liked');

              $('#listing'+listing_id).toggleClass("AddLike RemoveLike");

            } 
          });
        });

        $('body').on('click', '.LikeAdd', function() {

            var listing_id = $(this).attr('value');
            var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
            $.ajax({url: "<?php echo base_url();?>listing/AddLike/"+listing_id, success: function(result){
                    $('.LikeImage').attr('src','<?php echo base_url();?>assets/img/illustrations/like-active.png');
                    $('.LikeName').html('Liked');
                    var likeCounter = $('.LikeCounter').attr('value') ;
                    likeCounter = parseInt(likeCounter) + 1;
                    $('.LikeCounter').attr('value',likeCounter );
                    $('.LikeCounter').text('('+likeCounter+')');
                    $('#ListingA').toggleClass("LikeAdd LikeRemove");
                }
            });
        });

        $('body').on('click', '.LikeRemove', function() {
            var listing_id = $(this).attr('value');
            var user_ip = "<?php echo $_SERVER['REMOTE_ADDR'];?>";
            $.ajax({url: "<?php echo base_url();?>listing/RemoveLike/"+listing_id, success: function(result){
            $('.LikeImage').attr('src','<?php echo base_url();?>assets/img/illustrations/like-inactive.png');
            $('.LikeName').html('Like');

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


  </body>
</html>