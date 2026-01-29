<?php
session_start();
?>
<?php
include('database.php');
date_default_timezone_set('Asia/Colombo');
$date = date("Y-m-d");
$date_with_time = date("Y-m-d h:i");
$sentemail = "janitha.wijesundara@gmail.com";


if(isset($_POST['signup'])){
	
		$name = $_POST['name'];
        $email = $_POST['email'];
        $pwd = $_POST['pwd'];
        $rpwd = $_POST['rpwd'];

		if($pwd == $rpwd){
			$sql = "SELECT * FROM users where email = '{$email}'";
			$result = $conn->query($sql);
			if ($result->num_rows > 0){
				$_SESSION['alreadyuser'] = 0;
				echo "<script>window.history.back()</script>";
			}
			else{
                $hash = password_hash($pwd, PASSWORD_DEFAULT);
				$sqli = "insert into users(name,email,pwd,status) values('$name','$email','$hash',0)";
				if($conn->query($sqli) === TRUE){
                    $email_subject = "Verify Account - Journal Me";
                    $to = $email;
                    $email_body = "<html><body>Dear {$name}<br><br>";
                    $email_body .= "You Need to verify your account.<br>";
                    $email_body .= "Please click following button to verify your account.<br><br><center>";
                    $email_body .= "<a href = \"http://localhost/journalme/verifyemail?verifyId={$email}\" style = \"padding:2%;background:#3769DA;color:#fff;\">Verify Account</a></center>.<br>";
                    $email_body .= "<img src= \"http://localhost/journalme/assets/img/favicon.jpg\" alt=\"avatar\"
                            class=\"rounded-circle img-fluid\" style=\"width: 150px;\"></body></html>";
                    //echo "<br><br>" . $email_body;
                    $headers  = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                                
                    // Create email headers
                    $headers .= 'From: '.$sentemail."\r\n".
                        'Reply-To: '.$sentemail."\r\n" .
                        'X-Mailer: PHP/' . phpversion();
                    $send_mail_result = mail($to,$email_subject,$email_body,$headers);
                    if($send_mail_result){
                        //echo "<script>window.history.back()</script>";
                    }
                    $_SESSION['user'] = $email;
					header("Location:../JournalMe");
				}
			}
		}
		else{
			$_SESSION['pwddsntmtch'] = 0;
			echo "<script>window.history.back()</script>";
		}

}if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];
    $sql = "SELECT * FROM users where email = '{$email}'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $pasword = $row['pwd'];
        }
        $verifypwd = password_verify($pwd, $pasword);
		if($verifypwd){
            $_SESSION['user'] = $email;
            header("Location:../JournalMe");
        }
        else{
            $_SESSION['wrongpwd'] = 100;
			echo "<script>window.history.back()</script>";
        }
    }
    else{
        $_SESSION['wrongemail'] = 100;
		echo "<script>window.history.back()</script>";
    }
    
}

//Add Reminder
if(isset($_POST['addrem'])){
	$title = $_POST['title'];
    $type = $_POST['type'];
    $sql = "SELECT * FROM categorylist where id = {$type}";
    $result = $conn->query($sql);
    if ($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $type = $row['type'];
        }
    }
    echo $_FILES['img']['name'];
    if(isset($_FILES['img'])){
        if ($_FILES['img']['name'] == ''){
            $image = 'NoAttachment.png';
        }
        else{
            $image = $_FILES['img']['name'];
            $filetmpname = $_FILES['img']['tmp_name'];
            $filesize = $_FILES['img']['size'];
            $folder = 'images/';
        }
    }
    else{
        $image = 'NoAttachment.png';
    }
    $discription = $_POST['discription'];
    $uid = $_SESSION['remlogin'];
    $sdate = $_POST['sdate'];
    $edate = $_POST['edate'];
	$sqli = "INSERT INTO `register`(userid, title, description,category,document, sdate, edate,status) VALUES ($uid,'$title','$discription','$type','$image','$sdate','$edate','Corrected')";
	if($conn->query($sqli) === TRUE){
	    if($image != 'NoAttachment.png'){
	        move_uploaded_file($filetmpname,$folder.$image);
        }
		$_SESSION['sussessReg'] = 0;
		echo "<script>window.history.back()</script>";
	}
}

//Add journal
if(isset($_POST['add_journal'])){
    $title = $_POST["title"];
    $description = $_POST["description"];
    $uid = $_SESSION['user'];
    if(isset($_FILES['img'])){
        if ($_FILES['img']['name'] == ''){
            $image = 'NoAttachment.png';
        }
        else{
            $image = $_FILES['img']['name'];
            $filetmpname = $_FILES['img']['tmp_name'];
            $filesize = $_FILES['img']['size'];
            $folder = 'images/';
        }
    }
    else{
        $image = 'NoAttachment.png';
    }

    $sqli = "INSERT into journals(uid,title,description,img,date) VALUES('$uid',\"$title\",\"$description\",\"$image\",'$date')";
	if($conn->query($sqli) === TRUE){
        if($image != 'NoAttachment.png'){
	        move_uploaded_file($filetmpname,$folder.$image);
        }
        $_SESSION['sussessUpload'] = 0;
		echo "<script>window.history.back()</script>";
	}
}

//User Logout
if(isset($_GET['logoutid'])){
    session_destroy();
	header("Location:../JournalMe");
}

if(isset($_POST['snd_msg'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $email_subject = "{$subject} - Journal Me";
    $to = "janitha.wijesundara@gmail.com";
    $email_body = "<html><body>Dear Lakmini<br><br>";
    $email_body .= "You have to email from <b>{$name}</b> his / her email address is <b>{$email}</b>.<br>";
    $email_body .= "The message is<br><font style = 'text-align:justify;color:#000;'>{$message}</font><br><br>Thank you<br>Best Regards<br>
    <img src=\"https://journalme.thisuladevelopment.com/assets/img/favicon.jpg\" alt=\"avatar\"
              class=\"rounded-circle img-fluid\" style=\"width: 150px;\"></body></html>";
    //echo "<br><br>" . $email_body;
    $headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
                
    // Create email headers
    $headers .= 'From: '.$sentemail."\r\n".
        'Reply-To: '.$sentemail."\r\n" .
        'X-Mailer: PHP/' . phpversion();
    $send_mail_result = mail($to,$email_subject,$email_body,$headers);
    if($send_mail_result){
        echo "<script>window.history.back()</script>";
    }
}

?>
<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>