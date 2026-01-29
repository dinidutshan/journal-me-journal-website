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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">

</head>

<body>
<script src="sweetalert.min.js"></script>
    <?php
      include("header.php");
    ?>
    <section>
      <div class="container mt-5">

        <div class="section-header">
          <h2>Add New Journal</h2>
        </div>
        <form action = "processing" method = "post" enctype="multipart/form-data">
            <div class="form-group">
              <label for="exampleInputEmail1">Title</label>
              <input type="text" name = 'title' class="form-control" id="exampleInputEmail1" placeholder="Enter Title Here">
              </div>
              <br>
            <div class="form-group">
              <label for="exampleFormControlTextarea1">Description</label>
              <textarea name = 'description' class="form-control" id="exampleFormControlTextarea1" rows="5" placeholder="Enter Description Here"></textarea>
            </div>
            <br>
            <div class="input-group form-group">
              <div class="input-group-prepend">
                <span class="input-group-text" id="inputGroupFileAddon01">Upload</span>
              </div>
              <div class="custom-file">
                <input type="file" accept = ".jpg,.png,.svg,.jpeg,.webp" name = "img" class="custom-file-input" id="inputGroupFile01"
                  aria-describedby="inputGroupFileAddon01">
                <label class="custom-file-label" for="inputGroupFile01">Upload Image (if have)</label>
              </div>
          </div>
            <BR></BR>
            <button type="submit" name = "add_journal" class="btn btn-primary" style = 'background:#3769DA;'>Submit Journal</button>
          </form>
      </div>
    </section><!-- End About Section -->
    <?php
		if(isset($_SESSION['sussessUpload'])){
			echo "<script>
				swal({
				title: 'Success',
					text: 'Successfully upload the Journal.',
					icon: 'success',
				});
			</script>";
      unset($_SESSION['sussessUpload']);
		}
	?>
</body>

</html>