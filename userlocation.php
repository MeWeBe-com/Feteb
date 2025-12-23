<!DOCTYPE html>
<html>
  <head>
    <title>Geolocation</title>
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no">
    <meta charset="utf-8">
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


    <?php /*
    

      SELECT `listing_id`, ( 6371 * acos( cos( radians( $lat ) ) * cos( radians( `lat` ) ) * cos( radians( `long` ) - radians( $long ) ) + sin(radians($lat)) * sin(radians(`lat`)) ) ) `distance` FROM `listing` HAVING `distance` < 50 ORDER BY `distance` LIMIT 25


     */?>


    <button onclick="getLocation()">Get Location</button>


    <div id="map"></div>

    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?libraries=geometry,places&region=us&language=en&unit=mi&key=AIzaSyCwKnW3AgK8oabnHVDU9CuNqU1O-AknGS8"></script>

    <script>


    init();

    function init() {
      map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: -34.397, lng: 150.644},
          zoom: 6
        });
        infoWindow = new google.maps.InfoWindow;

        // Try HTML5 geolocation.
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            var pos = {
              lat: position.coords.latitude,
              lng: position.coords.longitude
            };

            var lat1 = (pos.lat);
            var lon1 = (pos.lng);

          }, function() {
            handleLocationError(true, infoWindow, map.getCenter());
          });
        } else {
          // Browser doesn't support Geolocation
          handleLocationError(false, infoWindow, map.getCenter());
        }
    }





    </script>
   
  </body>
</html>