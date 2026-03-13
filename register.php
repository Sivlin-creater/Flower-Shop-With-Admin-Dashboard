<?php

include 'dbconnection/config.php';

//Helper function to sanitize input data
function sanitize($data) {
   return htmlspecialchars(trim($data));
}

$message = [];

if(isset($_POST['submit'])){

   if(!$conn){
      $message[] = "Cannot register because database connection failed.";
   } else {

      $name = sanitize($_POST['name']);
      $email = sanitize($_POST['email']);
      $password = $_POST['pass'];
      $cpassword = $_POST['cpass'];

      //Validate Email
      if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         $message[] = 'Invalid email format!';
      }
      // Validate password length
      elseif(strlen($password) < 6){
         $message[] = 'Password must be at least 6 characters!';
      }
      // Confirm password match
      elseif($password !== $cpassword){
         $message[] = 'Passwords do not match!';
      } else {
         // Check if user already exists
         $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
         $stmt->bind_param("s", $email);
         $stmt->execute();
         $result = $stmt->get_result();

         if($result->num_rows > 0){
               $message[] = 'Email already registered!';
         } else {
               // Hash the password
               $hashed_password = password_hash($password, PASSWORD_DEFAULT);

               // Insert new user
               $stmt = $conn->prepare("INSERT INTO users(name, email, password) VALUES(?, ?, ?)");
               $stmt->bind_param("sss", $name, $email, $hashed_password);
               
               if($stmt->execute()){
                  // Redirect to login with success message
                  header('Location: login.php?registered=1');
                  exit;
               } else {
                  $message[] = 'Registration failed! Please try again.';
               }
         } 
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
   <title>Register Page</title>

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
if(!empty($message)){
    foreach($message as $msg){
        echo '<div class="message"><span>'.$msg.'</span> <i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
    }
}
?>

<div class="form-wrapper">
   <section class="form-container">
      <form action="" method="post">
         <h3>register now</h3>
         <input type="text" name="name" class="box" placeholder="Enter your username" required 
            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
      <input type="email" name="email" class="box" placeholder="Enter your email" required
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="password" name="cpass" class="box" placeholder="Confirm your password" required>
      <input type="submit" class="btn" name="submit" value="Register Now">
      <p>Already have an account?   <a href="login.php">Login</a></p>
      </form>

   </section>
</div>

</body>
</html>