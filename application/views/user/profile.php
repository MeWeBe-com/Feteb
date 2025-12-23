<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo ucfirst($userdetails[0]->user_name) ; ?> Profile | Biz Directory</title>
  
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

          <div class="card mb-3">
            <div class="card-header position-relative min-vh-25 mb-7">
              <div class="bg-holder rounded-soft rounded-bottom-0" style="background-image:url(../assets/img/generic/4.jpg);">
              </div>
              <!--/.bg-holder-->

              <div class="avatar avatar-5xl avatar-profile">
                  <?php if(empty($userdetails[0]->profile_pic)){ ?>
                  <img class="rounded-circle img-thumbnail shadow-sm" src="<?php echo base_url();?>assets/img/team/avatar.png" width="200" alt="" />
                  <?php }else{ ?>
                  <img class="rounded-circle img-thumbnail shadow-sm" src="<?php echo base_url();?>uploads/profile/<?php echo $userdetails[0]->profile_pic ;?>" width="200" alt="" />
                  <?php }?>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-lg-12">
                  <a class="btn btn-falcon-primary btn-sm px-3" href="<?php echo base_url('user/Adduser/'.$this->session->userdata('user_id'))?>">Change picture</a>
                    <?php if($this->session->userdata('role') == 0){?>
                        <a class="btn btn-falcon-default btn-sm px-3 ml-2" href="<?php echo base_url('user/MyFavourites/')?>">View favourites</a>
                    <?php }?>
                  <hr class="border-dashed my-4 d-lg-none" />
                </div>
              </div>
            </div>
          </div>
          <div class="row no-gutters">
            <div class="col-lg-12 ">
              <div class="card mb-3">
                <div class="card-header bg-light d-flex justify-content-between">
                  <h5 class="mb-0">Your Profile</h5><a class="text-sans-serif" href="<?php echo base_url();?>user/Adduser/<?php echo $this->session->userdata('user_id'); ?>">Edit Profile</a>
                </div>
                <div class="card-body ">

                  <div class="row no-gutters mt-3">
                    <div class="col-lg-8 col-md-6 col-sm-8 col-12">
                      <div class="row no-gutters">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                          <p>Name</p>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                          <p> <?php echo ucfirst($userdetails[0]->user_name) ; ?></p>
                        </div>
                      </div>

                      <div class="row no-gutters">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                          <p>Email</p>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                          <p><?php echo $userdetails[0]->user_email; ?></p>
                        </div>
                      </div>

                      <div class="row no-gutters">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                          <p>Postcode</p>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                          <p><?php echo $userdetails[0]->postcode; ?></p>
                        </div>
                      </div>

                      <div class="row no-gutters">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                          <p>Phone</p>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                          <p><?php echo $userdetails[0]->phone; ?></p>
                        </div>
                      </div>

                      <div class="row no-gutters">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                          <p>Date joined</p>
                        </div>

                        <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                          <p><?php  echo date("dS F Y", strtotime($userdetails[0]->created_at)); ?></p>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
          
     <!--    <div class="row no-gutters">
            <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                <h4 class="mb-3">Your Profile</h4>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 col-6">
                <a class="btn btn-primary badge-pill px-4 btn-sm" href="javascript:;">
                  Edit 
                </a>
            </div>
          </div>

          <div class="row no-gutters mt-3">
            <div class="col-lg-8 col-md-6 col-sm-8 col-12">
                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Name</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p> <?php echo ucfirst($userdetails[0]->user_name) ; ?></p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Email</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p><?php echo $userdetails[0]->user_email; ?></p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Postcode</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p><?php echo $userdetails[0]->postcode; ?></p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Phone</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p><?php echo $userdetails[0]->phone; ?></p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Date joined</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p><?php  echo date("dS F Y", strtotime($userdetails[0]->created_at)); ?></p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <div class="col-lg-4 col-md-4 col-sm-6 col-5">
                    <p>Subscription</p>
                  </div>

                  <div class="col-lg-8 col-md-8 col-sm-6 col-7">
                    <p>Quarterly</p>
                  </div>
                </div>

                <div class="row no-gutters">
                  <a class="btn btn-primary badge-pill px-4 btn-sm" href="javascript:;">
                    View favourites 
                  </a>
                </div>

            </div>

            <div class="col-lg-4 col-md-6 col-sm-4 col-12">
                <div class="col-lg-8 mt-3 mt-lg-0 mt-md-0 mt-sm-0">
                    <img width="100%" src="<?php echo base_url();?>uploads/profile/<?php echo $userdetails[0]->profile_pic ;?>" />               
                </div>

                <div class="col-lg-8 ">
                    <a href="javascript:;" class="btn btn-primary badge-pill w-100 mt-3">Change</a>
                    <br />
                    <a href="javascript:;" class="btn btn-danger badge-pill w-100 mt-3">Delete</a>               
                </div>
            </div>
          </div> -->

         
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

  </body>
</html>