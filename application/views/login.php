<!DOCTYPE html>
<html lang="en-US" dir="ltr">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Login | FeteB</title>

    <!-- ===============================================-->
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
        <div class="row flex-center min-vh-100 py-6">
          <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4"><a class="d-flex flex-center mb-4" href="index.php"><img class="mr-2" src="<?php echo base_url();?>assets/img/illustrations/falcon.png" alt="" width="58" /><span class="text-sans-serif font-weight-extra-bold fs-5 d-inline-block">falcon</span></a>
            <div class="card">
              <div class="card-body p-4 p-sm-5">
                <div class="row text-left justify-content-between align-items-center mb-2">
                  <div class="col-auto">
                    <h5>Log in</h5>
                  </div>
                  <div class="col-auto">
                    <p class="fs--1 text-600 mb-0">or <a href="<?php echo base_url();?>user/register">Create an account</a></p>
                  </div>
                </div>
                <form action="<?php echo base_url();?>user/Verify" method="POST">
                  <div class="form-group">
                    <input class="form-control" type="email" name="user_email" placeholder="Email address" required="" />
                  </div>
                  <div class="form-group">
                    <input class="form-control" type="password" name="user_password" placeholder="Password" required="" />
                  </div>
                  <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                      <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" id="basic-checkbox" checked="checked" />
                        <label class="custom-control-label" for="basic-checkbox">Remember me</label>
                      </div>
                    </div>
                    <div class="col-auto"><a class="fs--1" href="forgot.php">Forgot Password?</a></div>
                  </div>
                  <div class="form-group">
                    <button class="btn btn-primary btn-block mt-3" type="submit" >Log in</button>
                  </div>
                </form>

                <div class="w-100 position-relative mt-4">
                  <hr class="text-300" />
                  <div class="position-absolute absolute-centered t-0 px-3 bg-white text-sans-serif fs--1 text-500 text-nowrap">or log in with</div>
                </div>
                <div class="form-group mb-0">
                  <div class="row no-gutters">
                    <div class="col-sm-6 pr-sm-1"><a class="btn btn-outline-google-plus btn-sm btn-block mt-2" href="#"><span class="fab fa-google-plus-g mr-2" data-fa-transform="grow-8"></span> google</a></div>
                    <div class="col-sm-6 pl-sm-1"><a class="btn btn-outline-facebook btn-sm btn-block mt-2" href="#"><span class="fab fa-facebook-square mr-2" data-fa-transform="grow-8"></span> facebook</a></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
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

  <?php if(isset($_GET['Success'])){ ?>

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
          
          toastr.success('User Registration Succesful! Please Login.');
            
        });
      });

    </script>

 <?php  }?>
  </body>
</html>