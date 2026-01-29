<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>JournalMe</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.jpg" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Variables CSS Files. Uncomment your preferred color scheme -->
  <link href="assets/css/variables.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

</head>

<body>

  <?php include("header.php");
  
    $sqlj = "SELECT * FROM journals ORDER BY id DESC LIMIT 9";
    $resultj = $conn->query($sqlj);
    if($resultj->num_rows > 0){
      $journals = "";
      while($rowj = $resultj->fetch_assoc()){
        $idj = $rowj['id'];
        $title = $rowj['title'];
        $uid = $rowj['uid'];
        $img = $rowj['img'];
        if($img == "NoAttachment.png"){
          $img = "assets/img/services-1.jpg";
        }
        else{
          $img = "images/{$img}";
        }
        $description = $rowj['description'];
        if(strlen($description) > 150){
          $descriptions = "";
          for($x = 0; $x < 150; $x++){
            $descriptions .= $description[$x];
          }
          $description = $descriptions . ' .....';
        }
        $sqln = "SELECT * FROM users where email = '{$uid}'";
        $resultn = $conn->query($sqln);
        if ($resultn->num_rows > 0){
          while($rown = $resultn->fetch_assoc()){
            $names = $rown['name'];
          }
        }
        $journals .= "

        <div class=\"col-xl-4 col-md-6\" data-aos=\"zoom-in\" data-aos-delay=\"200\" style = 'margin-bottom:10%;'>
            <div class=\"service-item\">
            <!--<div class=\"img\">
                <img src=\"{$img}\" class=\"img-fluid\" alt=\"\">
              </div>-->
              <div class=\"details position-relative\">
                <div class=\"icon\">
                  <i class=\"bi bi-book\"></i>
                </div>
                <a href=\"view?id={$idj}\" class=\"stretched-link\">
                  <h3>{$title}</h3>
                </a>
                <p style = \"text-align:justify;\">{$description}
                </p>
                <br>
                <p class=\"card-text\" style = \"text-align:left;\"><small class=\"text-muted fs-7\"><a href = \"user?userid=$uid>\">@{$names}</a></small></p>
              </div>
            </div>
          </div>
        ";
      }
    }

  ?>
  

  <section id="hero-fullscreen" class="hero-fullscreen d-flex align-items-center">
    <div class="container d-flex flex-column align-items-center position-relative" data-aos="zoom-out">
      <h2>Welcome to <span style = 'color:#3769DA;'>Journal Me</span></h2>
      <p>
        Step into a world of boundless creativity and knowledge at JournalMe.
      </p>
      <div class="d-flex">
        <a href="https://youtu.be/_Mw3dtsMmpY"
          class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch
            Video</span></a>
      </div>
    </div>
  </section>

  <main id="main">


    <!-- ======= About Section ======= -->
    <section id="about" class="about">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>About Us</h2>
          <p>
            At JournalMe, we are more than just a digital platform; we're your passport to a captivating journey
            through the realms of self-expression, discovery, and connection. Our story began with a simple yet profound
            belief: that everyone has a unique narrative waiting to be penned, and our mission is to provide the perfect
            stage for your personal and professional stories to shine.
            <br><br>
            Our digital sanctuary is where imagination takes flight, where pen meets pixel, and where the ink flows
            freely in the virtual world. We are the curators of your chronicles, the scribes of your sagas, and the
            architects of a diverse and vibrant community where voices from all corners of the world converge.
          </p>
        </div>



      </div>
    </section><!-- End About Section -->

    <!-- ======= Journal Section ======= -->
    <section id="journal" class="services">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>Latest Journals</h2>
        </div>
        <br><br><br><br><br>
        <div class="row gy-5">

          <?php
            echo $journals;
          ?>
          <!-- End Journal Item -->

        </div>

      </div>
    </section><!-- End Journal Section -->



    <!-- ======= Services Section ======= -->
    <section id="services" class="services">
      <div class="container" data-aos="fade-up">

        <div class="section-header">
          <h2>Our Services</h2>
        </div>

        <div class="row gy-5">

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-1.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-activity"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Personal Journaling</h3>
                </a>
                <p>Create and maintain a private digital journal to record your thoughts, experiences, and reflections.
                </p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-2.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-broadcast"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Writing Prompts</h3>
                </a>
                <p>Access a wide range of writing prompts and exercises to stimulate creativity and overcome writer's
                  block.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-3.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-easel"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Collaborative Writingt</h3>
                </a>
                <p>Collaborate with other users on co-authored stories, projects, or creative works.</p>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="500">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-4.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-bounding-box-circles"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Community Engagement</h3>
                </a>
                <p>Participate in discussions, forums, and feedback exchanges with fellow writers to improve your skills
                  and build connections.</p>
                <a href="#" class="stretched-link"></a>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-5.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-calendar4-week"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Customizable Journals</h3>
                </a>
                <p>Personalize your journal with various themes, fonts, and formatting options to reflect your unique
                  style.</p>
                <a href="#" class="stretched-link"></a>
              </div>
            </div>
          </div><!-- End Service Item -->

          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="700">
            <div class="service-item">
              <div class="img">
                <img src="assets/img/services-6.jpg" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-chat-square-text"></i>
                </div>
                <a href="#" class="stretched-link">
                  <h3>Publishing Platformo</h3>
                </a>
                <p>Share your work with a wider audience by publishing articles, stories, or essays on the platform for
                  feedback and exposure.




                </p>
                <a href="#" class="stretched-link"></a>
              </div>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>
    </section><!-- End Services Section -->


    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

        <div class="section-header">
          <h2>Contact Us</h2>
        </div>

      </div>

      <div class="container">

        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-4">

            <div class="info">
              <h3>Get in touch</h3>

              <div class="info-item d-flex">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h4>Location:</h4>
                  <p><a
                      href="https://www.google.com/maps?ll=7.398813,80.196188&z=10&t=m&hl=en-US&gl=US&mapclient=embed&cid=16475659965490949329"
                      target="_blank">Thisula
                      Development, Negambo Road, Narammala, Sri Lanka</a></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h4>Email:</h4>
                  <p><a href="mailto:info@journalme.com">info@journalme.com</a></p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex">
                <i class="bi bi-phone flex-shrink-0"></i>
                <div>
                  <h4>Call:</h4>
                  <p><a href="tel:+94705020078">+9470 502 0078</a></p>
                  <p><a href="tel:+94705040775">+9470 504 0775</a></p>
                </div>
              </div><!-- End Info Item -->

              <div class="map">
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d506444.59730931534!2d80.196188!3d7.3988130000000005!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3230a8da177af%3A0xe4a54d7263366cd1!2sThisula%20Development!5e0!3m2!1sen!2sus!4v1697136809816!5m2!1sen!2sus" style="border:0;margin-bottom:-65px;" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            </div>

          </div>

          <div class="col-lg-8">
            <form action="processing" method="post">
              <div class="row">
                <div class="col-md-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                </div>
                <div class="col-md-6 form-group mt-3 mt-md-0">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                </div>
              </div>
              <div class="form-group mt-3">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
              </div>
              <div class="form-group mt-3">
                <textarea class="form-control" name="message" rows = "10" placeholder="Message" required></textarea>
              </div>
              <div class="text-center">
                <button name = "snd_msg" class = "btn btn-primary" type="submit">Send Message</button>
              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    <div class="footer-content">
      <div class="container">
        <div class="row">

          <div class="col-lg-3 col-md-6">
            <div class="footer-info">
              <h3>HeroBiz</h3>
              <p>
                A108 Adam Street <br>
                NY 535022, USA<br><br>
                <strong>Phone:</strong> +1 5589 55488 55<br>
                <strong>Email:</strong> info@example.com<br>
              </p>
            </div>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Home</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">About us</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Services</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-links">
            <h4>Our Services</h4>
            <ul>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Web Design</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Web Development</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Product Management</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Marketing</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Graphic Design</a></li>
            </ul>
          </div>


        </div>
      </div>
    </div>

    <div class="footer-legal text-center">
      <div
        class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

        <div class="d-flex flex-column align-items-center align-items-lg-start">
          <div class="copyright">
            &copy; Copyright <strong><span>JournalMe</span></strong>. All Rights Reserved
          </div>
        </div>

        <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
          <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="google-plus"><i class="bi bi-skype"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>

      </div>
    </div>

  </footer><!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>


  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>


</body>

</html>