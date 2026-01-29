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
    <?php include("header.php");?>
    <?php
    //echo $_SESSION['user'];
    if(isset($_SESSION['user']) and isset($_GET['userid'])){
        $usr_email = $_SESSION['user'];
        $get_user = $_GET['userid'];
        if($get_user == $usr_email){
            $sqlb = "SELECT * FROM users where email = '{$usr_email}'";
            $resultb = $conn->query($sqlb);
            if ($resultb->num_rows > 0){
              while($rowb = $resultb->fetch_assoc()){
                $statusb = $rowb['status'];
              }
              if($statusb == 1){
                $btn = "<a href = 'add_journal' class='btn btn-primary' style = 'background:#3769DA;'>Add New Journal</a>";
              }
              else{
                $btn = "<a href = '#' class='btn btn-primary' style = 'background:#3769DA;'>Jou need to verify your account to add journals</a>";
              }
            }
            $lgbtn = "<a href = 'processing?logoutid={$usr_email}' class='btn btn-primary' style = 'background:#3769DA;'>Log Out</a>";
            $sql = "SELECT * FROM users where email = '{$get_user}'";
            $sqlj = "SELECT count(id) as jcid FROM journals where uid = '{$get_user}'";
        }
        else{
            $btn = "<a class='btn btn-primary' style = 'background:#3769DA;color:#fff;'>Follow</a>";
            $lgbtn = "";
            $sql = "SELECT * FROM users where email = '{$get_user}'";
            $sqlj = "SELECT count(id) as jcid FROM journals where uid = '{$get_user}'";
        }
    }
    else if(isset($_SESSION['user']) and !isset($_GET['userid'])){
        $usr_email = $_SESSION['user'];
        $sqlb = "SELECT * FROM users where email = '{$usr_email}'";
        $resultb = $conn->query($sqlb);
        if ($resultb->num_rows > 0){
          while($rowb = $resultb->fetch_assoc()){
            $statusb = $rowb['status'];
          }
          if($statusb == 1){
            $btn = "<a href = 'add_journal' class='btn btn-primary' style = 'background:#3769DA;'>Add New Journal</a>";
          }
          else{
            $btn = "<a href = '#' class='btn btn-primary' style = 'background:#3769DA;'>Jou need to verify your account to add journals</a>";
          }
        }
        $lgbtn = "<a href = 'processing?logoutid={$usr_email}' class='btn btn-primary' style = 'background:#3769DA;'>Log Out</a>";
        $sql = "SELECT * FROM users where email = '{$usr_email}'";
        $sqlj = "SELECT count(id) as jcid FROM journals where uid = '{$usr_email}'";
    }
    else if(!isset($_SESSION['user']) and isset($_GET['userid'])){
        $get_user = $_GET['userid'];
        $btn = "<a class='btn btn-primary' href = 'login' style = 'background:#3769DA;color:#fff;'>Follow</a>";
        $lgbtn = "";
        $sql = "SELECT * FROM users where email = '{$get_user}'";
        $sqlj = "SELECT count(id) as jcid FROM journals where uid = '{$get_user}'";
    }
    else{
        echo "<script>window.history.back()</script>";
    }
    
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $usr_name = $row['name'];
            $user_emaila = $row['email'];
        }
    }
    else{
        echo "<script>window.history.back()</script>";
    }

    $resultj = $conn->query($sqlj);
    if ($resultj->num_rows > 0){
        while($rowj = $resultj->fetch_assoc()){
            $jcid = $rowj['jcid'] . " Journals";
        }
    }
    else{
        $jcid = 0 . "Journals";
    }
    
    ?>
    <section>
  <div class="container py-5">

    <div class="row">
      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body text-center">
            <img src="../JournalMe/assets/img/favicon.jpg" alt="avatar"
              class="rounded-circle img-fluid" style="width: 150px;">
            <h5 class="my-3"><?php echo $usr_name;?></h5>
            <div class="d-flex justify-content-center mb-2">
            <?php echo $btn;?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0" style = 'color:#3769DA;'><i class='fa fa-user mr-1' aria-hidden='true'></i> Full Name</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $usr_name;?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0" style = 'color:#3769DA;'><i class='fa fa-envelope mr-1' aria-hidden='true'></i> Email</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0" style = 'color:#3769DA;'><?php echo $user_emaila;?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0" style = 'color:#3769DA;'><i class='fa fa-list mr-1' aria-hidden='true'></i> No of Journals</p>
              </div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo $jcid;?></p>
              </div>
            </div>
            
            <hr>
            <div class="row">
              <div class="col-sm-3">
                <p class="mb-0"><?php echo $lgbtn;?></p>
              </div>
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</section>
</body>

</html>