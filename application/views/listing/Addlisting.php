<!DOCTYPE html>
<html lang="en-US" dir="ltr">

  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New Listing | FeteB</title>
    
    <meta name="theme-color" content="#ffffff">   <link href="<?php echo base_url();?>assets/lib/dropzone/dropzone.min.css" rel="stylesheet">
    <?php $this->load->view('partial/head.php')?>
      <link href="<?php echo base_url();?>assets/lib/toastr/toastr.min.css" rel="stylesheet">



<style>
      /* Always set the map height explicitly to define the size of the div
       * element that contains the map. */
      #map {
        height: 100%;
      }
      /* Optional: Makes the sample page fill the window. */
      html, body {
        height: 100%;
        margin: 0;
        padding: 0;
      }
    </style>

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
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('admin/listing'); ?>">Listings</a>
                        </li>
                    <?php }else{ ?>
                        <li class="breadcrumb-item fs--1">
                            <a href="<?php echo base_url('user/dashboard'); ?>">My Listings</a>
                        </li>
                    <?php }?>

                    <li class="breadcrumb-item fs--1 active" aria-current="page">
                        Add/Edit Listing
                    </li>
                </ol>
            </nav>

          <div class="card mb-3">
             <div class="card-header bg-light d-flex ">
              <div>
                <h5>Add Listing</h5>
              </div>
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo base_url();?>listing/AddNewListing" enctype="multipart/form-data">

                  <input type="hidden" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->listing_id ; } ?>" name="listing_id">

                  <input type="hidden" value="<?php if(!empty($package_id)){ echo $package_id ; } ?>" name="package_id">

                    <div class="row">
                     
                      <?php if($this->session->userdata('role') == 1 ){ ?>

                        <div class="col-lg-6">
                        <div class="form-group">
                          <label for="first-name">Title *</label>
                          <input maxlength="70" class="form-control" id="first-name" type="text" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->title ; } ?>" name="title" required="">
                        </div>
                      </div>

                       <div class="col-lg-6">
                        <div class="form-group">
                          <label for="last-name">Users</label>
                          <select class="custom-select  pt-1 pn-1" id="field-type" name="user_id" required="">
                            <option value=''>Select User</option>
                            <?php foreach($users as $user){ ?> 
                              <option <?php if(!empty($ListingDetails) && $user->user_id == $ListingDetails[0]->user_id){ echo "selected" ; }?> value="<?php echo $user->user_id; ?>"> <?php echo $user->user_name; ?></option>
                            <?php }?>
                          </select>
                        </div>
                      </div>


                      <?php }else{ ?>

                      <div class="col-lg-12">
                        <div class="form-group">
                          <label for="first-name">Title *</label>
                          <input maxlength="70" class="form-control" id="first-name" type="text" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->title ; } ?>" name="title" required="">
                        </div>
                      </div>

                       <input type="hidden" value="<?php echo $this->session->userdata('user_id'); ?>" name="user_id">

                      <?php }?>

                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="last-name">Category *</label>
                          <select class="custom-select selectpicker  pt-1 pn-1" id="field-type" name="category_id" required="">
                            <option value=''>Select Category</option>
                            <?php foreach($Categories as $cat){ ?> 
                              <option <?php if(!empty($ListingDetails) && $cat->category_id == $ListingDetails[0]->category_id){ echo "selected" ; }?> value="<?php echo $cat->category_id; ?>"> <?php echo $cat->category_name; ?></option>
                            <?php }?>
                          </select>
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="phone" class="w-100">Mobile Number * <span class="float-right fa fa-question-circle ml-2" data-toggle="tooltip" data-placement="top" title="Type your Whatsapp number in international format so viewers can contact you."></span></label>
                          <input class="form-control" id="phone" placeholder="+1 XXX XXX XXXX" maxlength="15" type="text" value="<?php if(!empty($this->session->userdata('phone'))){ echo $this->session->userdata('phone');}?><?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->number ; } ?>" name="number" required="">
                        </div>
                      </div>

                       <div class="col-lg-4">
                        <div class="form-group">
                          <label for="phone2">Mobile Number (2)</label>
                          <input class="form-control" id="phone2" placeholder="+1 XXX XXX XXXX" maxlength="15" type="text" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->number_two ; } ?>" name="number_two" >
                        </div>
                      </div>

                       <div class="col-lg-4">
                        <div class="form-group">
                          <label >Website </label>
                          <input placeholder="https://abc.com" class="form-control" id="website" type="url" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->website ; } ?>" name="website" >
                        </div>
                      </div>

                      <div class="col-lg-4">
                        <div class="form-group">
                          <label class="w-100" for="customFile">Feature Image <?php if(!empty($ListingDetails[0]->listing_image)){ ?> <span class="float-right"><a target="_blank" href="<?php echo base_url('uploads/listing/'.$ListingDetails[0]->listing_image);?>"> View Original Image </a></span> <?php } ?></label>
                           <div class="custom-file">
                            <input class="custom-file-input" id="customFile" type="file" name="listing_img" >
                            <label class="custom-file-label TitleEmphasis" for="customFile">Choose file</label>
                          </div>

                        </div>
                      </div>

                        <?php if($this->uri->segment(3) != 'cfcd208495d565ef66e7dff9f98764da'){?>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label >Youtube Channel ID </label>
                                    <input placeholder="Youtube Channel ID" class="form-control"  type="text" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->youtube ; } ?>" name="youtube" >
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label >Page Option </label><br />
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" id="pageoption1" type="radio" name="pageoption" <?php if(!empty($ListingDetails) && $ListingDetails[0]->pageoption == '1' ){ echo 'checked="checked"' ; } ?> value="1">
                                        <label class="custom-control-label" for="pageoption1">Single Page</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input class="custom-control-input" id="pageoption2" type="radio" name="pageoption" <?php if(!empty($ListingDetails) && $ListingDetails[0]->pageoption == '0' ){ echo 'checked="checked"' ; } ?> value="0">
                                        <label class="custom-control-label" for="pageoption2">Tabbed Page</label>
                                    </div>
                                </div>
                            </div>

                        <?php }?>

                        <div class="form-group">
                         <!-- <label for="street">Street *</label>-->
                          <input class="form-control" id="street" type="hidden" placeholder="Street" name="street" required="" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->street ; } ?>">
                        </div>

                        <div class="form-group">
                          <!--<label for="city">City *</label>-->
                          <input class="form-control" id="city" type="hidden" placeholder="City" name="city" required="" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->city ; } ?>">
                          <input class="form-control" id="state" type="hidden" placeholder="State" name="state" required="" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->state ; } ?>">
                        </div>

                        <div class="form-group">
                      <!--    <label for="zipcode">Postal Code *</label>-->
                          <input class="form-control" id="zipcode" type="hidden" placeholder="Postal Code" name="zip_code" required="" value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->zip_code ; } ?>">
                        </div>

                        <div class="form-group">
                          <input class="form-control" type="hidden" id="lat"  name="lat"  value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->lat ; } ?>">
                           
                        </div>

                        <div class="form-group">
                          <input class="form-control" type="hidden" id="lng" name="long"  value="<?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->long ; } ?>">
                        </div>
                        
                      <div class="col-12">
                        <div class="form-group min-vh-30">
                          <label for="intro">Description</label>
                          <textarea class="form-control d-none tinymce " id="intro"  cols="10" rows="3" name="description"><?php if(!empty($ListingDetails)){ echo $ListingDetails[0]->description ; } ?></textarea>
                        </div>
                      </div>

                      <div class="col-12">

                        <h6>Methods of Payment Accepted:</h6>

                        <?php foreach($PaymentMethods as $method){ ?>

                           <?php if(!empty($ListingDetails)){ $payments = json_decode($ListingDetails[0]->payment_method);  }else{$payments ='';}
                        ?>

                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" id="<?php echo lcfirst($method->method_name);?>" type="checkbox" name="payment[]" value="<?php echo lcfirst($method->method_name);?>" <?php if(!empty($payments)){ foreach($payments as $payment){ if($payment == lcfirst($method->method_name) ){ echo "checked"; }}}?>>
                              <label class="custom-control-label" for="<?php echo lcfirst($method->method_name);?>"><?php echo $method->method_name; ?></label>
                        </div>

                       <?php }?>

                      </div>

                      <?php if($this->session->userdata('role') == 1){?>

                       <div class="card-body w-100">
                        <div class="row justify-content-between align-items-center">
                          <div class="col-md">
                            <h5 class="mb-2 mb-md-0">Admin Area</h5>
                          </div>
                          <div class="col-auto"></div>
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="form-group">
                          <label for="last-name">Listing Type</label>
                          <select class="custom-select custom-select-sm pt-1 pn-1" id="field-type" name="payment_type">
                            <option value=''>Select Type</option>
                          
                              <option <?php if(!empty($ListingDetails) &&  $ListingDetails[0]->payment_type == 0){ echo "selected" ; }?> value="0"> Unpaid</option>
                               <option <?php if(!empty($ListingDetails) &&  $ListingDetails[0]->payment_type == 1){ echo "selected" ; }?> value="1"> Paid</option>
                           
                          </select>
                        </div>
                      </div>

                       <div class="col-lg-6">
                        <div class="form-group">
                          <label for="last-name">Featured</label>
                          <select class="custom-select custom-select-sm pt-1 pn-1" id="field-type" name="featured">
                            <option value=''>Select Type</option>
                          
                              <option <?php if(!empty($ListingDetails) &&  $ListingDetails[0]->featured == 0){ echo "selected" ; }?> value="0"> No</option>
                               <option <?php if(!empty($ListingDetails) &&  $ListingDetails[0]->featured == 1){ echo "selected" ; }?> value="1">  Yes</option>
                           
                          </select>
                        </div>
                      </div>

                       <?php }?>

                      <div class="card-body w-100 pt-3 pb-2 pl-3">
                        <div class="row justify-content-between align-items-center">
                          <div class="col-md">
                            <h6 class="mb-2 mb-md-0">When are you open for business?</h6>
                          </div>
                          <div class="col-auto"></div>
                        </div>
                      </div>

                      <?php 

                      $days = array('0' => 'Monday', '1' => 'Tuesday', '2' => 'Wednesday', '3' => 'Thursday', '4' => 'Friday', '5' => 'Saturday','6' => 'Sunday' );

                      if(!empty($ListingDetails) && !empty($ListingDetails[0]->opening_hours)){
                        $hours = json_decode($ListingDetails[0]->opening_hours); 
                      }else{
                        $hours = '';
                      }

                      if(!empty($hours)){
                        foreach($hours as $key => $hour){?>

                          <div class="col-lg-12">
                             <label class="mb-2 mb-2 fs--1"><?php echo $days[$key] ;?></label>
                          </div>

                          <div class="col-sm-6">
                            <div class="form-group">
                              <label for="end-time " class="fs--1">Start Time</label>
                              <input class="form-control datetimepicker" id="start-time" type="text" name="opening[<?php echo $key;?>][start_time]" data-options='{"enableTime":true,"noCalendar":true,"dateFormat":"H:i"}' value="<?php echo $hour->start_time ;?>">
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="form-group">
                              <label for="end-time" class="fs--1">End Time</label>
                              <input class="form-control datetimepicker" id="end-time" type="text" name="opening[<?php echo $key;?>][end_time]" data-options='{"enableTime":true,"noCalendar":true,"dateFormat":"H:i"}' value="<?php echo $hour->end_time ;?>">
                            </div>
                          </div>

                        <?php 
                        }
                      }else{
                        foreach($days as $key => $day){?>

                          <div class="col-lg-12">
                             <label class="mb-2 mb-2 fs--1"><?php echo $day ;?>: </label>
                          </div>

                          <div class="col-sm-6">
                            <div class="form-group">
                              <label for="end-time " class="fs--1">Start Time</label>
                              <input class="form-control datetimepicker" id="start-time" type="text" name="opening[<?php echo $key;?>][start_time]" data-options='{"enableTime":true,"noCalendar":true,"dateFormat":"H:i"}' >
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="form-group">
                              <label for="end-time" class="fs--1">End Time</label>
                              <input class="form-control datetimepicker" id="end-time" type="text" name="opening[<?php echo $key;?>][end_time]" data-options='{"enableTime":true,"noCalendar":true,"dateFormat":"H:i"}' >
                            </div>
                          </div>

                        <?php 
                        }
                      }
                      ?>

                      <div class="card-body w-100">
                        <div class="row justify-content-between align-items-center">
                          <div class="col-md">
                            <h5 class="mb-2 mb-md-0">Drop a pin for your business location</h5>
                          </div>
                          <div class="col-auto"></div>
                        </div>
                      </div>

                      <div class="col-lg-12 mb-3">
                        <div id="map" style="height:320px;"></div>
                      </div>

                        <div id="Branches" class="col-lg-12 no-gutters">

                            <?php if(!empty($branches)){ foreach($branches as $key => $branch){ ?>

                                <div class='col-12 remove<?php echo $branch->id?>'>
                                    <div class="row"><h5 class="my-3 px-3 w-100">Drop a pin for your branch location <a href="javascript:;" class="float-right DeleteMainDiv" value="<?php echo $branch->id?>">X</a> </h5>
                                        <div class="col-lg-6">
                                        <div class="form-group"><label for="phone2">Mobile Number</label><input class="form-control" maxlength="15" type="text" name="branch[<?php echo $branch->id?>][number]" value="<?php echo $branch->number?>"></div></div>
                                        <div class="col-lg-6"><div class="form-group"><label for="phone2">Mobile Number (2)</label><input class="form-control" maxlength="15" type="text" name="branch[<?php echo $branch->id?>][number_two] " value="<?php echo $branch->number_two?>"></div></div>
                                    </div>
                                    <input type='hidden' name='branch[<?php echo $branch->id?>][id]' value='<?php echo $branch->id?>'>
                                    <input type='hidden' id='lat<?php echo $branch->id?>' name='branch[<?php echo $branch->id?>][lat]' value='<?php echo $branch->lat?>'>
                                    <input type='hidden' id='lng<?php echo $branch->id?>' name='branch[<?php echo $branch->id?>][lng]' value='<?php echo $branch->lng?>'>
                                    <input type='hidden' id='street<?php echo $branch->id?>' name='branch[<?php echo $branch->id?>][street]' value='<?php echo $branch->street?>'>
                                    <input type='hidden' id='city<?php echo $branch->id?>' name='branch[<?php echo $branch->id?>][city]' value='<?php echo $branch->city?>'>
                                    <input type='hidden' id='zipcode<?php echo $branch->id?>' name='branch[<?php echo $branch->id?>][zipcode]' value='<?php echo $branch->zipcode?>'>

                                    <div class='Maps' value='<?php echo $branch->id?>' id='map<?php echo $branch->id?>' style='height:320px;'></div>
                                </div>

                            <?php } }?>

                        </div>

                        <?php if($this->uri->segment(3) != 'cfcd208495d565ef66e7dff9f98764da' ){?>

                        <div class="col-12 mt-3 mb-3 d-flex justify-content-end">
                            <a href="javascript:;" class="btn btn-primary" id="Branch">Add Branch Address </a>
                        </div>

                        <?php }?>
                      

                      <div class="col-12   d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit" id="submit">Save </button>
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

    <script src="<?php echo base_url();?>assets/lib/toastr/toastr.min.js"></script>

    <script>

        $(document).ready(function () {
            <?php if(empty($branches)){?>
            var id = 0;
            <?php  }else{?>
            var id = parseInt("<?php echo array_key_first($branches)?>") + 3;
           <?php }

           foreach($branches as $branch){?>

            var mapsid = 'map<?php echo $branch->id?>';
            var mains_id = "<?php echo $branch->id?>";

            initMap2(mapsid,mains_id,"<?php echo $branch->lat?>","<?php echo $branch->lng?>");

            <?php }?>


            $('#Branch').on('click',function () {
                id++;
                var MapData = "<div class='col-12'><div class='row'><h5 class='my-3 px-3 w-100'>Drop a pin for your branch location <a href='javascript:;' class='float-right CloseMainDiv'>X</a> </h5><div class='col-lg-6'>\n" +
                    "                <div class='form-group'><label for='phone2'>Mobile Number</label><input class='form-control' maxlength='15' type='text'  name='branch["+id +"][number]' ></div></div>\n" +
                    "            <div class='col-lg-6'><div class='form-group'><label for='phone2'>Mobile Number (2)</label><input class='form-control' maxlength='15' type='text'  name='branch["+id +"][number_two] ' ></div></div>\n" +
                    "            </div><input type='hidden' name='branch["+id +"][id]'>\n" +
                    "<input type='hidden' id='lat"+id+"' name='branch["+id +"][lat]' value=''><input type='hidden' id='lng"+id+"' name='branch["+id +"][lng]' value=''><input type='hidden' id='street"+id+"' name='branch["+id +"][street]' value=''><input type='hidden' id='city"+id+"' name='branch["+id +"][city]' value=''><input type='hidden' id='zipcode"+id+"' name='branch["+id +"][zipcode]' value=''> <div class='col-md'>" +
                    "</div><div class='Maps' value='"+id+"' id='map"+id+"' style='height:320px;'></div></div>";

                $('#Branches').append(MapData);

                var mapid = 'map'+id;
                var main_id = id;

                initMap2(mapid,main_id,'36.778259','-119.417931');

            })
        });

        $('body').on('click', '.CloseMainDiv', function() {
            $(this).parent().parent().parent().remove();
        });


    </script>


  <script src="<?php echo base_url()?>assets/lib/tinymce/tinymce.min.js"></script>

     <script>

         let marker;
         initMap();
         function initMap() {

        <?php if(empty($ListingDetails)){ ?>
          var myLatlng = {lat: 36.778259, lng: -119.417931 };
             var map = new google.maps.Map(
                 document.getElementById('map'), {zoom: 4, center: myLatlng});

             marker = new google.maps.Marker({
                 map,
                 draggable: true,
                 animation: google.maps.Animation.DROP,
                 position: { lat: 36.778259, lng: -119.417931 },
                 title:"Drag me!",
             });
        <?php }else{ ?>

             var myLatlng = {lat: <?php echo $ListingDetails[0]->lat;?>, lng: <?php echo $ListingDetails[0]->long;?> };
             var map = new google.maps.Map(
                 document.getElementById('map'), {zoom: 4, center: myLatlng});

             marker = new google.maps.Marker({
                 map,
                 draggable: true,
                 animation: google.maps.Animation.DROP,
                 position: { lat: <?php echo $ListingDetails[0]->lat;?>, lng: <?php echo $ListingDetails[0]->long;?> },
                 title:"Drag me!",
             });
        <?php }?>


             google.maps.event.addListener(marker, 'dragend', function(marker){
                 var latLng = marker.latLng;
                 currentLatitude = latLng.lat();
                 currentLongitude = latLng.lng();
                 $("#lat").val(currentLatitude);
                 $("#lng").val(currentLongitude);

                 const geocoder = new google.maps.Geocoder();

                 geocodeLatLng(geocoder);
             });
      }

         $( document ).ready(function() {
          $('#submit').on('click',function(){
            var lat = $('#lat').val();
            var lng = $('#lng').val();
             
            if(lat == ''){
              $('#lat').val('36.778259')
            }

            if(lng == ''){
              $('#lng').val('-119.417931')
            }

          })
      });

         function geocodeLatLng2(geocoder,main_id) {

             var lat = $('#lat'+main_id).val();
             var lng = $('#lng'+main_id).val();

             const latlng2 = {
                 lat: parseFloat(lat),
                 lng: parseFloat(lng),
             };
             geocoder.geocode(
                 {
                     location: latlng2,
                 },
                 (results, status) => {
                     if (status === "OK") {
                         if (results[0]) {

                             var address = results[0].formatted_address;
                             var res = address.split(",");

                                 $('#street'+main_id).val(res[0]);
                                 $('#city'+main_id).val(res[res.length - 3]);
                                 $('#zipcode'+main_id).val(res[res.length - 2]);

                         } else {
                           //  window.alert("No results found");
                         }
                     } else {
                       //  window.alert("Geocoder failed due to: " + status);
                     }
                 }
             );
         }

         function geocodeLatLng(geocoder) {

             var lat = $('#lat').val();
             var lng = $('#lng').val();

             const latlng = {
                 lat: parseFloat(lat),
                 lng: parseFloat(lng),
             };
             geocoder.geocode(
                 {
                     location: latlng,
                 },
                 (results, status) => {
                     if (status === "OK") {
                         if (results[0]) {



                             var address = results[0].formatted_address;
                             var res = address.split(",");



                             $('#street').val(res[0]);
                             $('#city').val(res[res.length - 3]);
                             $('#state').val(results[0].address_components[4].long_name);
                             $('#zipcode').val(res[res.length - 2]);

                         } else {

                         }
                     } else {

                     }
                 }
             );
         }


         /*function initMap2(vape,main_id,lat,lng) {

             let map2;

             var myLatlng = {lat: parseFloat(lat), lng: parseFloat(lng) };

              map2  = new google.maps.Map(document.getElementById(vape), {zoom: 4, center: myLatlng});

             marker = new google.maps.Marker({
                 map2,
                 draggable: true,
                 animation: google.maps.Animation.DROP,
                 position: { lat: myLatlng.lat, lng: myLatlng.lng },
             });

             google.maps.event.addListener(marker, 'dragend', function(marker){
                 var latLng = marker.latLng;
                 currentLatitudes = latLng.lat();
                 currentLongitudes = latLng.lng();
                 $("#lat"+main_id).val(currentLatitudes);
                 $("#lng"+main_id).val(currentLongitudes);

                 const geocoder2 = new google.maps.Geocoder();

                 geocodeLatLng2(geocoder2,main_id);
             });

         }*/

         function initMap2(vape,main_id,lat,lng) {

             var myLatlng = {lat: parseFloat(lat), lng: parseFloat(lng) };

             var map  = new google.maps.Map(document.getElementById(vape), {zoom: 4, center: myLatlng});

             marker = new google.maps.Marker({
                 map,
                 draggable: true,
                 animation: google.maps.Animation.DROP,
                 position: { lat: myLatlng.lat, lng: myLatlng.lng },

             });

             marker.setMap(map);

             google.maps.event.addListener(marker, 'dragend', function(marker){
                 var latLng = marker.latLng;
                 currentLatitudes = latLng.lat();
                 currentLongitudes = latLng.lng();
                 $("#lat"+main_id).val(currentLatitudes);
                 $("#lng"+main_id).val(currentLongitudes);

                 const geocoder2 = new google.maps.Geocoder();

                 geocodeLatLng2(geocoder2,main_id);

             });
         }


         /*function initMap2(vape,main_id,lat,lng) {

             var myLatlng = {lat: parseFloat(lat), lng: parseFloat(lng) };

             var map2  = new google.maps.Map(
                 document.getElementById(vape), {zoom: 4, center: myLatlng});

             // Create the initial InfoWindow.
             var infoWindow2 = new google.maps.InfoWindow(
                 {content: lat+','+lng , position: myLatlng});

             infoWindow2.open(map2);

             // Configure the click listener.
             map2.addListener('click', function(mapsMouseEvent) {

                 // Close the current InfoWindow.
                 infoWindow2.close();

                 // Create a new InfoWindow.
                 infoWindow2 = new google.maps.InfoWindow({position: mapsMouseEvent.latLng});

                 $.each(mapsMouseEvent.latLng, function( index, value ) {

                     if(index == 'lat'){
                         $('#lat'+main_id).val(value);
                     }

                     if(index == 'lng'){
                         $('#lng'+main_id).val(value);
                     }
                 });

                 const geocoder2 = new google.maps.Geocoder();

                 geocodeLatLng2(geocoder2,main_id);

                 infoWindow2.setContent(mapsMouseEvent.latLng.toString());
                 infoWindow2.open(map2);
             });
         }*/

         $(document).ready(function(){
             $('.DeleteMainDiv').on('click', function() {
                 var id = $(this).attr('value');
                 var base_url = "<?php echo base_url();?>";
                 $.ajax({url: base_url+"listing/DeleteListingBranch/"+id, success: function(result){
                         $('.remove'+id).remove();
                     }
                 });

             });
         });

    </script>
  </body>
</html>