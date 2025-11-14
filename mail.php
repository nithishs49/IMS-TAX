<?php
    $name = $_POST['name'];
    $from_email = $_POST['email'];
    $subject = $_POST['subject'];
    $phone = $_POST["phone"];
    $send_message = $_POST['message'];
    $secret_key="6LeFCq4nAAAAAIfRaOFkGhunp-FByEvBf6dQh3Ok";
    $responseKey=$_POST['g-recaptcha-response'];
    $url="https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$responseKey";
    $res=file_get_contents($url);
    $crt=json_decode($res);
    

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/Exception.php';


    $mail = new PHPMailer(true);


    if($crt->success){
        try {
            //Send using SMTP
            $mail->isSMTP(); 
           // $mail->SMTPDebug = 2;
            $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'balaji.ultragits@gmail.com';                    //SMTP username
            $mail->Password   = 'igsjbudackqmtwwz';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                   //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        
            //Recipients
            $mail->setFrom($from_email);
            $mail->addaddress('info@imstax.com','imstax');     //Add a recipient
            
        
            $test="Name:-". $name."<br>"."Email:-".$from_email."<br>"."Subject:-".$subject."<br>"."Message:-".$send_message. "<br>"."Contact:-".$phone;
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $subject;
            $mail->Body    =  $test;
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
            $mail->addcc("info@imstax.com","imstax"); //Add CC
            $mail->send();
            echo 
            "
            <script>
            alert('Mail sent successfully')
            document.location.href='contact.php';
            </script>
            ";
            exit();
        } 
        catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
    else{
        echo 
        "
        <script>
        alert('Please fill the captcha')
        document.location.href='contact.php';
        </script>
        ";
    }
    
?>