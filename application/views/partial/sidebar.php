<nav class="navbar navbar-vertical navbar-expand-xl navbar-light">


          <div class="d-flex align-items-center">
            <div class="toggle-icon-wrapper mr-1">
              <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-toggle="tooltip" data-placement="left" title="Toggle"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
            </div><a class="navbar-brand" href="<?php echo base_url(); ?>home">
              <div class="d-flex align-items-center py-3">
                  <img class="mr-2" src="<?php echo base_url(); ?>assets/img/illustrations/logo.png" alt="" width="160" />
              </div>
            </a>
          </div>
          <div class="collapse navbar-collapse perfect-scrollbar scrollbar" id="navbarVerticalCollapse">


              <?php if(!empty($this->session->userdata('user_id'))){?>

              <ul class="navbar-nav flex-column">
                  <li class="nav-item"><a class="nav-link dropdown-indicator" href="#home" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="home">
                          <div class="d-flex align-items-center"><span class="nav-link-text">My Account</span>
                          </div>
                      </a>
                      <ul class="nav collapse " id="home" data-parent="#navbarVerticalCollapse">

                          <li class="nav-item"><a class="nav-link" href="<?php echo base_url('user/dashboard')?>">
                                  <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="far fa-list-alt"></span></span><span class="nav-link-text">My Listing</span>
                                  </div>
                              </a>
                          </li>

                          <li class="nav-item"><a class="nav-link"  href="<?php echo base_url('user/MyFavourites')?>">
                                  <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="far fa-heart"></span></span><span class="nav-link-text">Favourites</span>
                                  </div>
                              </a>
                          </li>

                      </ul>
                  </li>

                   <?php if(!empty($ListingDetails) && $ListingDetails[0]->payment_type == 1){?>
                      <div class="navbar-vertical-divider">
                          <hr class="navbar-vertical-hr my-2">
                      </div>

                      <li class="nav-item">
                          <a class="nav-link" href="<?php echo base_url('listing/ManageOffers/'.$ListingDetails[0]->listing_id);?>">
                              <div class="d-flex align-items-center"><span class="nav-link-text">Manage Offers</span>
                              </div>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a class="nav-link" href="<?php echo base_url('listing/ManageGallery/'.$ListingDetails[0]->listing_id);?>">
                              <div class="d-flex align-items-center"><span class="nav-link-text">Manage Gallery</span>
                              </div>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a class="nav-link" href="<?php echo base_url('listing/ManageAwards/'.$ListingDetails[0]->listing_id);?>">
                              <div class="d-flex align-items-center"><span class="nav-link-text">Manage Awards</span>
                              </div>
                          </a>
                      </li>

                  <?php } ?>

                  <div class="navbar-vertical-divider">
                      <hr class="navbar-vertical-hr my-2">
                  </div>

                <!--  <li class="nav-item">
                      <a class="nav-link" href="<?php /*echo base_url('user/upgrade');*/?>">
                          <div class="d-flex align-items-center"><span class="nav-link-text">Upgrade</span>
                          </div>
                      </a>
                  </li>

                  <div class="navbar-vertical-divider">
                      <hr class="navbar-vertical-hr my-2">
                  </div>-->

                  <li class="nav-item">
                      <a class="nav-link " href="javascript:;">
                          <div class="d-flex align-items-center"><span class="nav-link-text">Categories</span>
                          </div>
                      </a>
                  </li>

                  <div class="navbar-vertical-divider">
                      <hr class="navbar-vertical-hr my-2">
                  </div>
              </ul>
              <?php }?>
            <ul class="navbar-nav flex-column pb-5">
                <?php foreach($sidebar as $cat){ ?>
                  <li class="nav-item">
                      <a class="nav-link" href="<?php echo base_url();?>category/<?php echo $cat->category_id?>/<?php echo str_replace(' ','-',$cat->category_name); ?>">
                          <div class="d-flex align-items-center"><span class="nav-link-icon"><span
                                      class="<?php echo $cat->category_icon ?>"></span></span><span
                                  class="nav-link-text"><?php echo $cat->category_name ?> (<?php echo $cat->total;?>)</span>
                          </div>
                    </a>
                  </li>
            <?php }?>
          </ul>
        </div>
        </nav>