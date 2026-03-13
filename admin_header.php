<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<header class="header">
   <div class="flex">
      <a href="admin_page.php" class="logo">Admin<span>Panel</span></a>

      <nav class="navbar">
         <ul>
            <li><a href="admin_page.php">Home</a></li>
            <li><a href="admin_products.php">Products</a></li>
            <li><a href="admin_orders.php">Orders</a></li>
            <li><a href="admin_users.php">Users</a></li>
            <li><a href="admin_contacts.php">Messages</a></li>
         </ul>
      </nav>

      <div class="icons">
         <div class="fas fa-bars" id="menu-btn"></div>

         <div class="user-icon-container">
            <div id="user-btn" class="fas fa-user"></div>

            <div class="account-box">
               <p>Username : <span><?php echo $_SESSION['admin_name']; ?></span></p>
               <p>Email : <span><?php echo $_SESSION['admin_email']; ?></span></p>
               <a href="logout.php" class="delete-btn">logout</a>
            </div>
         </div>
      </div>

   </div>

</header>
