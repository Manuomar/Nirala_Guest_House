	<?php

$page = basename($_SERVER['PHP_SELF']);

?>

	

		<div class="container-fluid px-0">

            <div class="row gx-0">

			<!-- Google tag (gtag.js) -->



                <div class="col-lg-3 d-none d-lg-block" style="background-color:#312614;"><img style="margin-top:25px;" src="img/logo.png" alt="Image"></div>

				

                <div class="col-lg-9">

                    <div class="row gx-0 bg-white d-none d-lg-flex">

                        <div class="col-lg-7 px-5 text-start" style="background-color:#312614;">

                            <div class="h-100 d-inline-flex align-items-center py-2 me-4">

                                <i class="fa fa-envelope me-2" style="color:#ffffff;"></i>

                                <p class="mb-0" style="color:#ffffff;">bookings@niralaguesthouse.com</p>

                            </div>

                            <div class="h-100 d-inline-flex align-items-center py-2">

                                <i class="fa fa-phone-alt me-2" style="color:#ffffff;"></i>

                                <p class="mb-0" style="color:#ffffff;">+91 979 546 0060</p>

                            </div>

                        </div>

                        <div class="col-lg-5 px-5 text-end" style="background-color:#312614;">

                            <div class="d-inline-flex align-items-center py-2">

                                <a class="me-3" href="https://www.facebook.com/share/1Hs4HviGPb/" target="_blank"><i class="fab fa-facebook" style="color:#CB9E41;"></i></a>

                                <a class="me-3" href="https://www.instagram.com/nirala_guest_house?igsh=aXdqbmFmMWUzb3Vj" target="_blank"><i class="fab fa-instagram" style="color:#CB9E41;"></i></a>

                                <!-- <a class="me-3" href="https://in.pinterest.com/ngh2203/" target="_blank"><i class="fab fa-pinterest" style="color:#CB9E41;"></i></a> -->

								<a class="me-3" href="https://www.youtube.com/@nirala_guest_house" target="_blank"><i class="fab fa-youtube" style="color:#CB9E41;"></i></a>

                            </div>

                        </div>

                    </div>

					

					<nav class="navbar navbar-expand-lg navbar-dark p-3 p-lg-0" style="background-color:#312614;" align="centre">

                        <a href="index.php" class="navbar-brand d-block d-lg-none">

                            <img align="middle"  src="img/logo.png" alt="Image">

                        </a>

                        <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">

                            <span class="navbar-toggler-icon"></span>

                        </button>

                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse" style="background-color:#312614;">

                            <div class="navbar-nav mr-auto py-0">

                                <a href="index.php" class="nav-item nav-link <?php print $page=="index.php" ? 'active' : ''; ?>">Home</a>

                               

								<a href="about.php" class="nav-item nav-link <?php print $page=="about.php" ? 'active' : ''; ?>">About Us</a>

								<a href="amenities.php" class="nav-item nav-link <?php print $page=="amenities.php" ? 'active' : ''; ?>">Features & Amenities</a>

                              	<a href="#" class="nav-item nav-link <?php print $page=="packages.php" ? 'active' : ''; ?>">Packages</a>

                              	<a href="gallery.php" class="nav-item nav-link <?php print $page=="gallery.php" ? 'active' : ''; ?>">Gallery</a>

								<a href="videogallery.php" class="nav-item nav-link <?php print $page=="videogallery.php" ? 'active' : ''; ?>">Video Gallery</a>

                             <a href="contact.php" class="nav-item nav-link <?php print $page=="contact.php" ? 'active' : ''; ?>">Contact Us</a>

                            </div>

                            <a href="book.php" class="btn rounded-0 py-3 px-md-4 d-none d-lg-block"  style="background-color:#BE9038; color:#FFFFFF; font-size:12px">Book Now<i class="fa fa-arrow-right ms-3"></i></a>

                        </div>

                    </nav>

                   

                </div>

            </div>

        </div>