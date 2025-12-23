<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Forget Password | FeteB</title>

    <!--    Favicons-->
    <!-- ===============================================-->
 
    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="<?php echo base_url();?>assets/lib/toastr/toastr.min.css" rel="stylesheet">

    <?php $this->load->view('partial/head.php')?>

  </head>

  <body>
    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->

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
                            <?php echo "Forgot Password"; ?>
                        </li>
                    </ol>
                </nav>

                <div class="card overflow-hidden z-index-1">
                    <div class="card-body p-0">
                        <div class="row no-gutters h-100">
                            <div class="col-md-5 text-white text-center bg-card-gradient">
                                <div class="position-relative p-4 pt-md-5 pb-md-7">
                                    <div class="bg-holder bg-auth-card-shape" style="background-image:url(<?php echo base_url();?>assets/img/illustrations/half-circle.png);">
                                    </div>
                                    <!--/.bg-holder-->

                                    <div class="z-index-1 position-relative"><a class="text-white mb-4 text-sans-serif font-weight-extra-bold fs-4 d-inline-block" href="<?php echo base_url();?>index.html">  <img class="mr-2" src="<?php echo base_url();?>assets/img/illustrations/logo.png" alt="" width="160" /></a>

                                    </div>
                                </div>
                                <div class="mt-3 mb-4 mt-md-4 mb-md-5">
                                    <!--  <p class="mb-0 mt-4 mt-md-5 fs--1 font-weight-semi-bold text-white opacity-75">Read our <a class="text-underline text-white" href="#!">terms</a> and <a class="text-underline text-white" href="#!">conditions </a></p>
                                    --></div>
                            </div>
                            <div class="col-md-7 d-flex flex-center">
                                <div class="p-4 p-md-5 flex-grow-1">
                                    <div class="text-center text-md-left">
                                        <h4 class="mb-0"> Forgot your password?</h4>
                                        <p class="mb-4">Enter your email and we'll send you a reset link.</p>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-sm-8 col-md">


                                            <form action="<?php echo base_url();?>user/ForgetValidation" method="POST">
                                                <div class="form-group">
                                                    <input class="form-control" type="email" name="user_email" placeholder="Email address" required="" />
                                                    <?php  if(isset($_GET['EmailError'])){ ?>
                                                        <span class="text-danger">No Email Found</span>
                                                    <?php }else{

                                                    }?>
                                                </div>

                                                <div class="form-group">
                                                    <button class="btn btn-primary btn-block mt-3" type="submit" >Send reset link</button>
                                                </div>
                                            </form>
                                            <a class="fs--1 text-600" href="<?php echo base_url();?>"><span class="d-inline-block ml-1 mr-1">&larr;</span> Go Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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

  <script src="<?php echo base_url();?>assets/lib/toastr/toastr.min.js"></script>


  <?php if(isset($_GET['CheckEmail'])){ ?>

    <script type="text/javascript">
      
      $(document).ready(function() {
               $(function () {
 // Toastr options
 toastr.options = {
    "debug": false,
    "newestOnTop": false,
    "positionClass": "toast-top-right",
    "closeButton": true,
    "toastClass": "animated  fadeInDown",
     };
   
    
    toastr.success('Check email for the password reset link');
  
   
   });
      });

     

    </script>

 <?php  }?>

  </body>

</html>