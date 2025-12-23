<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pricing | Biz Directory</title>
      <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Business listing packages</h5>
              </div>
            </div>
            <div class="card-body">
              <div class="row no-gutters">
               <!-- <div class="col-12 mb-3">
                  <div class="row justify-content-center justify-content-sm-between">
                    <div class="col-sm-auto text-center">
                      <h5 class="d-inline-block">Billed Annually</h5><span class="badge badge-soft-success badge-pill ml-2">Save 25%</span>
                    </div>
                    <div class="col-sm-auto d-flex flex-center fs--1 mt-1 mt-sm-0">
                      <label class="mr-2 mb-0" for="customSwitch1">Monthly</label>
                      <div class="custom-control custom-switch">
                        <input class="custom-control-input" id="customSwitch1" type="checkbox" checked>
                        <label class="custom-control-label" for="customSwitch1">Yearly</label>
                      </div>
                    </div>
                  </div>
                </div>-->
                <div class="col-lg-4 border-top border-bottom">
                  <div class="h-100">
                    <div class="text-center p-4">
                      <h3 class="font-weight-normal my-0">Basic</h3>
                      <p class="mt-3">For teams that need to create project plans with confidence.</p>
                      <h2 class="font-weight-medium my-4"> <sup class="font-weight-normal fs-2 mr-1">&dollar;</sup>0<small class="fs--1 text-700">/ month</small></h2>
                        <a class="btn btn-outline-primary" href="<?php echo base_url();?>listing/Addlisting/<?php echo md5('0')?>">Create listing</a>
                    </div>
                    <hr class="border-bottom-0 m-0">
                    <div class="text-left px-sm-4 py-4">
                      <ul class="list-unstyled mt-3">
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business listing  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Business offers  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Business awards </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Business gallery </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Business information page </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Top of category listing </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Homepage feature listing </li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 border-top border-bottom">
                  <div class="h-100" style="background-color: rgba(115, 255, 236, 0.18)">
                    <div class="text-center p-4">
                      <h3 class="font-weight-normal my-0">Standard </h3>
                      <p class="mt-3">For teams and companies that need to manage work across initiatives.</p>
                      <h2 class="font-weight-medium my-4"> <sup class="font-weight-normal fs-2 mr-1">&dollar;</sup>2<small class="fs--1 text-700">/ month</small></h2><a class="btn btn-primary" href="<?php echo base_url();?>listing/Addlisting/<?php echo md5('1')?>">Create listing</a>
                    </div>
                    <hr class="border-bottom-0 m-0">
                    <div class="text-left px-3 px-sm-4 py-4">
                      <ul class="list-unstyled mt-3">
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business listing  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business offers  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business awards </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business gallery </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business information page </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Top of category listing </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-times text-danger"></span> Homepage feature listing </li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="col-lg-4 border-top border-bottom">
                  <div class="h-100">
                    <div class="text-center p-4">
                      <h3 class="font-weight-normal my-0">Premium</h3>
                      <p class="mt-3">For organizations that need additional security and support.</p>
                      <h2 class="font-weight-medium my-4"> <sup class="font-weight-normal fs-2 mr-1">&dollar;</sup>5<small class="fs--1 text-700">/ month</small></h2><a class="btn btn-outline-primary" href="<?php echo base_url();?>listing/Addlisting/<?php echo md5('2')?>">Create listing</a>
                    </div>
                    <hr class="border-bottom-0 m-0">
                    <div class="text-left px-sm-4 py-4">
                    
                      <ul class="list-unstyled mt-3">
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business listing  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business offers  </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business awards </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business gallery </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Business information page </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Top of category listing </li>
                        <li class="py-1 fs--1"><span class="mr-2 fas fa-check text-success"></span> Homepage feature listing </li>
                      </ul>
                    </div>
                  </div>
                </div>
               
              </div>
            </div>
          </div> </div>
         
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

   <script>
      
       $(document).ready(function(){
          $('.Remove').on('click', function() {
            var gallery_id = $(this).attr('value');
            $.ajax({url: "<?php echo base_url();?>listing/DeleteListingAwardsById/"+gallery_id, success: function(result){
             $('#Remove'+gallery_id).remove();
          }
        });
        });
       });



   </script>

  </body>
</html>