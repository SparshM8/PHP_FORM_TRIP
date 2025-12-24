<?php
$insert = false;
$error = '';

// Email / notification configuration — customize as needed
// - $sendEmail: when true, the server will attempt to email submissions to $adminEmail
// - For reliable SMTP delivery, set $useSMTP=true and configure the $smtp* settings
$sendEmail = true;
$adminEmail = 'admin@example.com';
$emailFrom = 'no-reply@example.com';
$useSMTP = false; // set to true if you install PHPMailer and want to use SMTP
$smtpHost = 'smtp.example.com';
$smtpUser = 'smtp-user@example.com';
$smtpPass = 'your-smtp-password';
$smtpPort = 587;
$smtpSecure = 'tls'; // 'tls' or 'ssl'

// Only process form on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Set connection variables
    $server= "localhost";
    $username= "root";  
    $password= "";

    //Create a database connection
    $con = mysqli_connect($server, $username, $password);

    //Check for connection success
    if(!$con){
        die("Connection to this database failed due to" . mysqli_connect_error());
    }

    // Collect and sanitize post variables
    $name   = trim($_POST['name']  ?? '');
    $age    = trim($_POST['age']   ?? '');
    $gender = trim($_POST['gender']?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $desc   = trim($_POST['desc']  ?? '');

    // Basic validation
    if ($name === '') {
        $error = 'Please enter your name.';
    } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($age !== '' && !ctype_digit($age)) {
        $error = 'Age must be a whole number.';
    }

    // If validation passed, insert using prepared statement
    if ($error === '') {
        $stmt = $con->prepare("INSERT INTO `php_practice`.`trip` (`Name`, `Age`, `Gender`, `Email`, `Phone`, `Other`, `DT`) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())");
        if ($stmt) {
            // Bind parameters as strings (MySQL will cast types as needed)
            $stmt->bind_param('ssssss', $name, $age, $gender, $email, $phone, $desc);
            if ($stmt->execute()) {
                // Insert succeeded — optionally send notification email and then redirect to thank-you page
                // Build email content
                $insert = true;

                if ($sendEmail) {
                    $subject = 'New travel form submission';
                    $body = "A new submission was received:\n\n" .
                            "Name: $name\n" .
                            "Age: $age\n" .
                            "Gender: $gender\n" .
                            "Email: $email\n" .
                            "Phone: $phone\n" .
                            "Other: $desc\n\n" .
                            "Submitted at: " . date('Y-m-d H:i:s') . "\n";

                    $mailSent = false;

                    // Prefer PHPMailer (SMTP) if requested and available
                    if ($useSMTP && file_exists(__DIR__ . '/vendor/autoload.php')) {
                        try {
                            require_once __DIR__ . '/vendor/autoload.php';
                            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                            // Server settings
                            $mail->isSMTP();
                            $mail->Host = $smtpHost;
                            $mail->SMTPAuth = true;
                            $mail->Username = $smtpUser;
                            $mail->Password = $smtpPass;
                            $mail->SMTPSecure = $smtpSecure;
                            $mail->Port = $smtpPort;

                            // Recipients
                            $mail->setFrom($emailFrom, 'Travel Form');
                            $mail->addAddress($adminEmail);
                            if (!empty($email)) {
                                $mail->addReplyTo($email);
                            }

                            // Content
                            $mail->Subject = $subject;
                            $mail->Body    = $body;

                            $mail->send();
                            $mailSent = true;
                        } catch (Exception $e) {
                            $error = 'Email send failed (SMTP): ' . $mail->ErrorInfo;
                        }
                    } else {
                        // Fallback to PHP mail()
                        $headers = 'From: ' . $emailFrom . "\r\n" .
                                   'Reply-To: ' . $email . "\r\n" .
                                   'X-Mailer: PHP/' . phpversion();

                        $mailSent = @mail($adminEmail, $subject, $body, $headers);
                        if (!$mailSent) {
                            $error = 'Email sending failed (mail()). Check your PHP mail configuration.';
                        }
                    }

                    if (empty($error)) {
                        // Email sent successfully — remain on the same page (single-page flow)
                        $mailSent = true; // flag for testing/debug
                        // no redirect; the page will show the success message below
                    }
                    // If email failed, fall through and show $error on the form page (data is already inserted)
                } else {
                    // Not sending email — single-page flow, do nothing (success is already recorded)
                }
            } else {
                $error = 'Database insert failed: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = 'Database error: ' . $con->error;
        }
    }

    //Close the database connection
    $con->close();
}
?> 


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Story+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <div class="hero">
          <h1>Welcome to AIMT Lucknow</h1>
          <p class="subtitle">Plan your trip with our short travel form — it's quick and secure.</p>
        </div>

        <?php
        if ($insert === true) {
            echo "<div class='submitMsg success-anim' role='status' aria-live='polite'>" .
                 "<span class='success-icon' aria-hidden='true'>" .
                 "<svg width='28' height='28' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'><circle cx='12' cy='12' r='10' fill='#6C63FF'/><path d='M9.5 12.5l1.8 1.8 3.7-4' stroke='#fff' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round' fill='none'/></svg>" .
                 "</span><strong>Thanks for submitting!</strong><span class='submit-sub'> We are happy to assist you — we'll contact you soon.</span>" .
                 "<button class='motion-toggle' id='motionToggle' aria-pressed='false' type='button'>Disable animations</button>" .
                 "</div>";
        } elseif (!empty($error)) {
            echo "<p class='errorMsg'>" . htmlspecialchars($error) . "</p>";
        }
        ?>


        <?php if (!$insert): ?>
        <form id="tripForm" action="index.php" method="post" novalidate>
            <fieldset>
                <legend class="sr-only">Travel registration form</legend>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Name <span aria-hidden="true">*</span></label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
                            </span>
                            <input type="text" name="name" id="name" placeholder="Your name" required aria-required="true" aria-describedby="nameError">
                        </div>
                        <div id="nameError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email <span aria-hidden="true">*</span></label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5L4 8V6l8 5 8-5v2z"/></svg>
                            </span>
                            <input type="email" name="email" id="email" placeholder="you@example.com" required aria-required="true" aria-describedby="emailError">
                        </div>
                        <div id="emailError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <div class="input-wrap">
                            <span class="input-icon" aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M6.6 10.8c.9 2 2.1 3.6 3.9 5.4 1.8 1.8 3.4 3 5.4 3.9l1.6-1.6c.4-.4.9-.6 1.4-.6.2 0 .5 0 .7.1.7.1 1.3.7 1.3 1.5V22c0 .8-.7 1.5-1.5 1.5C9.8 23.5.5 14.2.5 3.5 1 2.7 1.7 2 2.5 2c.8 0 1.4.6 1.5 1.3.1.3.1.6.1.9 0 .5-.2 1-.6 1.4L6.6 10.8z"/></svg>
                            </span>
                            <input type="tel" name="phone" id="phone" placeholder="Phone number" pattern="[\d\s()+-]{7,}" aria-describedby="phoneError">
                        </div>
                        <div id="phoneError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                    <div class="form-group">
                        <label for="age">Age</label>
                        <input type="number" name="age" id="age" placeholder="Age" min="0" step="1" aria-describedby="ageError">
                        <div id="ageError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <input type="text" name="gender" id="gender" placeholder="Gender" aria-describedby="genderError">
                        <div id="genderError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                    <div class="form-group form-full">
                        <label for="desc">Additional information</label>
                        <textarea name="desc" id="desc" cols="30" rows="4" placeholder="Anything else we should know?" aria-describedby="descError"></textarea>
                        <div id="descError" class="fieldError" role="alert" aria-live="polite"></div>
                    </div>

                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <div id="formError" class="errorMsg" role="alert" aria-live="assertive" style="display:none"></div>
                </div>

            </fieldset>
        </form>
        <?php else: ?>
            <p class="submitSubAction" style="text-align:center;margin-top:12px"><a class="btn" href="index.php">Submit another response</a></p>
        <?php endif; ?>

    </div>
    <script src="index.js"></script>
    
</body>
</html>