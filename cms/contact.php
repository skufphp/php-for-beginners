<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/PHPMailer/src/Exception.php';
require 'vendor/PHPMailer/src/PHPMailer.php';
require 'vendor/PHPMailer/src/SMTP.php';

require 'includes/init.php';

$email = '';
$subject = '';
$message = '';
$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $errors = [];

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Please enter a valid email address';
    }
    if ($subject === '') {
        $errors[] = 'Please enter a subject';
    }
    if ($message === '') {
        $errors[] = 'Please enter a message';
    }
    if (empty($errors)) {
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host = SMTP_HOST;                           //Set the SMTP server to send through
            $mail->SMTPAuth = true;                                     //Enable SMTP authentication
            $mail->Username = SMTP_USER;                       //SMTP username
            $mail->Password = SMTP_PASS;                                 //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port = 465;                                          //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom('from@example.com', 'Mailer');
            $mail->addAddress('joe@example.net', 'Joe User'); //Add a recipient
            $mail->addReplyTo($email);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            $sent = true;
        } catch (Exception $e) {
            $error[] = $mail->ErrorInfo;
        }
    }
}

?>

<?php require 'includes/header.php'; ?>

    <h2>Contact</h2>

<?php if ($sent) : ?>
    <p>Your message has been sent.</p>
<?php else: ?>

    <?php if (!empty($errors)) : ?>
        <ul>
            <?php foreach ($errors as $error) : ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" id="formContact">
        <div class="mb-3">
            <label for="email" class="form-label">Your email</label>
            <input class="form-control" type="email" id="email" name="email" placeholder="Your email here"
                   value="<?= htmlspecialchars($email); ?>">
        </div>

        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input class="form-control" type="text" name="subject" id="subject" placeholder="Subject"
                   value="<?= htmlspecialchars($subject); ?>">
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" name="message" id="message" cols="5" rows="5"
                      placeholder="Message"><?= htmlspecialchars($message) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Send</button>
    </form>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>