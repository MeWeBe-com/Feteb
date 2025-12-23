<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Create an Account | FeteB </title>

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
            <?php $this->load->view('partial/sidebar.php')?>
            <div class="content">
                <?php $this->load->view('partial/topbar.php')?>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb pt-0">
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url(); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item fs--1 active" aria-current="page">
                            <?php echo "Create an Account"; ?>
                        </li>
                    </ol>
                </nav>

                <div class="row no-gutters">
                    <div class="space  mb-0 w-100"></div>
                    <div class="card col-lg-12 px-0 theme-wizard mb-5" data-wizard data-controller="#wizard-controller" data-error-modal="#error-modal">
                        <div class="card-header bg-light pt-3 pb-2">
                            <ul class="nav justify-content-between nav-wizard">
                                <li class="nav-item">
                                    <a class="nav-link <?php if(isset($_GET['payment_completed'])){ echo 'done disabled'; }else{ echo 'active';}?>  font-weight-semi-bold" href="#bootstrap-wizard-tab1" data-toggle="tab">
                                        <h5 class="mb-0 text-left" id="followers">Create An Account <span class="d-none d-sm-inline-block"></span></h5>
                                    </a>
                                </li>
                                <!-- <li class="nav-item"><a class="nav-link font-weight-semi-bold" href="#bootstrap-wizard-tab2" data-toggle="tab"><span class="nav-item-circle-parent"><span class="nav-item-circle"><span class="fas fa-user"></span></span></span><span class="d-none d-md-block mt-1 fs--1">Personal</span></a></li>
                  <li class="nav-item"><a class="nav-link font-weight-semi-bold <?php if(isset($_GET['payment_completed'])){ echo 'done'; }?> disabled" href="#bootstrap-wizard-tab3" data-toggle="tab"><span class="nav-item-circle-parent"><span class="nav-item-circle"><span class="fas fa-dollar-sign"></span></span></span><span class="d-none d-md-block mt-1 fs--1">Billing</span></a></li>
                  <li class="nav-item"><a class="nav-link font-weight-semi-bold <?php if(isset($_GET['payment_completed'])){ echo 'done active'; }else{ echo 'disabled';}?> disabled" href="#bootstrap-wizard-tab4" data-toggle="tab"><span class="nav-item-circle-parent"><span class="nav-item-circle"><span class="fas fa-thumbs-up"></span></span></span><span class="d-none d-md-block mt-1 fs--1">Done</span></a></li>
-->
                            </ul>
                        </div>
                        <div class="card-body py-4">
                            <div class="tab-content">
                                <div class="tab-pane <?php if(!isset($_GET['payment_completed'])){ echo "active"; }?>" id="bootstrap-wizard-tab1">
                                    <?php echo validation_errors(); ?>    
                                    
                                    <form class="form-validation" method="post" action="<?php echo base_url('user/registeruser');?>">
                                        <div class="form-row">
                                            <div class="col-12">
                                                <div class="form-gorup">
                                                    <label for="wizard-company_name">Name *</label>
                                                    <input class="form-control mb-3" type="text" name="user_name" placeholder="Name" id="wizard-company_name" required />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="col-6">
                                                <div class="form-gorup">
                                                    <label for="wizard-company_name">Email Address *</label>
                                                    <input class="form-control mb-3" type="email" name="user_email" placeholder="User Email" id="wizard-user_email" required />
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form-gorup">
                                                    <label for="wizard-phone_number">Phone Number *</label>
                                                    <input class="form-control mb-3" type="text" name="phone" placeholder="Phone Number" id="wizard-phone_number" required />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="col-6">
                                                <div class="form-gorup">
                                                    <label for="wizard-name">Password *</label>
                                                    <input class="form-control" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  type="password" id="password" placeholder="Password" name="user_password" required=""/>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group">
                                                    <label for="wizard-last_name">Confirm Password*</label>
                                                    <input class="form-control" type="password" id="confirmpassword" placeholder="Confirm Password"  id="wizard-last_name" required/>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-5 col-xl-12 col-xxl-5  text-center text-md-left text-xl-center text-xxl-left">
                                            <hr class="border-dashed d-block d-md-none d-xl-block d-xxl-none my-4">
                                            <button class="btn btn-primary mt-3 px-5" type="submit" id="submit">Register</button>
                                            <p class="fs--1 mt-3 mb-0">By clicking <strong>Register </strong>button you agree to the <a href="<?php echo base_url('terms')?>">Terms &amp; Conditions</a></p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              <!--  <div class="card overflow-hidden z-index-1 mb-3">
                    <div class="card-body p-0">
                        <div class="row no-gutters h-100">
                            <div class="col-md-5 text-white text-center bg-card-gradient">
                                <div class="position-relative p-4 pt-md-5 pb-md-7">
                                    <div class="bg-holder bg-auth-card-shape" style="background-image:url(<?php /*echo base_url();*/?>assets/img/illustrations/half-circle.png);">
                                    </div>
                                    <div class="z-index-1 position-relative">
                                        <a class="text-white mb-4 text-sans-serif font-weight-extra-bold fs-4 d-inline-block" href="<?php /*echo base_url();*/?>">
                                            <img class="mr-2" src="<?php /*echo base_url();*/?>assets/img/illustrations/logo.png" alt="" width="200" />
                                        </a>
                                        <p class="text-white opacity-75">Feteb.com is an Online Business Directory that lists businesses around the world</p>
                                    </div>
                                </div>
                                <div class="mt-3 mb-4 mt-md-4 mb-md-5">
                                    <p class="pt-3">Have an account?<br><span id="openpopup" class="btn btn-outline-light mt-2 px-4" >Log In</span></p>
                                </div>
                            </div>
                            <div class="col-md-7 d-flex flex-center">
                                <div class="p-4 p-md-5 flex-grow-1">
                                    <h3>Create an Account</h3>
                                    <form action="<?php /*echo base_url();*/?>user/registeruser" method="POST">
                                        <div class="form-group">
                                            <label for="card-name">Name</label>
                                            <input maxlength="15" class="form-control" type="text" id="user_name" placeholder="Name" name="user_name" required="" />
                                        </div>
                                        <div class="form-group">
                                            <label for="card-email">Email address</label>
                                            <input class="form-control" type="email" id="user_email" placeholder="Email address" name="user_email" required="" />
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-6">
                                                <label for="card-password">Password</label>
                                                <input class="form-control" type="password" id="password" placeholder="Password" name="user_password" required="" />
                                            </div>
                                            <div class="form-group col-6">
                                                <label for="card-confirm-password">Confirm Password</label>
                                                <input class="form-control" type="password" id="confirmpassword" placeholder="Confirm Password" required="" />
                                                <span id="Confirmerror"></span>
                                            </div>
                                        </div>
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox" id="card-register-checkbox" required />
                                            <label class="custom-control-label" for="card-register-checkbox">I accept the <a href="<?php /*echo base_url('terms')*/?>">terms </a>and <a href="<?php /*echo base_url('terms')*/?>">privacy policy</a></label>
                                        </div>
                                        <div class="form-group">
                                            <button class="btn btn-primary btn-block mt-3" type="submit" name="submit">Register</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>-->

                <?php $this->load->view('partial/footer.php')?>
            </div>
        </div>
    </main>
    <script>

