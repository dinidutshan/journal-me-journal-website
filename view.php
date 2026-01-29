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
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $sql = "SELECT * FROM journals where id = '{$id}'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $uid = $row['uid'];
                    $title = $row['title'];
                    $description = $row['description'];
                    $dates = $row['date'];
                    $img = $row['img'];
                    if($img == "NoAttachment.png"){
                        $img = "assets/img/services-1.jpg";
                    }
                    else{
                        $img = "images/{$img}";
                    }
                    $uid = $row['uid'];
                    $sqln = "SELECT * FROM users where email = '{$uid}'";
                    $resultn = $conn->query($sqln);
                    if ($resultn->num_rows > 0){
                        while($rown = $resultn->fetch_assoc()){
                            $names = $rown['name'];
                        }
                    }
                }
            }
            else{
                echo "<script>window.history.back()</script>";
            }
        }
        else{
            echo "<script>window.history.back()</script>";
        }
    ?>
    <section>
        <div class="card mt-4 ml-3 mr-3">
            <div class="card-body">
                <h5 class="card-title"><?php echo $title;?></h5>
                <p class="card-text" style = "text-align:justify;"><?php echo $description;?></p>
                <p class="card-text fs-6" style = "text-align:right;"><small class="text-muted"><?php echo "<a href = 'user?userid={$uid}'>@" . $names . "</a> | " .$dates;?></small></p>
            </div>
            <center>
                <div class="card-body">
                    <img class="card-img-top" style = "width:50%;" src= <?php echo $img;?>  alt=<?php echo $title;?> title = <?php echo $title;?>>
                </div>
            </center>
        </div>
    </section>
</body>

</html>