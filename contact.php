<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include 'dbconnection/config.php';
session_start();

/* SESSION SECURITY */
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

/* LOGIN CHECK */
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success = false;
$message_text = '';

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* RATE LIMIT */
$rate_limit_key = 'contact_' . $_SERVER['REMOTE_ADDR'];
$rate_limit_window = 3600;
$max_messages_per_hour = 5;

if (isset($_SESSION[$rate_limit_key])) {
    if ($_SESSION[$rate_limit_key]['count'] >= $max_messages_per_hour &&
        time() - $_SESSION[$rate_limit_key]['time'] < $rate_limit_window) {
        $errors[] = 'Rate limit exceeded. Please try again later.';
    }
}

/* FORM SUBMIT */
if (isset($_POST['send']) && empty($errors)) {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Invalid CSRF token.';
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $number = trim($_POST['number'] ?? '');
    $message = trim($_POST['message'] ?? '');

    /* VALIDATION */
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Name can only contain letters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email.";
    }

    if (!preg_match("/^[0-9]{8,15}$/", $number)) {
        $errors[] = "Invalid phone number.";
    }

    if (strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters.";
    }

    if (empty($errors)) {

        try {

            /* CHECK DUPLICATE MESSAGE */
            $check = $conn->prepare("SELECT id FROM message WHERE user_id=? AND email=? AND message=? AND created_at > DATE_SUB(NOW(),INTERVAL 24 HOUR)");
            $check->bind_param("iss",$user_id,$email,$message);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                $errors[] = "You already sent this message in the last 24 hours.";
            } else {

                /* INSERT MESSAGE */
                $ip = $_SERVER['REMOTE_ADDR'];
                $agent = $_SERVER['HTTP_USER_AGENT'];

                $stmt = $conn->prepare("INSERT INTO message (user_id,name,email,number,message,ip_address,user_agent,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
                $stmt->bind_param("issssss",$user_id,$name,$email,$number,$message,$ip,$agent);

                if ($stmt->execute()) {

                    /* SEND EMAIL to Admin */
                    $mail = new PHPMailer(true);

                    try {

                        $mail->isSMTP();
                        $mail->Host       = 'smtp.gmail.com';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = 'sivlinchhay01@gmail.com';
                        $mail->Password   = 'cboz cmuk dmsw sdmq';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port       = 587;

                        $mail->setFrom('sivlinchhay01@gmail.com','Flower Shop Website');
                        $mail->addAddress('sivlinchhay01@gmail.com');

                        $mail->isHTML(true);
                        $mail->Subject = 'New Contact Message';

                        $mail->Body = "
                        <h3>New Contact Message</h3>
                        <b>Name:</b> $name <br>
                        <b>Email:</b> $email <br>
                        <b>Phone:</b> $number <br><br>
                        <b>Message:</b><br>$message
                        ";

                        $mail->send();

                    } catch (Exception $e) {
                        error_log("Mail error: ".$mail->ErrorInfo);
                    }

                    $success = true;
                    $message_text = "Message sent successfully.";

                    $_SESSION[$rate_limit_key] = [
                        'count' => ($_SESSION[$rate_limit_key]['count'] ?? 0) + 1,
                        'time' => time()
                    ];

                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                } else {
                    $errors[] = "Database insert failed.";
                }

                $stmt->close();
            }

            $check->close();

        } catch (Exception $e) {
            error_log($e->getMessage());
            $errors[] = "System error occurred.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Page</title>

    <!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- custom admin css file link -->
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .heading {
            background: var(--secondary-color);
            min-height: 10vh;
        }
        .heading h3 {
            color: var(--white);
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="heading">
    <h3>contact us</h3>
</section>

<section class="contact">
    
    <?php if (!empty($errors)): ?>
        <div class="message error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="message success">
            <span><?php echo htmlspecialchars($message_text, ENT_QUOTES, 'UTF-8'); ?></span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
    <?php endif; ?>
    
    <form action="" method="POST" id="contactForm">
        <h3>Send us a message</h3>
        
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <input type="text" name="name" placeholder="Enter your name" class="box" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>" required minlength="2" maxlength="50" pattern="[A-Za-z\s]+" title="Name can only contain letters and spaces">
        <input type="email" name="email" placeholder="Enter your email" class="box" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>" required maxlength="100">
        <input type="tel" name="number" placeholder="Enter your phone number" class="box" value="<?php echo isset($_POST['number']) ? htmlspecialchars($_POST['number'], ENT_QUOTES, 'UTF-8') : ''; ?>" required pattern="[0-9+\-\s()]{10,15}" title="Please enter a valid phone number (10-15 digits)">
        <textarea name="message" class="box" placeholder="Enter your message" required minlength="10" maxlength="1000" id="messageBox"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
        <div class="character-count" id="charCount">0/1000 characters</div>

        <button type="submit" name="send" class="btn" id="submitBtn">
            <i class="fas fa-paper-plane"></i> Send Message
        </button>
    </form>
</section>

<?php include 'footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messageBox = document.getElementById('messageBox');
    const charCount = document.getElementById('charCount');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('contactForm');
    
    // Character counter
    if (messageBox) {
        messageBox.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length + '/1000 characters';
            
            if (length > 900) {
                charCount.classList.add('warning');
                charCount.classList.remove('error');
            } else {
                charCount.classList.remove('warning');
            }
            
            if (length >= 1000) {
                charCount.classList.add('error');
                charCount.classList.remove('warning');
            }
        });
    }
    
    // Client-side validation
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Name validation
            const name = form.name.value.trim();
            if (!/^[A-Za-z\s]+$/.test(name)) {
                alert('Name can only contain letters and spaces');
                isValid = false;
            }
            
            // Phone validation
            const phone = form.number.value.trim();
            if (!/^[0-9+\-\s()]{10,15}$/.test(phone)) {
                alert('Please enter a valid phone number (10-15 digits)');
                isValid = false;
            }
            
            // Message length
            if (messageBox && messageBox.value.length < 10) {
                alert('Message must be at least 10 characters');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            } else {
                // Disable submit button to prevent double submission
                submitBtn.disabled = true;
                submitBtn.value = 'Sending...';
            }
        });
    }

    // Auto-hide success/error messages
    const messages = document.querySelectorAll('.message');
    messages.forEach(msg => { setTimeout(()=>{ msg.style.display='none'; }, 5000); });
});
</script>

</body>
</html>