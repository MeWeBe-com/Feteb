<nav class="navbar navbar-vertical navbar-expand-xl navbar-light">
  <div class="d-flex align-items-center">
    <div class="toggle-icon-wrapper mr-1">

      <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-toggle="tooltip" data-placement="left" title="Toggle"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>

    </div><a class="navbar-brand" href="<?php echo base_url(); ?>home">
      <div class="d-flex align-items-center py-3"><img class="mr-2" src="<?php echo base_url(); ?>assets/img/illustrations/logo.png" alt="" width="160" />
      </div>
    </a>
  </div>

    <div class="collapse navbar-collapse perfect-scrollbar scrollbar " id="navbarVerticalCollapse">
    <ul class="navbar-nav flex-column">
      <li class="nav-item"><a class="nav-link" href="<?php echo base_url();?>admin/listing"  aria-controls="listing">
          <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="far fa-list-alt"></span></span><span class="nav-link-text">Listing</span><span class="badge badge-pill ml-2 badge-soft-success"></span>
          </div>
        </a>
      </li>

      <li class="nav-item"><a class="nav-link" href="<?php echo base_url();?>admin/"   aria-controls="listing">
          <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-users"></span></span><span class="nav-link-text">Users</span><span class="badge badge-pill ml-2 badge-soft-success"></span>
          </div>
        </a>
      </li>

       <li class="nav-item"><a class="nav-link" href="<?php echo base_url();?>admin/Comments"   aria-controls="listing">
          <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="far fa-comment"></span></span><span class="nav-link-text">Comments</span><span class="badge badge-pill ml-2 badge-soft-success"></span>
          </div>
        </a>
      </li>

        <li class="nav-item"><a class="nav-link" href="<?php echo base_url();?>admin/Packages"   aria-controls="listing">
                <div class="d-flex align-items-center">
                    <span class="nav-link-icon"><span class="far fa-comment"></span></span>
                    <span class="nav-link-text">Packages</span>
                    <span class="badge badge-pill ml-2 badge-soft-success"></span>
                </div>
            </a>
        </li>
    </ul>
  </div>
</nav>