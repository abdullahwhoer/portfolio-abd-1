<?php

// 1. Check if the form was actually submitted
if(!$_POST) exit;

// 2. Email validation function
function isEmail($email) {
    return(preg_match("/^[-_.[:alnum:]]+@((([[:alnum:]]|[[:alnum:]][[:alnum:]-]*[[:alnum:]])\.)+([a-z]{2,}))$/i", $email));
}

if (!defined("PHP_EOL")) define("PHP_EOL", "\r\n");

// 3. Capture form data
$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$comments = $_POST['comments'];

// 4. Validation logic
if(trim($name) == '') {
    echo '<div class="alert alert-danger">You must enter your name.</div>';
    exit();
} else if(trim($email) == '') {
    echo '<div class="alert alert-danger">You must enter email address.</div>';
    exit();
} else if(!isEmail($email)) {
    echo '<div class="alert alert-danger">You must enter a valid email address.</div>';
    exit();
} else if(trim($phone) == '') {
    echo '<div class="alert alert-danger">Please enter your phone number.</div>';
    exit();
} else if(trim($comments) == '') {
    echo '<div class="alert alert-danger">You must enter your comments.</div>';
    exit();
}

// 5. CONFIGURATION - CHANGE THIS TO YOUR EMAIL
$address = "abdullahwhoer@gmail.com"; // <--- PUT YOUR REAL EMAIL HERE

// 6. Email Subject
$e_subject = 'New Contact Lead from: ' . $name;

// 7. Construct Email Body
$e_body = "You have been contacted by $name. Details are below:" . PHP_EOL . PHP_EOL;
$e_content = "Message: \"$comments\"" . PHP_EOL . PHP_EOL;
$e_details = "Phone: $phone" . PHP_EOL . "Email: $email" . PHP_EOL;

$msg = wordwrap( $e_body . $e_content . $e_details, 70 );

// 8. Headers
$headers = "From: $email" . PHP_EOL;
$headers .= "Reply-To: $email" . PHP_EOL;
$headers .= "MIME-Version: 1.0" . PHP_EOL;
$headers .= "Content-type: text/plain; charset=utf-8" . PHP_EOL;

// 9. Send Mail
if(mail($address, $e_subject, $msg, $headers)) {
    echo "<div class='alert alert-success'>";
    echo "<h3>Email Sent Successfully.</h3>";
    echo "<p>Thank you <strong>$name</strong>, your message has been submitted to us.</p>";
    echo "</div>";
} else {
    echo '<div class="alert alert-danger">ERROR! Message could not be sent.</div>';
}