<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Change Password | Feteb.com</title>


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
            <?php $this->load->view('partial/sidebar.php')?>
            <div class="content">
                <?php $this->load->view('partial/topbar.php')?>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb pt-0">
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url(); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item fs--1 active" aria-current="page">
                            <?php echo "Change Password"; ?>
                        </li>
                    </ol>
                </nav>

                <div class="card">
                    <div class="card-body p-4 p-sm-5">
                        <div class="row text-left justify-content-between align-items-center mb-2">
                            <div class="col-auto">
                                <h5>Change Password</h5>
                            </div>
                            <div class="col-auto">

                            </div>
                        </div>
                        <form action="<?php echo base_url();?>user/ChangePassword/<?php echo $userdata[0]->user_id;?>" method="POST">
                            <div class="form-group">
                                <input class="form-control" type="email" placeholder="Email address" value="<?php echo $userdata[0]->user_email;?>" disabled/>
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="password" name="Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  placeholder="Enter Password" required="" />
                            </div>

                            <div class="form-group">
                                <input class="form-control" type="password" placeholder="Enter Confirm Password"  required="" />
                            </div>

                            <div class="form-group">
                                <button class="btn btn-primary btn-block mt-3" type="submit" >Change Password</button>
                            </div>
                        </form>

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