var myInput = document.getElementById("psw");
var letter = document.getElementById("letter");
var capital = document.getElementById("capital");
var number = document.getElementById("number");
var length = document.getElementById("length");

// When the user clicks on the password field, show the message box
myInput.onfocus = function() {
  document.getElementById("message").style.display = "block";
}

// When the user clicks outside of the password field, hide the message box
myInput.onblur = function() {
  document.getElementById("message").style.display = "none";
}

// When the user starts to type something inside the password field
myInput.onkeyup = function() {
  // Validate lowercase letters
  var lowerCaseLetters = /[a-z]/g;
  if(myInput.value.match(lowerCaseLetters)) {  
    letter.classList.remove("invalid");
    letter.classList.add("valid");
  } else {
    letter.classList.remove("valid");
    letter.classList.add("invalid");
  }
  
  // Validate capital letters
  var upperCaseLetters = /[A-Z]/g;
  if(myInput.value.match(upperCaseLetters)) {  
    capital.classList.remove("invalid");
    capital.classList.add("valid");
  } else {
    capital.classList.remove("valid");
    capital.classList.add("invalid");
  }

  // Validate numbers
  var numbers = /[0-9]/g;
  if(myInput.value.match(numbers)) {  
    number.classList.remove("invalid");
    number.classList.add("valid");
  } else {
    number.classList.remove("valid");
    number.classList.add("invalid");
  }
  
  // Validate length
  if(myInput.value.length >= 8) {
    length.classList.remove("invalid");
    length.classList.add("valid");
  } else {
    length.classList.remove("valid");
    length.classList.add("invalid");
  }
}

    function onSignIn(googleUser) {
      var profile = googleUser.getBasicProfile();
    /*  console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
      console.log('Name: ' + profile.getName());
      console.log('Image URL: ' + profile.getImageUrl());
      console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.*/
      $('#ID').val(profile.getId());
      $('#user_name').val(profile.getName());
      $('#user_email').val(profile.getEmail());
    }
</script>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
  <?php $this->load->view('partial/footerscript.php')?>

    <script>
        $(document).ready(function () {
            $('#confirmpassword').on('blur', function () {
                var confirm = $(this).val();
                var password = $('#password').val();

                if (password == confirm) {
                    $('#Confirmerror').text('');
                    $('#Save').removeAttr('disabled');
                } else {
                    $('#Confirmerror').text('Confirm Password is not match.');
                    $('#Save').attr('disabled', 'disabled');
                }

            });
        });

        $(document).ready(function(){
            $('#openpopup').on('click', function () {
                $('#login_modal').toggleClass('show');
            });
        });

    </script>

  </body>

</html>