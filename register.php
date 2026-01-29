<?php
session_start();
if(isset($_SESSION['user'])){
	echo "<script>window.history.back()</script>";
}
?>
<!doctype html>
<html lang="en">

<head>
	<title>Register - JournalMe</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

	<link href="assets/img/favicon.jpg" rel="icon">
  	<link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

	<link rel="stylesheet" href="assets/css/styles.css">
	<link rel="stylesheet" href="assets/css/style.css">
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
									<h3 class="mb-4">Sign Up</h3>
								</div>
							</div>
							<form action="processing" method = "post" class="signin-form">
								<div class="form-group mb-3">
									<label class="label" for="name">Name</label>
									<input type="text" class="form-control" name = "name" placeholder="Name" required>
								</div>
								<div class="form-group mb-3">
									<label class="label" for="email">email</label>
									<input type="email" class="form-control" name = "email" placeholder="Email Address" required>
								</div>
								<div class="form-group mb-3">
									<label class="label" for="password">Password</label>
									<input type="password" class="form-control" name = "pwd" placeholder="Password" required>
								</div>
								<div class="form-group mb-3">
									<label class="label" for="password">Re-Enter Password</label>
									<input type="password" class="form-control" name = "rpwd" placeholder="Password" required>
								</div>
								<div class="form-group">
									<button name = "signup" type="submit" class="form-control btn rounded submit px-3"
										style="background-color: #5faee3; color:#fff;">Sign
										Up</button>
								</div>
								<div class="form-group d-md-flex">
									<div class="w-50 text-left">

									</div>
								</div>
							</form>
							<p class="text-center">Already Registerd? <a data-toggle="tab" href="login">Sign in</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
		if(isset($_SESSION['alreadyuser'])){
			echo "<script>
				swal({
				title: 'Already have this email',
					text: 'Please Check Your Email. This email Already registerd',
					icon: 'error',
				});
			</script>";
			session_destroy();
		}

		if(isset($_SESSION['pwddsntmtch'])){
			echo "<script>
				swal({
				title: 'Pasword does not Match',
					text: 'Pasword does not Match.Please type matching password',
					icon: 'error',
				});
			</script>";
			session_destroy();
		}

	?>

	<script src="js/jquery.min.js"></script>
	<script src="js/popper.js"></script>
	<script src="js/bootstrap.min.js"></script>
</body>

</html>