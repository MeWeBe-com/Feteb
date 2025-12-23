    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo base_url();?>assets/img/illustrations/Biz.ico?nocache">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url();?>assets/img/illustrations/Biz.png?nocache">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url();?>assets/img/illustrations/Biz.png?nocache">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url();?>assets/img/illustrations/Biz.ico?nocache">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">

  <script src="<?php echo base_url();?>assets/js/config.navbar-vertical.js"></script>
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
  <link href="<?php echo base_url();?>assets/lib/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet">

    <?php  if($this->input->cookie('theme_mode') == 1){?>
      <link async href="<?php echo base_url();?>assets/css/theme.css" id="Theme" rel="stylesheet">
    <?php }elseif($this->input->cookie('theme_mode') == 2){ ?>
     <link async href="<?php echo base_url();?>assets/css/theme-dark.css" id="Theme" rel="stylesheet">
    <?php }else{ ?>
     <link async href="<?php echo base_url();?>assets/css/theme-dark.css" id="Theme" rel="stylesheet">
    <?php } ?>

    <link href="<?php echo base_url();?>assets/css/custom.css?<?php echo strtotime("now");?>" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/lib/toastr/toastr.min.css" rel="stylesheet">
    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <meta name="google-signin-client_id" content="352926445415-2pqh9h3s8fs4lvofdhsv0bibpo1vcvh4.apps.googleusercontent.com">
    <meta name="google-site-verification" content="yFtnhva1BdsCIYZfrADBXWdXPHpBbiV1RGxd3hvN9VM" />

<!--    <script type='text/javascript'>-->
<!--        window.smartlook||(function(d) {-->
<!--            var o=smartlook=function(){ o.api.push(arguments)},h=d.getElementsByTagName('head')[0];-->
<!--            var c=d.createElement('script');o.api=new Array();c.async=true;c.type='text/javascript';-->
<!--            c.charset='utf-8';c.src='https://rec.smartlook.com/recorder.js';h.appendChild(c);-->
<!--        })(document);-->
<!--        smartlook('init', '9e8c22ede52b579e87f563d2fb5b9320fceb12fe');-->
<!--    </script>-->

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZXSK9YJBMS"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-ZXSK9YJBMS');
    </script>


<script>
    
    function onSignIn(googleUser) {
      var profile = googleUser.getBasicProfile();
    /*  console.log('ID: ' + profile.getId()); // Do not send to your backend! Use an ID token instead.
      console.log('Name: ' + profile.getName());
      console.log('Image URL: ' + profile.getImageUrl());
      console.log('Email: ' + profile.getEmail()); // This is null if the 'email' scope is not present.
      console.log(profile.getId());
      console.log(profile.getName());
      console.log(profile.getEmail());*/

      $.ajax({url: "/user/CheckUserByEmail/"+profile.getEmail(), success: function(result){

       	if(result == 'Not Exist'){
       		$.ajax({url: "/user/AddUserAndLogin/"+profile.getId()+'/'+profile.getName()+'/'+profile.getEmail(), success: function(result){
       			location.reload();
		      }  
		    });
       	}else{
       		 $.ajax({url: "/user/VerifyWithGoogle/"+profile.getEmail()+'/'+profile.getId(), success: function(result){
       		 	location.reload();
		      }  
		    });
       	}

      }  
    });


}


</script>

