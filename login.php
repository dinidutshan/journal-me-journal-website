<?php
session_start();
if(isset($_SESSION['user'])){
	echo "<script>window.history.back()</script>";
}
?>
<!doctype html>
<html lang="en">

<head>
	<title>Login - JournalMe</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link href="assets/img/favicon.jpg" rel="icon">
  	<link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

	<link rel="stylesheet" href="assets/css/styles.css">
	<link rel="stylesheet" href="assets/css/style.css">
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
	<style>
		.img {
			background-image: url("assets/img/bg-1.jpg");
		}
	</style>

</head>

<body style="background-color: #5faee3;">
<script src="sweetalert.min.js"></script>
	<section>
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 col-lg-10">
					<div class="wrap d-md-flex">
						<div class="img">
						</div>
						<div class="login-wrap p-4 p-md-5">
							<div class="d-flex">
								<div class="w-100">
									<h3 class="mb-4">Sign In</h3>
								</div>
							</div>
							<form action="processing" method = "post" class="signin-form">
								<div class="form-group mb-3">
									<label class="label" for="name">email</label>
									<input type="text" name = "email" class="form-control" placeholder="Username" required>
								</div>
								<div class="form-group mb-3">
									<label class="label" for="password">Password</label>
									<input type="password" name = "pwd" class="form-control" placeholder="Password" required>
								</div>
								<div class="form-group">
									<button name = "login" type="submit" class="form-control btn rounded submit px-3"
										style="background-color: #5faee3; color:#fff;">Sign
										In</button>
								</div>
								<div class="form-group d-md-flex">
									<div class="w-50 text-left">

									</div>
									<div class="w-50 text-md-right">
										<a href="#">Forgot Password</a>
									</div>
								</div>
							</form>
							<p class="text-center">Not a member? <a data-toggle="tab" href="register">Sign Up</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
		if(isset($_SESSION['wrongpwd'])){
			echo "<script>
				swal({
				title: 'Please Check your Password',
					text: 'Please Check Your Password.',
					icon: 'error',
				});
			</script>";
			session_destroy();
		}

		if(isset($_SESSION['wrongemail'])){
			echo "<script>
				swal({
				title: 'Please check your Email',
					text: 'Please check your Email Address',
					icon: 'error',
				});
			</script>";
			session_destroy();
		}

	?>
	<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="assets/vendor/aos/aos.js"></script>
	<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
	<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
	<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
	<script src="assets/vendor/php-email-form/validate.js"></script>
	<script src="js/jquery.min.js"></script>
	<script src="js/popper.js"></script>
	<script src="js/bootstrap.min.js"></script>

</body>

</html>