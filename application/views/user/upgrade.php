<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Biz Directory</title>
   
    <?php $this->load->view('partial/head.php')?>

      <link href="<?php echo base_url();?>assets/lib/datatables-bs4/dataTables.bootstrap4.min.css" rel="stylesheet">
      <link href="<?php echo base_url();?>assets/lib/datatables.net-responsive-bs4/responsive.bootstrap4.css" rel="stylesheet">



  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

          <div class="card">
            <div class="card-header">
              <div class="row align-items-center justify-content-between">
                <div class="col-4 col-sm-auto d-flex align-items-center pr-0">
                  <h5 class="fs-0 mb-0 text-nowrap py-2 py-xl-0">My Listings</h5>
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
                    <a href="<?php echo base_url();?>listing/Pricing" class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">New</span></a>
                  <!--  <button class="btn btn-falcon-default btn-sm mx-2" type="button"><span class="fas fa-filter" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Filter</span></button>
                    <button class="btn btn-falcon-default btn-sm" type="button"><span class="fas fa-external-link-alt" data-fa-transform="shrink-3 down-2"></span><span class="d-none d-sm-inline-block ml-1">Export</span></button>-->
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="falcon-data-table">
                <table class="table table-sm mb-0 table-striped table-dashboard fs--1 data-table border-bottom border-200" data-options='{"searching":true,"responsive":true,"pageLength":10,"info":false,"lengthChange":false,"sWrapper":"falcon-data-table-wrapper","dom":"<&#39;row mx-1&#39;<&#39;col-sm-12 col-md-6&#39;l><&#39;col-sm-12 col-md-6&#39;f>><&#39;table-responsive&#39;tr><&#39;row no-gutters px-1 py-3 align-items-center justify-content-center&#39;<&#39;col-auto&#39;p>>","language":{"paginate":{"next":"<span class=\"fas fa-chevron-right\"></span>","previous":"<span class=\"fas fa-chevron-left\"></span>"}}}'>
                  <thead class="bg-200 text-900">
                    <tr>

                       <th class="align-middle sort">Business Name</th>
                      <th class="align-middle sort">Category</th>
                      
                      <th class="align-middle sort " >Status</th>
                      <th class="align-middle sort " >Action</th>
                      <th class="align-middle no-sort"></th>

                    </tr>
                  </thead>

                  <tbody id="customers">  <form action="<?php echo base_url('user/BulK');?>" method="Post" id="BulkForm">
                      <?php foreach($listings as $list){ ?>
                    <tr class="btn-reveal-trigger" id="Remove<?php echo $list->listing_id;?>">
                      <td class="py-2 align-middle white-space-nowrap customer-name-column">
                          <a href="<?php echo base_url()?>listing/Details/<?php echo $list->listing_id ?>">
                          <div class="media d-flex align-items-center">
                            <div class="media-body">
                              <?php echo ucfirst($list->title); ?>
                            </div>
                          </div>
                        </a></td>
                      <td class="py-2 align-middle">
                          <a href="<?php echo base_url()?>category/ViewCategory/<?php echo $list->category_id ?>">
                              <?php echo $list->category_name ;?>
                          </a>
                      </td>
                      <td class="py-2 align-middle ">
                        <?php  if(empty($list->package_id)){ echo "Free" ;}?>
                        <?php  if($list->package_id == 1){ echo "Standard" ;}?>
                        <?php  if($list->package_id == 2){ echo "Premium" ;}?>
                      </td>

                      <td class="py-2 align-middle ">
                          <?php  if(empty($list->package_id)){ ?>
                            <a href="<?php echo base_url('payment/buyListing/1/'.$list->listing_id)?>">Upgrade to Standard</a>
                              <Br />
                            <a href="<?php echo base_url('payment/buyListing/2/'.$list->listing_id)?>"> Upgrade to Premium </a>
                          <?php } if($list->package_id == 1){ ?>
                          <a href="<?php echo base_url('payment/buyListing/2/'.$list->listing_id)?>"> Upgrade to Premium </a>
                          <?php } if($list->package_id == 2){ echo "Already Upgrade" ;}?>
                      </td>

                      <td class="py-2 align-middle"></td>

                    </tr><?php }?>
                  </form>
                  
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
            $.ajax({url: "<?php echo base_url();?>listing/DeleteListingById/"+gallery_id, success: function(result){
             $('#Remove'+gallery_id).remove();
          }
        });
        });
       });

</script>

  </body>
</html>