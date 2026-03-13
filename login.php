<?php
include 'dbconnection/config.php';
session_start();

$message = [];

if(isset($_POST['submit'])){

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['pass'];

    if(!$conn){
        $message[] = "Database connection failed!";
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();

            // If you used password_hash() when registering
            if(password_verify($password, $row['password'])){
                if($row['user_type'] == 'admin'){
                    $_SESSION['admin_name'] = $row['name'];
                    $_SESSION['admin_email'] = $row['email'];
                    $_SESSION['admin_id'] = $row['id'];
                    header('Location: admin_page.php');
                    exit;
                } elseif($row['user_type'] == 'user'){
                    $_SESSION['user_name'] = $row['name'];
                    $_SESSION['user_email'] = $row['email'];
                    $_SESSION['user_id'] = $row['id'];
                    header('Location: home.php');
                    exit;
                } else {
                    $message[] = "No user type assigned!";
                }
            } else {
                $message[] = "Incorrect password!";
            }
        } else {
            $message[] = "Email not registered!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

    <style>
      body {
         min-height: 100vh;
         display: flex;
         align-items: center;
         justify-content: center;
         background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
         font-family: 'Merriweather', sans-serif;
      }
   </style>
</head>
<body>

<?php
// Display all messages on top of the form
if(!empty($message)){
    foreach($message as $msg){
        echo '<div class="message">
                <span>'.$msg.'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
              </div>';
    }
}
?>

<section class="form-container">
    <form action="" method="post">
        <h3>Login Now</h3>
        <input type="email" name="email" class="box" placeholder="Enter your email" required
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        <input type="password" name="pass" class="box" placeholder="Enter your password" required>
        <input type="submit" class="btn" name="submit" value="Login Now">
        <p>Don't have an account?  <a href="register.php">Register</a></p>
    </form>
</section>

</body>
</html>