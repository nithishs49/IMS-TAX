<!doctype html>
<html class="no-js" lang="zxx">
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Professional Tax Consultant in Chennai | IMS TAX</title>
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
			<?php include "links.php"; ?>
			<script src='https://www.google.com/recaptcha/api.js' async defer></script>

</head>
<body>
	
	
	<div class="fakeloader"></div>

	<!-- Main wrapper -->
	<div class="wrapper" id="wrapper">
		
		<?php include "header.php"; ?>

		<!-- Breadcrumb Area -->
		<div id="cr-breadcrumb-area" class="cr-breadcrumb-area section-padding--md">
			<div class="container">
				<div class="row">
					<div class="col-xl-5 col-lg-6 col-md-8">
						<div class="cr-breadcrumb">
							<ul class="cr-breadcrumb__pagination">
								<li><a href="index.php">Home</a></li>
								<li>Contact</li>
							</ul>
							<h1>Contact Us</h1>
							<p style="text-align:justify">If you have any questions or need assistance with tax-related matters, please don't hesitate to reach out to us. Our dedicated team is here to help you.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--// Breadcrumb Area -->

		<?php include "offcanvas.php"; ?>

		<!-- Page Conent -->
		<main class="page-content">

			<!-- Pg Contact -->
			<div class="pg-contact bg--white">

				<!-- Contact Form -->
				<div class="pg-contact-form-area bg--white section-padding--xlg">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="pg-appintment">
									<div class="pg-appintment__title">
										<h2>SEND A MESSAGE</h2>
									</div>
									<div class="pg-appintment__box">
										<form id="contact-form" action="mail.php" method="POST">
											<div class="row">
												<div class="col-lg-6 col-md-6">
													<div class="single-input">
														<input type="text" name="name" id="name" placeholder="Name">
													</div>
												</div>
												<div class="col-lg-6 col-md-6">
													<div class="single-input">
														<input type="email" name="email" id="email" placeholder="Email">
													</div>
												</div>
												<div class="col-lg-6 col-md-6">
													<div class="single-input">
														<input type="text" name="subject" id="subject"  placeholder="Subject">
													</div>
												</div>
												<div class="col-lg-6 col-md-6">
													<div class="single-input">
														<input type="text" name="phone" id="phone"  placeholder="Phone">
													</div>
												</div>
												<div class="col-lg-12">
													<div class="single-input">
														<textarea name="message" cols="30" rows="5" placeholder="Message"></textarea>
													</div>
												</div>

												<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mt-5">
								<div class="g-recaptcha" data-sitekey="6LeFCq4nAAAAAGUdLfZtTOBHCH9GfRBE9_eYWn3u"></div>
								</div>	
												<div class="col-lg-12">
													<div class="single-input button text-left">
														<button type="submit" class="cr-btn"><span>Submit</span></button>
													</div>
												</div>
											</div>
										</form>
										<p class="form-message"></p>
									</div>
								</div>
							</div>
							<div class="col-lg-5 d-none d-lg-block">
								<div class="pg-contact-img ml-xl-5 ml-0">
									<img src="assets/images/others/contact-image.webp" alt="contact image">
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--// Contact Form -->
				<center><h3>OUR LOCATIONS<h3></center>
				<div class="container-fluid">
				<iframe class="iframe-map" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d3887.1189338961094!2d80.22095867484599!3d13.028097413637534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s57%2F74%2C%20Salavaiyalar%20Colony%202nd%20Street%2C%20Saidapet%20Chennai%2015!5e0!3m2!1sen!2sin!4v1694506466564!5m2!1sen!2sin" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
			



				<!-- <div class="pg-contact__content">
									<h1>say hello to us</h1>
									<p>perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem </p>
									<div class="pg-contact__blocks">
										<div class="single-block address">
											<h6>address</h6>
											<p>57/74, Salavaiyalar Colony 2nd Street, Saidapet Chennai 15</p>
										</div>
										<div class="single-block phone">
											<h6>Phone</h6>
											<p><a href="callto://+919159211555"></a>call:9159211555</p>
											<p><a href="callto://+919884582043"></a>call:9884582043</p>
										
										</div>
										<div class="single-block web">
											<h6>Web</h6>
											<p><a href="mailto://info@taxco.in">info@taxco.in</a></p>
											<p><a href="#">www@taxco.com</a></p>
										</div>
									</div>
								
								</div> -->
			<!--// Pg Contact -->


			<?php include "cta.php"; ?>
			
		</main><!-- //Page Conent -->

		<?php include "footer.php"; ?>

	</div><!-- //Main wrapper -->

	<!-- Back To Top Start -->
    <button id="backBTn" class="backbtn"><i class="fa fa-angle-up"></i></button>
    <!-- //Back To Top end -->


	<!-- JS
    ============================================ -->
	
	<!-- Google Map -->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCxvP66_Xk1ts77oL2Z7EpDxhDD_jMg-D0"></script>
	<script>
        // When the window has finished loading create our google map below
        google.maps.event.addDomListener(window, 'load', init);
    
        function init() {
            // Basic options for a simple Google Map
            // For more options see: https://developers.google.com/maps/documentation/javascript/reference#MapOptions
            var mapOptions = {
                // How zoomed in you want the map to start at (always required)
                zoom: 12,

                scrollwheel: false,

                // The latitude and longitude to center the map (always required)
                center: new google.maps.LatLng(40.740610, -73.935242), // New York

                // How you would like to style the map. 
                // This is where you would paste any style found on

                styles:[
				    {
				        "featureType": "water",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#e9e9e9"
				            },
				            {
				                "lightness": 17
				            }
				        ]
				    },
				    {
				        "featureType": "landscape",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#f5f5f5"
				            },
				            {
				                "lightness": 20
				            }
				        ]
				    },
				    {
				        "featureType": "road.highway",
				        "elementType": "geometry.fill",
				        "stylers": [
				            {
				                "color": "#ffffff"
				            },
				            {
				                "lightness": 17
				            }
				        ]
				    },
				    {
				        "featureType": "road.highway",
				        "elementType": "geometry.stroke",
				        "stylers": [
				            {
				                "color": "#ffffff"
				            },
				            {
				                "lightness": 29
				            },
				            {
				                "weight": 0.2
				            }
				        ]
				    },
				    {
				        "featureType": "road.arterial",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#ffffff"
				            },
				            {
				                "lightness": 18
				            }
				        ]
				    },
				    {
				        "featureType": "road.local",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#ffffff"
				            },
				            {
				                "lightness": 16
				            }
				        ]
				    },
				    {
				        "featureType": "poi",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#f5f5f5"
				            },
				            {
				                "lightness": 21
				            }
				        ]
				    },
				    {
				        "featureType": "poi.park",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#dedede"
				            },
				            {
				                "lightness": 21
				            }
				        ]
				    },
				    {
				        "elementType": "labels.text.stroke",
				        "stylers": [
				            {
				                "visibility": "on"
				            },
				            {
				                "color": "#ffffff"
				            },
				            {
				                "lightness": 16
				            }
				        ]
				    },
				    {
				        "elementType": "labels.text.fill",
				        "stylers": [
				            {
				                "saturation": 36
				            },
				            {
				                "color": "#333333"
				            },
				            {
				                "lightness": 40
				            }
				        ]
				    },
				    {
				        "elementType": "labels.icon",
				        "stylers": [
				            {
				                "visibility": "off"
				            }
				        ]
				    },
				    {
				        "featureType": "transit",
				        "elementType": "geometry",
				        "stylers": [
				            {
				                "color": "#f2f2f2"
				            },
				            {
				                "lightness": 19
				            }
				        ]
				    },
				    {
				        "featureType": "administrative",
				        "elementType": "geometry.fill",
				        "stylers": [
				            {
				                "color": "#fefefe"
				            },
				            {
				                "lightness": 20
				            }
				        ]
				    },
				    {
				        "featureType": "administrative",
				        "elementType": "geometry.stroke",
				        "stylers": [
				            {
				                "color": "#fefefe"
				            },
				            {
				                "lightness": 17
				            },
				            {
				                "weight": 1.2
				            }
				        ]
				    }
				]
            };

            // Get the HTML DOM element that will contain your map 
            // We are using a div with id="map" seen below in the <body>
            var mapElement = document.getElementById('google-map');

            // Create the Google Map using our element and options defined above
            var map = new google.maps.Map(mapElement, mapOptions);

            // Let's also add a marker while we're at it
            var marker = new google.maps.Marker({
                position: new google.maps.LatLng(40.740610, -73.805242),
                map: map,
                title:'Korde',
                icon:"assets/images/icons/marker.webp",
                animation:google.maps.Animation.BOUNCE
            });
        }
    </script>

    <?php include "scripts.php"; ?>
</body>
</html>
