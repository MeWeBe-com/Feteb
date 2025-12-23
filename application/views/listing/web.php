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
                <h3>
                    Please wait
                </h3>
                <div class="row begin-countdown">
                  <div class="col-md-12 text-center">
                    <h1 id="pageBeginCountdownText" class="text-left"> 5 </h1>
                  </div>
                </div>
                <h3>
                    You are being transferring to this link.
                </h3>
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
   <script src="<?php echo base_url()?>assets/lib/jquery-countdown/jquery.countdown.min.js"></script>

   <script>
       ProgressCountdown(5,  'pageBeginCountdownText').then( );

    function ProgressCountdown(timeleft,  text) {
      return new Promise((resolve, reject) => {
        var countdownTimer = setInterval(() => {
          timeleft--;

          document.getElementById(text).textContent = timeleft;

          if (timeleft <= 0) {
             location.href = "<?php echo $listingDetails[0]->website;?>"; 
          }
        }, 1000);
      });
    }
  </script>
  
  </body>
</html>