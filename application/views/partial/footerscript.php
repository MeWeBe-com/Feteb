    <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/popper.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/@fortawesome/all.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/stickyfilljs/stickyfill.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/sticky-kit/sticky-kit.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/is_js/is.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/lodash/lodash.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/perfect-scrollbar/perfect-scrollbar.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:100,200,300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <script src="<?php echo base_url();?>assets/lib/echarts/echarts.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-core/5.6.15/browser-polyfill.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/progressbar.js/progressbar.min.js"></script>

    <script src="<?php echo base_url();?>assets/lib/@fortawesome/all.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/select2/select2.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/flatpickr/flatpickr.min.js"></script>
    <script src="<?php echo base_url();?>assets/lib/dropzone/dropzone.min.js"></script>

    <script src="<?php echo base_url();?>assets/js/theme.min.js"></script>
    <script  type="text/javascript" src="https://maps.googleapis.com/maps/api/js?libraries=geometry,places&region=us&language=en&unit=mi&key=AIzaSyBtGPJeKV8bZQuM73Yr97Q_FNKBqEnkDJ4&callback=initMap"></script>
    <script src="<?php echo base_url();?>assets/lib/toastr/toastr.min.js"></script>
    <script>

        <?php if(empty($this->session->userdata('lat'))){?>

        /*init();
        function init() {

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var pos = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };

                    var lat  = (pos.lat);
                    var long = (pos.lng);

                    $.ajax({url: "<?php echo base_url();?>listing/AddLocation?lat="+lat+"&long="+long, success: function(result){

                        }
                    });

                });
            }
        }*/

        <?php }?>

        $(document).ready(function(){
            $('#mode').on('click',function(){
                $('.loaderOverlay').show();
                setTimeout(function() {
                    $('.loaderOverlay').hide();
                }, 5000);

            if($(this).prop("checked") == true){
                var file = "<?php echo base_url();?>assets/css/theme-dark.css";
                $('#Theme').attr('href',file);
                  $.ajax({url: "<?php echo base_url();?>user/ThemeModeDark/2", success: function(result){
                    }
                  });
            }

            else if($(this).prop("checked") == false){
                var file = "<?php echo base_url();?>assets/css/theme.css";
                $('#Theme').attr('href',file);
                $.ajax({url: "<?php echo base_url();?>user/ThemeModeLight/1", success: function(result){
                } 
                });
            }
            });

            $('#LightMode').on('click',function(){
                    $('#mode').removeAttr('checked');
                var file = "<?php echo base_url();?>assets/css/theme.css";
                $('#Theme').attr('href',file);
                $.ajax({url: "<?php echo base_url();?>user/ThemeModeLight/1", success: function(result){
                    }
                });
            });

            $('#darkMode').on('click',function(){
                $('#mode').attr('checked','checked');
                    var file = "<?php echo base_url();?>assets/css/theme-dark.css";
                    $('#Theme').attr('href',file);
                    $.ajax({url: "<?php echo base_url();?>user/ThemeModeDark/2", success: function(result){
                        }
                    });
            });
        });


    function initialize() {
        var options = {
            types: ['(cities)'],
            componentRestrictions: {country: "us"}
        };

          var input = document.getElementById('searchTextField');
          var autocomplete = new google.maps.places.Autocomplete(input,options);
            google.maps.event.addListener(autocomplete, 'place_changed', function () {
                var place = autocomplete.getPlace();
                document.getElementById('city2').value = place.name;
                document.getElementById('cityLat').value = place.geometry.location.lat();
                document.getElementById('cityLng').value = place.geometry.location.lng();
            });
    }
        google.maps.event.addDomListener(window, 'load', initialize);

    function getLocation(){
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var pos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                var lat  = $('#cityLat').val(pos.lat) ;
                var long = $('#cityLng').val(pos.lng) ;
                const geocoder = new google.maps.Geocoder();
                geocodeLatLng(geocoder);
            });
        }else{
            alert('User denied location Prompt');
        }
    }

        function geocodeLatLng(geocoder) {

            var lat = $('#cityLat').val();
            var lng = $('#cityLng').val();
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
                            console.log(results[0].formatted_address);
                            $('#searchTextField').val(res[res.length - 4]);
                        } else {
                            //  window.alert("No results found");
                        }
                    } else {
                        //  window.alert("Geocoder failed due to: " + status);
                    }
                }
            );
        }

        var $form = $('#MilesFilter');

        $('#Zippy').on('blur',function(){
            event.preventDefault();
            var code = $('#Zippy').val();
            //var country_code = $('#country').val();

            $.ajax({url: "https://maps.googleapis.com/maps/api/geocode/json?&address="+code+',US&key=AIzaSyBtGPJeKV8bZQuM73Yr97Q_FNKBqEnkDJ4', success: function(result){
                    if(result.status != 'ZERO_RESULTS')
                    {
                        $('#search_lat').val(result['results'][0].geometry.location.lat);
                        $('#search_long').val(result['results'][0].geometry.location.lng);
                        $form.submit();
                    }else{
                        alert('Something wrong with postal code. Please check')
                    }
                }
            });

        });

        // Prevents menu from closing when clicked inside
        document.getElementById("login_modal").addEventListener('click', function (event) {
            event.stopPropagation();
        });

        
        //    $(document).ready(function() {
        //        $(function () {
        //            toastr.options = {
        //                "debug": false,
        //                "newestOnTop": false,
        //                "positionClass": "toast-top-right",
        //                "closeButton": true,
        //                "toastClass": "animated  fadeInDown",
        //            };
        //            toastr.success('Please Verify your account.<br /><br /><a href="" class="btn-sm btn-primary">Send Verification Email</a>');
        //        });
        //    });

        


</script>


