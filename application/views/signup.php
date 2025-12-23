<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Register | FeteB</title>

    <!-- ===============================================-->
    <!--    Favicons-->
    <!-- ===============================================-->
   
    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">

      <div class="container" data-layout="container">
        <div class="row flex-center min-vh-100 py-6">
          <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
              <a class="d-flex flex-center mb-4" href="<?php echo base_url();?>">
                  <img class="mr-2" src="<?php echo base_url();?>assets/img/illustrations/logo.png" alt="" width="160" />
              </a>
            <div class="card">
              <div class="card-body p-4 p-sm-5">
                <div class="row text-left justify-content-between align-items-center mb-2">
                  <div class="col-auto">
                    <h5> Register</h5>
                  </div>
                  <div class="col-auto">
                    <p class="fs--1 text-600 mb-0">Have an account? <a href="<?php echo base_url();?>user/login">Login</a></p>
                  </div>
                </div>
                <form action="<?php echo base_url();?>user/registeruser" method="POST"  data-options='{"rules":{"confirmPassword":{"equalTo":"#password"}}}'>
                  <div class="form-group">
                    <input class="form-control" type="text" placeholder="Name" name="user_name" required="" />
                  </div>
                  <div class="form-group">
                    <input class="form-control" type="email" placeholder="Email address" name="user_email" required="" />
                  </div>
                  <div class="form-row">
                    <div class="form-group col-6">
                      <input class="form-control" type="password" id="password" placeholder="Password" name="user_password" required="" />
                    </div>
                    <div class="form-group col-6">
                      <input class="form-control" id="confirmPassword" type="password" placeholder="Confirm Password" required="" />
                    </div>
                  </div>
                  <div class="custom-control custom-checkbox">
                    <input class="custom-control-input" type="checkbox" id="basic-register-checkbox" required="" />
                    <label class="custom-control-label" for="basic-register-checkbox">I accept the <a href="#!">terms </a>and <a href="#!">privacy policy</a></label>
                  </div>
                  <div class="form-group">
                    <button class="btn btn-primary btn-block mt-3" type="submit" >Register</button>
                  </div>
                </form>
                <div class="w-100 position-relative mt-4">
                  <hr class="text-300" />
                  <div class="position-absolute absolute-centered t-0 px-3 bg-white text-sans-serif fs--1 text-500 text-nowrap">or register with</div>
                </div>
                <div class="form-group mb-0">
                  <div class="row no-gutters">
                    <div class="col-sm-6 pr-sm-1">
                      <a class="btn btn-outline-google-plus btn-sm btn-block mt-2" href="#">
                        <span class="fab fa-google-plus-g mr-2" data-fa-transform="grow-8"></span> 
                        google
                      </a>
                    </div>
                    <div class="col-sm-6 pl-sm-1">
                      <a class="btn btn-outline-facebook btn-sm btn-block mt-2" href="#">
                        <span class="fab fa-facebook-square mr-2" data-fa-transform="grow-8"></span> 
                        facebook
                      </a>
                    </div>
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
  </body>
</html>