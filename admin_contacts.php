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

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

$message = [];

/* CSRF TOKEN */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// =============== Delete Message ==============

if(isset($_POST['delete_message'])){
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        $message[] = "Invalid CSRF token!";
    } else {
        $delete_id = intval($_POST['delete_id']);
        $stmt = mysqli_prepare($conn,"DELETE FROM message WHERE id=?");
        mysqli_stmt_bind_param($stmt,"i",$delete_id);
        if(mysqli_stmt_execute($stmt)){
            $message[] = "Message deleted successfully!";
        } else {
            $message[] = "Failed to delete message!";
        }
    }
}

// ================= Reply Message =================

if(isset($_POST['send_reply'])){
    if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
        $message[] = "Invalid CSRF token!";
    } else {
        $to = filter_var($_POST['reply_to'], FILTER_VALIDATE_EMAIL);
        $reply_message = trim($_POST['reply_message']);

        if($to && !empty($reply_message)){
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'sivlinchhay01@gmail.com';
                $mail->Password   = 'cboz cmuk dmsw sdmq';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('sivlinchhay01@gmail.com', 'Flower Shop Admin');
                $mail->addAddress($to);

                $mail->isHTML(true);
                $mail->Subject = "Reply from Our Store";
                $mail->Body    = htmlspecialchars($reply_message, ENT_QUOTES, 'UTF-8');

                $mail->send();
                $message[] = "Reply sent successfully to $to";

            } catch (Exception $e) {
                error_log("Mail error: ".$mail->ErrorInfo);
                $message[] = "Failed to send reply.";
            }
        } else {
            $message[] = "Invalid email or empty reply!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>dashboard</title>

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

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
   
<?php @include 'admin_header.php'; ?>

<?php
// Show messages (flash)
if(!empty($message) && is_array($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>

<section class="heading">
   <h3>messages</h3>
</section>

<section class="messages">
   <div class="box-container">

      <?php
      $select_message = mysqli_query($conn, "SELECT * FROM `message` ORDER BY created_at DESC") or die('query failed');
      if(mysqli_num_rows($select_message) > 0){
          while($fetch_message = mysqli_fetch_assoc($select_message)){
      ?>
      <div class="box">
         <p>user id : <span><?php echo htmlspecialchars($fetch_message['user_id']); ?></span></p>
         <p>name : <span><?php echo htmlspecialchars($fetch_message['name']); ?></span></p>
         <p>number : <span><?php echo htmlspecialchars($fetch_message['number']); ?></span></p>
         <p>email : <span><?php echo htmlspecialchars($fetch_message['email']); ?></span></p>
         <p>message : <span><?php echo htmlspecialchars($fetch_message['message']); ?></span></p>

         <!-- Delete Message -->
         <form method="POST" onsubmit="return confirm('Delete this message?');">
            <input type="hidden" name="delete_id" value="<?php echo $fetch_message['id']; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <button type="submit" name="delete_message" class="delete-btn">Delete</button>
         </form>

         <!-- Reply Form -->
         <form method="POST" class="reply-form">
            <input type="hidden" name="reply_to" value="<?php echo htmlspecialchars($fetch_message['email']); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <textarea name="reply_message" placeholder="Type your reply..." required></textarea>
            <button type="submit" name="send_reply" class="reply-btn">Send Reply</button>
         </form>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">You have no messages!</p>';
      }
      ?>
   </div>

</section>


<script src="js/admin_script.js"></script>

</body>
</html>