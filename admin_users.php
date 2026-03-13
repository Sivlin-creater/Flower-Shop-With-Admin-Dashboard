<?php

include 'dbconnection/config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

function getAllUsers($conn){
    $sql = "SELECT * FROM `users` ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    return $result;
}

function deleteUser($conn, $id){
    $id = intval($id);
    $sql = "DELETE FROM `users` WHERE id = $id";
    return mysqli_query($conn, $sql);
}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    if(deleteUser($conn, $delete_id)){
        header('location:admin_users.php?msg=deleted');
        exit();
    } else {
        $error = "Failed to delete user!";
    }
}

if(isset($_POST['update_user'])){
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);

    $sql = "UPDATE `users` SET name='$name', email='$email', user_type='$user_type' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        header('location:admin_users.php?msg=updated');
        exit();
    } else {
        echo "Failed to update user!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>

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

<section class="heading">
   <h3>users account</h3>
</section>

<section class="users">

   <div class="box-container">
      <?php
      $users = getAllUsers($conn);
      if(mysqli_num_rows($users) > 0){
         while($user = mysqli_fetch_assoc($users)){
      ?>

      <div class="box">
         <div class="user-header">
            <h4><?= htmlspecialchars($user['name']); ?></h4>
            <span class="user-type <?= $user['user_type'] ?>"><?= $user['user_type'] ?></span>
         </div>

         <div class="user-info">
            <div class="info-row"><strong>ID:</strong> <span><?= $user['id']; ?></span></div>
            <div class="info-row"><strong>Email:</strong> <span><?= $user['email']; ?></span></div>
         </div>

         <div class="user-actions">
            <button class="option-btn update-btn" 
                     data-id="<?= $user['id']; ?>" 
                     data-name="<?= htmlspecialchars($user['name']); ?>" 
                     data-email="<?= htmlspecialchars($user['email']); ?>" 
                     data-type="<?= $user['user_type']; ?>">
               Update
            </button>
            <a href="admin_users.php?delete=<?= $user['id']; ?>" onclick="return confirm('Delete this user?');" class="delete-btn">Delete</a>
         </div>
      </div>

      <?php
         }
      } else {
         echo '<p class="empty">No users found!</p>';
      }
      ?>
   </div>

</section>

<!-- Update User Modal -->
<div id="update-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h3>Update User</h3>
        <form method="POST" action="">
            <input type="hidden" name="id" id="modal-user-id">
            
            <label for="modal-user-name">Username:</label>
            <input type="text" name="name" id="modal-user-name" required>
            
            <label for="modal-user-email">Email:</label>
            <input type="email" name="email" id="modal-user-email" required>
            
            <label for="modal-user-type">User Type:</label>
            <select name="user_type" id="modal-user-type" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            
            <button type="submit" name="update_user" class="option-btn">Update</button>
        </form>
    </div>
</div>


<script src="js/admin_script.js"></script>

</body>
</html>