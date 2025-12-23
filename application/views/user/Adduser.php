<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if(!empty($UserDetails)){ echo 'Edit '. $UserDetails[0]->user_name ; }else{ echo "Add User" ;} ?> | Biz Directory</title>
    <link href="../assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>

  </head>
  <body>
    <main class="main" id="top">
      <div class="container" data-layout="container">
        <?php $this->load->view('partial/sidebar.php')?>
        <div class="content">
          <?php $this->load->view('partial/topbar.php')?>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb pt-0">
                    <?php if ($this->session->userdata('role') == 1){ ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('admin'); ?>">Users</a>
                        </li>
                    <?php }else{ ?>
                        <li class="breadcrumb-item">
                            Users
                        </li>
                    <?php }?>

                    <li class="breadcrumb-item active" aria-current="page">
                         <?php if(!empty($UserDetails)){ echo 'Edit '. $UserDetails[0]->user_name ; }else{ echo "Add User" ;} ?>
                    </li>

                </ol>
            </nav>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5><?php if(!empty($UserDetails)){ echo 'Edit '. $UserDetails[0]->user_name ; }else{ echo "Add User" ;} ?></h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" class="form-validation" action="<?php echo base_url();?>user/AddNewUser" enctype="multipart/form-data">

                   <input  type="hidden" value="<?php if(!empty($UserDetails)){ echo $UserDetails[0]->user_id ; } ?>" name="user_id" >

                    <div class="row">
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="first-name">User Name *</label>
                          <input class="form-control" id="first-name" type="text" value="<?php if(!empty($UserDetails)){ echo $UserDetails[0]->user_name ; } ?>" name="user_name" required="">
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="user-email">User Email *</label>
                         <input class="form-control" id="user-email" type="text" value="<?php if(!empty($UserDetails)){ echo $UserDetails[0]->user_email ; } ?>" name="user_email" required="">
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="password">Password</label>
                          <input class="form-control" id="password" type="text" value="" name="user_password" <?php if(empty($UserDetails)){ echo "required" ; } ?> >
                        </div>
                      </div>

                       <div class="col-lg-6">
                        <div class="form-group">
                          <label for="Postcode">Postcode *</label>
                          <input class="form-control" id="Postcode" type="text" value="<?php if(!empty($UserDetails)){ echo $UserDetails[0]->postcode ; } ?>" name="postcode" required="">
                        </div>
                      </div>
                        <div class="col-lg-6">
                        <div class="form-group">
                          <label for="event-city">Phone *</label>
                          <input class="form-control" id="event-city" type="text" placeholder="phone" name="phone" required="" value="<?php if(!empty($UserDetails)){ echo $UserDetails[0]->phone ; } ?>">
                        </div>
                      </div>
                      
                      <div class="col-lg-6">
                        <div class="form-group">
                            <label for="email1" class="w-100">Profile Image <?php if(!empty($UserDetails[0]->profile_pic)){ ?> <span class="float-right"><a target="_blank" href="<?php echo base_url('uploads/profile/'.$UserDetails[0]->profile_pic);?>"> View Original Image </a></span> <?php } ?>  </label>
                         

                          <div class="custom-file">
                            <input onchange="fileSelect()" class="custom-file-input" id="customFile" type="file" name="profile_pic">
                            <label class="custom-file-label TitleEmphasis" for="customFile">Choose file</label>
                          </div>

                        </div>
                      </div>

                      <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Save </button>
                      </div>
                    </div>
                  </form>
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

  </body>
</html>

<script>

function getFileName (str) {
  if (str.length > 22) {
    return str.substr(-22)
  }

  return str
}


 

function fileSelect(){

  var fileName = $('#customFile').val();
  var newfilename = getFileName(fileName);
  console.log(newfilename)
  $('#customFile').val(newfilename);

}

</script>