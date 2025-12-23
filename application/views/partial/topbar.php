<nav class="navbar navbar-light navbar-glass navbar-top sticky-kit navbar-expand ">

            <button class="btn navbar-toggler-humburger-icon navbar-toggler mr-1 mr-sm-3" type="button" data-toggle="collapse" data-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
            <a class="navbar-brand mr-1 mr-sm-3" href="<?php echo base_url();?>home">
              <div class="d-flex align-items-center">
                  <img class="mr-2" src="<?php echo base_url();?>assets/img/illustrations/logo.png" alt="" width="140" />
              </div>
            </a>
            
            <ul class="navbar-nav align-items-center d-none d-lg-block">
              <li class="nav-item">
                <form class="form-inline search-box" action="<?php echo base_url();?>search" method="post" id="searchForm">
                    <span class="position-absolute fas fa-map-marker text-400 location-box-icon text-dark" onclick="getLocation()"></span>
                 <!-- <input class="form-control rounded-pill location-input w-25 mr-2 ml-2" type="text" placeholder="Location..." aria-label="Location" /><span class="position-absolute fas fa-search text-400 location-box-icon"></span>
                  <input class="form-control rounded-pill btn-outline-primary" type="Submit" Value="Search" />-->
                    <input id="searchTextField" size="50" autocomplete="on" value="<?php if(!empty($location)){ echo $location ;}?>" runat="server" class="form-control border-dark  custom-search-left rounded-pill search-input w-40" type="text" placeholder="Near (Only CA Locations)" name="location" />
                    <input class="form-control border-dark  custom-search-right location-input rounded-pill search-input w-40 pl-2" type="text" placeholder="Find" name="keyword" required="" value="<?php if(!empty($keyword)){ echo $keyword ;}?>"/>
                 <!-- <input id="searchTextField" size="50" autocomplete="on" value="<?php /*if(!empty($location)){ echo $location ;}*/?>" runat="server" class="form-control custom-search-right location-input rounded-pill search-input w-40 pl-2" type="text" placeholder="Near" name="location" />
                 --> <input type="hidden" id="city2" name="city2" />
                  <input type="hidden" id="cityLat" name="cityLat" />
                  <input type="hidden" id="cityLng" name="cityLng" />
                    <span class="position-absolute fas fa-search text-400 search-box-icon text-dark" onclick="$('#searchForm').submit();"></span>
               </form>
              </li>
            </ul>

            <!--<ul class="navbar-nav align-items-center d-none d-lg-block">
              <li class="nav-item topnavbar"><a class="nav-link" href="#">Pricing</a></li>
              <li class="nav-item topnavbar"><a class="nav-link" href="<?php echo base_url();?>user/register">Sign up</a></li>
            </ul>-->
            <ul class="navbar-nav navbar-nav-icons ml-auto flex-row align-items-center">
                <li class="nav-item">
                    <a class="btn-sm btn-primary  mr-3" href="<?php echo base_url('about')?>">Post Listing</a>

                <!--    <a class="nav-link settings-popover mr-2 mb-1" href="<?php /*echo base_url('about')*/?>" >
                        <span class="ripple"></span>
                        <span class="fa-spin position-absolute a-0 d-flex flex-center">
                            <span class="icon-spin position-absolute a-0 d-flex flex-center">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M19.7369 12.3941L19.1989 12.1065C18.4459 11.7041 18.0843 10.8487 18.0843 9.99495C18.0843 9.14118 18.4459 8.28582 19.1989 7.88336L19.7369 7.59581C19.9474 7.47484 20.0316 7.23291 19.9474 7.03131C19.4842 5.57973 18.6843 4.28943 17.6738 3.20075C17.5053 3.03946 17.2527 2.99914 17.0422 3.12011L16.393 3.46714C15.6883 3.84379 14.8377 3.74529 14.1476 3.3427C14.0988 3.31422 14.0496 3.28621 14.0002 3.25868C13.2568 2.84453 12.7055 2.10629 12.7055 1.25525V0.70081C12.7055 0.499202 12.5371 0.297594 12.2845 0.257272C10.7266 -0.105622 9.16879 -0.0653007 7.69516 0.257272C7.44254 0.297594 7.31623 0.499202 7.31623 0.70081V1.23474C7.31623 2.09575 6.74999 2.8362 5.99824 3.25599C5.95774 3.27861 5.91747 3.30159 5.87744 3.32493C5.15643 3.74527 4.26453 3.85902 3.53534 3.45302L2.93743 3.12011C2.72691 2.99914 2.47429 3.03946 2.30587 3.20075C1.29538 4.28943 0.495411 5.57973 0.0322686 7.03131C-0.051939 7.23291 0.0322686 7.47484 0.242788 7.59581L0.784376 7.8853C1.54166 8.29007 1.92694 9.13627 1.92694 9.99495C1.92694 10.8536 1.54166 11.6998 0.784375 12.1046L0.242788 12.3941C0.0322686 12.515 -0.051939 12.757 0.0322686 12.9586C0.495411 14.4102 1.29538 15.7005 2.30587 16.7891C2.47429 16.9504 2.72691 16.9907 2.93743 16.8698L3.58669 16.5227C4.29133 16.1461 5.14131 16.2457 5.8331 16.6455C5.88713 16.6767 5.94159 16.7074 5.99648 16.7375C6.75162 17.1511 7.31623 17.8941 7.31623 18.7552V19.2891C7.31623 19.4425 7.41373 19.5959 7.55309 19.696C7.64066 19.7589 7.74815 19.7843 7.85406 19.8046C9.35884 20.0925 10.8609 20.0456 12.2845 19.7729C12.5371 19.6923 12.7055 19.4907 12.7055 19.2891V18.7346C12.7055 17.8836 13.2568 17.1454 14.0002 16.7312C14.0496 16.7037 14.0988 16.6757 14.1476 16.6472C14.8377 16.2446 15.6883 16.1461 16.393 16.5227L17.0422 16.8698C17.2527 16.9907 17.5053 16.9504 17.6738 16.7891C18.7264 15.7005 19.4842 14.4102 19.9895 12.9586C20.0316 12.757 19.9474 12.515 19.7369 12.3941ZM10.0109 13.2005C8.1162 13.2005 6.64257 11.7893 6.64257 9.97478C6.64257 8.20063 8.1162 6.74905 10.0109 6.74905C11.8634 6.74905 13.3792 8.20063 13.3792 9.97478C13.3792 11.7893 11.8634 13.2005 10.0109 13.2005Z"
                                    fill="#2A7BE4">
                                </path>
                              </svg>
                            </span>
                        </span>
                    </a>
               --> </li>
              
              <?php $userid = $this->session->userdata('user_id') ;

              if(empty($userid)){?>
                 <li class="nav-item dropdown ">
                     <!-- <a class="nav-link pr-0" id="navbarDropdownUser" href="#" data-controls-modal=".dropdown-menu" data-backdrop="static" data-keyboard="false" data-target="#login_modal" data-toggle="dropdown" aria-expanded="false">
                      <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="<?php echo base_url();?>assets/img/team/avatar.png" alt="" />
                        </div>
                    </a> -->

                <a class="btn-sm btn-primary" id="navbarDropdownUser" href="#" data-controls-modal=".dropdown-menu" data-backdrop="static" data-keyboard="false" data-target="#login_modal" data-toggle="dropdown" aria-expanded="false">Login</a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-card" id="login_modal" aria-labelledby="navbarDropdownLogin">
                  <div class="card shadow-none navbar-card-login">
                    <div class="card-body fs--1 p-4 font-weight-normal">
                      <div class="row text-left justify-content-between align-items-center mb-2">
                        <div class="col-auto">
                          <h5 class="mb-0">Log in</h5>
                        </div>
                        <div class="col-auto">
                          <p class="fs--1 text-600 mb-0">or <a href="<?php echo base_url();?>user/register">Create an account</a></p>
                        </div>
                      </div>
                      <form action="<?php echo base_url();?>user/Verify" method="POST">
                        <div class="form-group">
                          <input class="form-control" type="email" name="user_email" autocomplete="off" placeholder="Email address" required="" />
                            <?php if(isset($_GET['usernotfound'])){?>
                                <small class="text-danger" >
                                     <strong>These credentials do not match our records.</strong>
                                     </small>
                            <?php }?>
                        </div>
                        <div class="form-group">
                          <input class="form-control" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" type="password" name="user_password" placeholder="Password"  required=""/>
                        </div>
                        <div class="row justify-content-between align-items-center">
                          <div class="col-auto">
                            <div class="custom-control custom-checkbox">
                              <input class="custom-control-input" type="checkbox" id="modal-checkbox" />
                              <label class="custom-control-label" for="modal-checkbox">Remember me</label>
                            </div>
                          </div>
                          <div class="col-auto"><a class="fs--1" href="<?php echo base_url();?>user/ForgetPassword">Forgot Password?</a></div>
                        </div>
                        <div class="form-group">
                          <button class="btn btn-primary btn-block mt-3" type="submit" name="submit">Log in</button>
                        </div>
                      </form>

                        <div class="dropdown-divider"></div>

                        <div class="dropdown-item px-0 col-lg-12">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-left pt-1" id="LightMode">
                                  <span class="far fa-sun"></span> Light Mode</div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-center">
                                    <div class="custom-control custom-switch d-inline float-right">
                                        <input class="custom-control-input" id="mode" <?php  if($this->input->cookie('theme_mode') == 2 || empty($this->input->cookie('theme_mode'))){ echo "Checked"; }?> type="checkbox" data-home-url="javascript:;" data-url="javascript:;" />
                                        <label class="custom-control-label" for="mode"> </label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-right pt-1" id="darkMode"><span class="far fa-moon"></span> Dark Mode</div>
                            </div>
                        </div>

                      <!--<div class="w-100 position-relative mt-4">
                        <hr class="text-300" />
                        <div class="position-absolute absolute-centered t-0 px-3 bg-white text-sans-serif fs--1 text-500 text-nowrap">or log in with</div>
                      </div>
                      <div class="form-group mb-0">
                        <div class="row no-gutters">
                          <div class="col-sm-6 pr-sm-1"><span class="g-signin2" data-onsuccess="onSignIn"></span><!--<a class="btn btn-outline-google-plus btn-sm btn-block mt-2" href="#"><span class="fab fa-google-plus-g mr-2" data-fa-transform="grow-8"></span> google</a></div>
                          <div class="col-sm-6 pl-sm-1"><a class="btn btn-outline-facebook btn-sm btn-block mt-2" href="#"><span class="fab fa-facebook-square mr-2" data-fa-transform="grow-8"></span> facebook</a></div>

                        </div>
                      </div>-->
                    </div>
                  </div>
                </div>
              </li>

              <?php }else{ ?>
                <li class="nav-item dropdown dropdown-on-hover"><a class="nav-link pr-0" id="navbarDropdownUser" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <div class="avatar avatar-xl">
                    <?php if(empty($this->session->userdata('profile_pic'))){?>
                      <img class="rounded-circle" src="<?php echo base_url();?>assets/img/team/avatar.png" alt="" />
                    <?php }else{ ?>
                      <img class="rounded-circle" src="<?php echo base_url();?>uploads/profile/<?php echo $this->session->userdata('profile_pic')?>" alt="" />

                     <?php }?>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right py-0" aria-labelledby="navbarDropdownUser">
                  <div class="bg-white rounded-soft py-2">
                    <a class="dropdown-item font-weight-bold text-warning" href="<?php echo base_url();?>user/profile">
                      <span><?php //echo ucfirst($this->session->userdata('user_name')); ?> View My Profile</span>
                    </a>

                      <div class="dropdown-divider"></div>

                      <div class="dropdown-item"> 
                      
                      <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-left pt-1" id="LightMode">
                                  <span class="far fa-sun"></span> </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-center">
                                  <div class="custom-control custom-switch d-inline float-right">
                                      <input class="custom-control-input" id="mode" <?php if($this->input->cookie('theme_mode') == 2){ echo "Checked"; }?> type="checkbox" data-home-url="javascript:;" data-url="javascript:;" />
                                      <label class="custom-control-label" for="mode"> </label>
                                  </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-4 col-4 text-right pt-1" id="darkMode">
                                  <span class="far fa-moon"></span> 
                                </div>
                            </div>
                      </div>

                    <div class="dropdown-divider"></div>

                    <?php if(!empty($this->session->userdata('role')) && $this->session->userdata('role') == 1 ){ ?>
                      <a class="dropdown-item" href="<?php echo base_url();?>admin/listing">Admin Panel</a>
                    <?php }?>

                    <?php if($this->session->userdata('role') == 0 ){ ?>
                      <a class="dropdown-item" href="<?php echo base_url();?>user/dashboard">My Listing</a>
                    <?php }?>
                    
                    <?php if($this->session->userdata('role') == 0 ){ ?>
                      <a class="dropdown-item" href="<?php echo base_url();?>user/MyFavourites">View favourites</a>
                    <?php }?>

                    <a class="dropdown-item" href="<?php echo base_url();?>user/logout" >Logout</a>
                  </div>
                </div>
              </li>

              <?php } ?>

            </ul>
          </nav>

