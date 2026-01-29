<?php
session_start();
?>
<?php
include('database.php');
date_default_timezone_set('Asia/Colombo');
$date = date("Y-m-d");
$date_with_time = date("Y-m-d h:i");
$sentemail = "janitha.wijesundara@gmail.com";

if(isset($_GET['verifyId'])){
    $verifyId = $_GET['verifyId'];
    $sqlb = "SELECT * FROM users where email = '{$verifyId}'";
    $resultb = $conn->query($sqlb);
    if ($resultb->num_rows > 0){
        while($rowb = $resultb->fetch_assoc()){
        $statusb = $rowb['status'];
        $name = $rowb['name'];
        }
          if($statusb == 0){
            $sqli = "UPDATE users SET status = 1 WHERE email = '{$verifyId}'";
            if($conn->query($sqli) === TRUE){
                $email_subject = "Account Verified - Journal Me";
                $to = $verifyId;
                $email_body = "<html><body>Dear {$name}<br><br>";
                $email_body .= "Your accound verified. Now you can upload your journals.<br>";
                $email_body .= "<img src=\"https://journalme.thisuladevelopment.com/assets/img/favicon.jpg\" alt=\"avatar\"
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

        }
        else{
            echo "<h2 class='btn btn-primary' style = 'color:#3769DA;'>Your account already verified.</h2>";
        }
    }
}

?>
<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>