<nav class="navbar navbar-vertical navbar-expand-xl navbar-light">
          <div class="d-flex align-items-center">
            <div class="toggle-icon-wrapper mr-1">

              <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-toggle="tooltip" data-placement="left" title="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

            </div><a class="navbar-brand" href="<?php echo base_url(); ?>home">
              <div class="d-flex align-items-center py-3"><img class="mr-2" src="<?php echo base_url(); ?>assets/img/illustrations/logo.png" alt="" width="160" />
              </div>
            </a>
          </div>
          <form method="post" action="<?php echo base_url()?>search/SearchByFilter">
            
          <div class="collapse navbar-collapse perfect-scrollbar max-vh-25 scrollbar" id="navbarVerticalCollapse">
              
            <div class="d-lg-none">
              <ul class="navbar-nav flex-column">
             <li class="nav-item"><a class="nav-link" href="javascript:;">
                  <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-dollar-sign"></span></span><span class="nav-link-text">Pricing </span>
                  </div>
                </a>
              </li>

              <li class="nav-item"><a class="nav-link" href="javascript:;">
                  <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-user-plus"></span></span><span class="nav-link-text"> Sign Up</span>
                  </div>
                </a>
              </li>
             </ul>

               <div class="navbar-vertical-divider">
              <hr class="navbar-vertical-hr my-2" />
            </div>
            </div>


            <ul class="navbar-nav flex-column">
              <?php foreach($sidebar as $cat){?>
                <li class="nav-item pt-2">
                    <div class="d-flex align-items-center">
                        <div class="custom-control custom-checkbox">
                            <input name="Category[]" value="<?php echo $cat->category_id?>" class="custom-control-input" id="<?php echo $cat->category_name?>" type="checkbox" <?php if(!empty($category) && in_array($cat->category_id,$category)){ echo "Checked"; }?>>
                            <label class="custom-control-label" for="<?php echo $cat->category_name?>">
                              <span class="nav-link-text"><?php echo $cat->category_name?></span>
                            </label>
                        </div>
                    </div>
                </li>
            <?php }?>
          </ul>
          </div>
        <!--  <div class="settings px-3 px-xl-0">
            <div class="navbar-vertical-divider">
               <hr class="navbar-vertical-hr my-3" />
            </div>
            <div class="input-group input-group-sm d-flex align-items-center"><label class="mr-1 w-100">Avg. Customer Review: </label>
              <select id="Sort" name="sort" class="custom-select custom-select-sm ">
                  <option value="5" selected="selected"><div class="raty" data-options='{"readOnly":true,"score":5}'></div></option>
                  <option value="4"><div class="raty" data-options='{"readOnly":true,"score":4}'></div></option>
                  <option value="3"><div class="raty" data-options='{"readOnly":true,"score":3}'></div></option>
                  <option value="2"><div class="raty" data-options='{"readOnly":true,"score":2}'></div></option>
                  <option value="1"><div class="raty" data-options='{"readOnly":true,"score":1}'></div></option>
              </select>
            </div>
          </div> -->

          <div class="settings px-3 px-xl-0">
            <div class="navbar-vertical-divider">
              <hr class="navbar-vertical-hr my-3" />
            </div><input type="submit" name="submit" class="btn btn-sm btn-block btn-purchase mb-3" value="Update" />

              <hr class="navbar-vertical-hr my-3" />


          </div>

            </form>

    <div class="collapse navbar-collapse perfect-scrollbar max-vh-50  scrollbar" id="navbarVerticalCollapse">
        <ul class="navbar-nav flex-column pb-5">
            <li class="nav-item"><a class="nav-link dropdown-indicator" href="#home" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="home">
                    <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span><span class="nav-link-text">Category</span>
                    </div>
                </a>
                <ul class="nav collapse " id="home" data-parent="#navbarVerticalCollapse">
                    <?php foreach($sidebar as $cat){?>
                        <li class="nav-item"><a class="nav-link px-0" href="<?php echo base_url();?>category/ViewCategory/<?php echo $cat->category_id?>">
                                <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="<?php echo $cat->category_icon?>"></span></span><span class="nav-link-text"><?php echo $cat->category_name?></span>
                                </div>
                            </a>
                        </li>
                    <?php }?>
                </ul>
            </li>

        </ul>

    </div>


</nav>