<div class="col-lg-12 d-lg-none d-block px-0">
    <div class="mt-2 mb-2">
        <form class="form-inline search-box" action="<?php echo base_url();?>search" method="post">
            <span class="position-absolute fas fa-search text-400 search-box-icon"></span>

            <!-- <input class="form-control rounded-pill location-input w-25 mr-2 ml-2" type="text" placeholder="Location..." aria-label="Location" /><span class="position-absolute fas fa-search text-400 location-box-icon"></span>
             <input class="form-control rounded-pill btn-outline-primary" type="Submit" Value="Search" />-->

            <input class="form-control custom-search-left rounded-pill search-input col-6" type="text" placeholder="Find business e-g party and event organizers" name="keyword" required="" value="<?php if(!empty($keyword)){ echo $keyword ;}?>"/>
            <input id="searchTextField" size="50" autocomplete="on" value="<?php if(!empty($location)){ echo $location ;}?>" runat="server" class="form-control col-6 custom-search-right location-input rounded-pill search-input w-40 pl-2" type="text" placeholder="Near" name="location" />

            <input type="hidden" id="city2" name="city2" />
            <input type="hidden" id="cityLat" name="cityLat" />
            <input type="hidden" id="cityLng" name="cityLng" />

            <span class="position-absolute fas fa-map-marker text-400 location-box-icon" onclick="getLocation()"></span>

        </form>
    </div>
</div>
