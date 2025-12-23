<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search | Biz Directory</title>
    
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php  $this->load->view('partial/topbar.php')?>

          <?php  //$this->load->view('partial/searchform.php')?>

           <div class="card mb-3">
             <div class="card-header bg-light d-flex ">

              <div class="row justify-content-between align-items-center w-100">
                <div class="col-sm-auto mb-2 mb-sm-0">
                  <h5>Search Result</h5>
                </div>
                <div class="col-sm-auto  pr-0">
                  <form class="d-inline-block ">
                    <div class="input-group input-group-sm d-flex align-items-center"><small class="mr-1">Sort by: </small><select id="Sort" class="custom-select custom-select-sm ">
                    <option value='recently' selected="selected">Recently added</option>
                    <option value='viewed'>Most viewed</option>
                  </select></div>
                  </form>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row listing-container">

                <?php foreach($Results as $result){ ?>

                  <div class="mb-4 col-md-6 col-lg-4 main-listing">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3 listing-child" data-views="<?php echo $result->views; ?>" data-added="<?php  echo date("dmY", strtotime($result->created_at));   ?>">
                    <div class="overflow-hidden">
                      <div class="position-relative rounded-top overflow-hidden"><a class="d-block" href="<?php echo base_url();?>listing/Details/<?php echo $result->listing_id; ?>"><img class=" rounded-top" src="<?php echo base_url();?>uploads/listing/<?php echo $result->listing_image; ?>" width="100%" height="188px" alt="" /></a>
                      </div>
                      <div class="p-3">
                        <h5 class="fs-0"><a class="text-dark" href="<?php echo base_url();?>listing/Details/<?php echo $result->listing_id; ?>"><?php echo ucfirst($result->title); ?></a></h5>
                        <p class="fs--1 mb-3"><a class="text-500" href="<?php echo base_url();?>listing/Details/<?php echo $result->listing_id; ?>">
                          <?php echo substr($result->description,0,150).'...' ;  ?></a></p>
                        <p class="fs--1">Loc: <strong class="text-success"><?php echo $result->town; ?>, <?php echo $result->city; ?></strong></p>
                       
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                     <div class=""><a class="rounded d-flex align-items-center mr-3" href="#!"><img src="<?php echo base_url();?>assets/img/illustrations/like-inactive.png" alt="" width="20"><span class="ml-1">Like </span> </a></div>
                      <div><a class="btn btn-sm btn-falcon-default" href="<?php echo base_url();?>listing/Details/<?php echo $result->listing_id; ?>" data-toggle="tooltip" data-placement="top" title="View Details"><span class="fas fa-search-plus"></span></a></div>
                    </div>
                  </div>
                </div>


                <?php } ?>

                <?php /*?>

                     <div class="mb-3 col-md-12 col-lg-12">
                  <div class="border rounded h-100 d-flex flex-column justify-content-between pb-3">
                    <div class="overflow-hidden">
                      <div class="p-3">

                        <div class="row justify-content-between align-items-center mb-2">
                          <div class="col-sm-auto mb-2 mb-sm-0">
                            <h5 class="fs-0"><a class="text-dark" href="<?php echo base_url(); ?>listing/Details/<?php echo $result->listing_id; ?>"><?php echo ucfirst($result->title); ?></a></h5>
                          </div>
                          <div class="col-sm-auto">
                             <div><span class="mr-2">0.5 miles away</span><span class="fa fa-star text-warning"></span><span class="fa fa-star text-warning"></span><span class="fa fa-star text-warning"></span><span class="fa fa-star text-warning"></span><span class="fa fa-star text-300"></span><span class="ml-1"></span>
                              </div>
                          </div>
                        </div>

                      
                        <p class="fs--1 mb-1">
                          <a class="text-500" href="<?php echo base_url(); ?>listing/Details/<?php echo $result->listing_id; ?>">
                       
                          <?php echo substr($result->description,0,250).'...' ;  ?>
                          </a>
                        </p>
                      </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between px-3">
                      <div> <a href="<?php echo base_url(); ?>listing/Details/<?php echo $result->listing_id; ?>" class="btn btn-primary d-inline align-middle badge-pill btn-sm">
                      View Details
                    </a></div>
                    </div>
                  </div>
                </div>

                <?php */?>


                

                
              </div>
            </div>
          </div>

         
          <?php  $this->load->view('partial/footer.php')?>
        </div>
      </div>
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
   <?php  $this->load->view('partial/footerscript.php')?>

    <script>
      
   $('body').on('change', '#Sort', function () {
      sort = $(this).val();

      var cont = $(".listing-container");
      var arr = $.makeArray(cont.children(".main-listing"));

      if(sort == 'viewed'){
       
        arr.sort(function(a, b) {                              
          var textA = +$(a).find('.listing-child').attr('data-views');
          var textB = +$(b).find('.listing-child').attr('data-views');

          if (textA < textB) return 1;
          if (textA > textB) return -1;

          return 0;
        });

        cont.empty();

        $.each(arr, function() {
            cont.append(this);
        });
      }

      if(sort == 'recently'){

          arr.sort(function(a, b) {
            var dateA = $(a).find('.listing-child').attr('data-added');
            var dateB = $(b).find('.listing-child').attr('data-added');
           
           if (dateA < dateB) return 1;
           if (dateA > dateB) return -1;

          return 0;
          });

        cont.empty();

        $.each(arr, function() {
            cont.append(this);
        });
      }

    });

   </script>

  </body>
</html>