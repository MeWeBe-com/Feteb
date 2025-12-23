<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Terms | FeteB </title>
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
                         <?php echo "Terms"; ?>
                    </li>
                </ol>
            </nav>
            <div class="card mb-3">
                <div class="bg-holder d-none d-lg-block bg-card" style="background-image:url(<?php echo base_url();?>assets/img/illustrations/corner-4.png);">
                </div>
                <!--/.bg-holder-->
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="mb-0">PRIVACY POLICY</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fs--1 mb-0">
                        FeteB is committed to ensuring that your privacy is protected. Should we ask you to provide
                        certain information by which you can be identified when using this website, then you can be
                        assured that it will only be used in accordance with this privacy statement
                    </p>
                    <hr class="my-3">
                    <p class="fs--1 mb-0">
                        We will not sell, distribute or lease your personal information to third parties unless we have
                        your permission or are required by law to do so. We may use your personal information to send
                        you promotional information about third parties which we think you may find interesting if you
                        tell us that you wish this to happen.
                    </p>
                    <hr class="my-3">
                    <p class="fs--1 mb-0">
                        If you believe that any information we are holding on you is incorrect or incomplete, please
                        write to or email us as soon as possible. We will promptly correct any information found to be
                        incorrect.
                    </p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="bg-holder d-none d-lg-block bg-card" style="background-image:url(<?php echo base_url();?>assets/img/illustrations/corner-4.png);">
                </div>
                <!--/.bg-holder-->

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8">
                            <h3 class="mb-0">TERMS OF USE</h3>
                            <p class="fs--1 mb-0">
                                The use of this website is subject to the following terms of use:
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fs--1 mb-0">
                        The content of the pages of this website is for your general information and use only. It is
                        subject to change without notice.
                        Neither we nor any third parties provide any warranty or guarantee as to the accuracy,
                        timeliness, performance, completeness or suitability of the information and materials found or
                        offered on this website for any particular purpose. You acknowledge that such information and
                        materials may contain inaccuracies or errors and we expressly exclude liability for any such
                        inaccuracies or errors to the fullest extent permitted by law.
                        Your use of any information or materials on this website is entirely at your own risk, for which
                        we shall not be liable. It shall be your own responsibility to ensure that any products,
                        services or information available through this website meet your specific requirements.
                        This website contains material which is owned by or licensed to us. This material includes, but
                        is not limited to, the design, layout, look, appearance and graphics. Reproduction is prohibited
                        other than in accordance with the copyright notice, which forms part of these terms and
                        conditions.
                    </p>
                    <hr class="my-3">
                    <p class="fs--1 mb-0">
                        All trademarks reproduced in this website, which are not the property of, or licensed to the
                        operator, are acknowledged on the website.
                        Unauthorised use of this website may give to a claim for damages and/or be a criminal offence.
                        From time to time this website may also include links to other websites. These links are
                        provided for your convenience to provide further information. They do not signify that we
                        endorse the website(s). We have no responsibility for the content of the linked website(s).
                        Your use of this website and any dispute arising out of such use of the website is subject to
                        the laws of the UK.
                    </p>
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