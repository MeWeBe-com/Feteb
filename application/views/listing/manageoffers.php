<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Offers | Biz Directory</title>

    <?php $this->load->view('partial/head.php')?>

    <link href="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.css" rel="stylesheet">

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php'); ?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php'); ?>


            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <?php if ($this->session->userdata('role') == 1){ ?>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('admin/listing'); ?>">Listings</a>
                        </li>
                    <?php }else{ ?>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('user/dashboard'); ?>">My Listings</a>
                        </li>
                    <?php }?>
                    <li class="breadcrumb-item fs--1">
                        <a href="<?php echo base_url('listing/Details/'.$ListingDetails[0]->listing_id); ?>">
                            <?php echo ($ListingDetails[0]->title);?>
                        </a>
                    </li>
                    <li class="breadcrumb-item fs--1  active" aria-current="page">
                        Manage Offers
                    </li>
                </ol>
            </nav>

          <div class="card">
            <div class="card-header">
              <div class="row align-items-center justify-content-between">
                <div class="col-4 col-sm-auto d-flex align-items-center pr-0">
                  <h5 class="fs-0 mb-0 text-nowrap py-2 py-xl-0">Manage Offers</h5>
                </div>
                <div class="col-8 col-sm-auto text-right pl-2">
                  <div class="d-none" id="customers-actions">
                    <div class="input-group input-group-sm">
                      <select class="custom-select cus" aria-label="Bulk actions">
                        <option selected="">Bulk actions</option>
                        <option value="Delete">Delete</option>
                        <option value="Archive">Archive</option>
                      </select>
                      <button class="btn btn-falcon-default btn-sm ml-2" type="button">Apply</button>
                    </div>
                  </div>
                  <div id="customer-table-actions">
                    <a href="<?php echo base_url();?>listing/AddlistingOffers/<?php echo $listing_id;?>" class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">New</span></a>
                  <!--  <button class="btn btn-falcon-default btn-sm mx-2" type="button"><span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Filter</span></button>
                    <button class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-external-link-alt" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Export</span></button>-->
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="falcon-data-table">
                <table class="table table-sm mb-0 table-striped table-dashboard fs--1 data-table border-bottom border-200" data-options='{"searching":true,"responsive":false,"pageLength":12,"info":false,"lengthChange":false,"sWrapper":"falcon-data-table-wrapper","dom":"<&#39;row mx-1&#39;<&#39;col-sm-12 col-md-6&#39;l><&#39;col-sm-12 col-md-6&#39;f>><&#39;table-responsive&#39;tr><&#39;row no-gutters px-1 py-3 align-items-center justify-content-center&#39;<&#39;col-auto&#39;p>>","language":{"paginate":{"next":"<span class=\"fas fa-chevron-right\"></span>","previous":"<span class=\"fas fa-chevron-left\"></span>"}}}'>
                  <thead class="bg-200 text-900">
                    <tr>
                      <th class="align-middle sort">Id</th>
                      <th class="align-middle ">Offer Title</th>  
                      <th class="align-middle no-sort"></th>
                    </tr>
                  </thead>
                  <tbody id="customers"><?php foreach($offers as $offer){ ?>
                    <tr  class="btn-reveal-trigger " id="Remove<?php echo $offer->id;?>">
                      <td class="py-2 align-middle white-space-nowrap customer-name-column"><a href="#">
                          <div class="media d-flex align-items-center">
                            
                            <div class="media-body">
                              <h5 class="mb-0 fs--1"><?php echo $offer->id ;?></h5>
                            </div>
                          </div>
                        </a>
                      </td>
                      <td class="py-2 align-middle">
                       <?php echo $offer->offer_title ;?>
                      </td>
                      <td class="py-2 align-middle white-space-nowrap">
                        <div class="dropdown text-sans-serif">
                          <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal mr-3" type="button" id="customer-dropdown-1" data-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false"><span class="fas fa-ellipsis-h fs--1"></span></button>
                          <div class="dropdown-menu dropdown-menu-right border py-0" aria-labelledby="customer-dropdown-1">
                            <div class="bg-white py-2">
                                <a class="dropdown-item" href="<?php echo base_url()?>listing/Details/<?php echo $offer->listing_id ?>" >View</a>
                                 <a class="dropdown-item" href="<?php echo base_url()?>listing/AddlistingOffers/<?php echo $offer->listing_id ?>/<?php echo $offer->id ?>" >Edit</a>
                              <span class="dropdown-item text-danger Remove cursor-pointer" value="<?php echo $offer->id ?>">Delete</span></div>
                          </div>
                        </div>
                      </td>
                    </tr><?php }?>
                  
                  </tbody>
                </table>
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

<script>
    
    $(document).ready(function(){
          $('.Remove').on('click', function() {
            var gallery_id = $(this).attr('value');
            $.ajax({url: "<?php echo base_url();?>listing/DeleteListingOfferById/"+gallery_id, success: function(result){
             $('#Remove'+gallery_id).remove();
          }
        });
        });
       });

</script>



  </body>
</html>