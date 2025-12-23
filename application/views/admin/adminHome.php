<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Biz Directory</title>
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicons/favicon-16x16.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicons/favicon.ico">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <?php $this->load->view('partial/head.php')?>

    <link href="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.css" rel="stylesheet">



  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/adminsidebar')?>
        <div class="content">
          <?php $this->load->view('partial/topbar')?>

          <div class="card">
            <div class="card-header">
              <div class="row align-items-center justify-content-between">
                <div class="col-4 col-sm-auto d-flex align-items-center pr-0">
                  <h5 class="fs-0 mb-0 text-nowrap py-2 py-xl-0">Users</h5>
                </div>
                <div class="col-8 col-sm-auto text-right pl-2">
                  <div class="d-none" id="customers-actions">
                    <div class="input-group input-group-sm">
                      <select class="custom-select cus" aria-label="Bulk actions">

                        <option value="Delete">Delete</option>

                      </select>
                      <button form="BulkForm"  class="btn btn-falcon-default btn-sm ml-2" type="submit">Apply</button>
                    </div>
                  </div>
                  <div id="customer-table-actions">
                    <a href="<?php echo base_url();?>user/Adduser" class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">New</span></a>
                   <!-- <button class="btn btn-falcon-default btn-sm mx-2" type="button"><span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Filter</span></button>
                    <button class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-external-link-alt" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Export</span></button>
                 --> </div>
                </div>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="falcon-data-table">   <form method="Post" action="<?php echo base_url('admin/BulKUser')?>" id="BulkForm">
                <table class="table table-sm mb-0 table-striped table-dashboard fs--1 data-table border-bottom border-200" data-options='{"searching":false,"responsive":false,"pageLength":12,"info":false,"lengthChange":false,"sWrapper":"falcon-data-table-wrapper","dom":"<&#39;row mx-1&#39;<&#39;col-sm-12 col-md-6&#39;l><&#39;col-sm-12 col-md-6&#39;f>><&#39;table-responsive&#39;tr><&#39;row no-gutters px-1 py-3 align-items-center justify-content-center&#39;<&#39;col-auto&#39;p>>","language":{"paginate":{"next":"<span class=\"fas fa-chevron-right\"></span>","previous":"<span class=\"fas fa-chevron-left\"></span>"}}}'>
                  <thead class="bg-200 text-900">
                    <tr>
                      <th class="align-middle no-sort pr-3">
                        <div class="custom-control custom-checkbox">
                          <input class="custom-control-input checkbox-bulk-select" id="checkbox-bulk-customers-select" type="checkbox" data-checkbox-body="#customers" data-checkbox-actions="#customers-actions" data-checkbox-replaced-element="#customer-table-actions" />
                          <label class="custom-control-label" for="checkbox-bulk-customers-select"></label>
                        </div>
                      </th>
                      <th class="align-middle sort">Name</th>
                      <th class="align-middle sort">Email</th>
                      <th class="align-middle sort">Phone</th>
                      <th class="align-middle sort pl-5" >Postcode</th>
                      <th class="align-middle sort">Joined</th>
                      <th class="align-middle no-sort"></th>
                    </tr>
                  </thead>


                  <tbody id="customers"><?php foreach($Users as $user){ ?>
                    <tr class="btn-reveal-trigger">
                      <td class="py-2 align-middle white-space-nowrap">
                        <div class="custom-control custom-checkbox">
                          <input name="users[]" class="custom-control-input checkbox-bulk-select-target" type="checkbox" id="customer-checkbox-<?php echo $user->user_id ;?>" value="<?php echo $user->user_id ;?>"/>
                          <label class="custom-control-label" for="customer-checkbox-<?php echo $user->user_id ;?>"></label>
                        </div>
                      </td>
                      <td class="py-2 align-middle white-space-nowrap customer-name-column"><a href="#">
                          <div class="media d-flex align-items-center">
                            <div class="avatar avatar-xl mr-2">
                              <img class="rounded-circle" src="<?php echo base_url();?>uploads/profile/<?php echo $user->profile_pic ;?>" alt="" />
                            </div>
                            <div class="media-body">
                              <h5 class="mb-0 fs--1"><?php echo ucfirst($user->user_name) ;?></h5>
                            </div>
                          </div>
                        </a></td>
                      <td class="py-2 align-middle"><a href="mailto:<?php echo $user->user_email ;?>"><?php echo $user->user_email ;?></a></td>
                      <td class="py-2 align-middle white-space-nowrap"> <a href="tel:<?php echo $user->phone ;?>"><?php echo $user->phone ;?></a></td>
                      <td class="py-2 align-middle pl-5"><?php echo $user->postcode ;?></td>
                      <td class="py-2 align-middle"><?php $date = date_create($user->created_at); echo date_format($date,"d/m/Y");?></td>
                      <td class="py-2 align-middle white-space-nowrap">
                        <div class="dropdown text-sans-serif">
                          <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal mr-3" type="button" id="customer-dropdown-1" data-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs--1"></span></button>
                          <div class="dropdown-menu dropdown-menu-right border py-0" aria-labelledby="customer-dropdown-1">
                            <div class="bg-white py-2">
                              <a class="dropdown-item" href="<?php echo base_url();?>user/Adduser/<?php echo $user->user_id ;?>">Edit</a>
                              <a class="dropdown-item text-danger" href="#!">Delete</a></div>
                          </div>
                        </div>
                      </td>
                    </tr><?php }?>

                  </tbody>
                </table></form>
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
 

   <script src="<?php echo base_url();?>assets/lib/datatables/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables.net-responsive/dataTables.responsive.js"></script>
<script src="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.js"></script>



  </body>
</html>