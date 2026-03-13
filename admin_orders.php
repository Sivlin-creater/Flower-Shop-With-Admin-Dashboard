<?php

include 'dbconnection/config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

if(isset($_POST['update_order'])){
   $order_id = $_POST['order_id'];
   $update_payment = $_POST['update_payment'];
   mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'") or die('query failed');
   $message[] = 'payment status has been updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_orders.php');
}

function getAllOrders($conn){
    $sql = "SELECT * FROM `orders` ORDER BY placed_on DESC";
    $result = mysqli_query($conn, $sql);
    return $result;
}

function updateOrderPayment($conn, $order_id, $status){
    $order_id = intval($order_id);
    $status = mysqli_real_escape_string($conn, $status);
    return mysqli_query($conn, "UPDATE `orders` SET payment_status='$status' WHERE id=$order_id");
}

function deleteOrder($conn, $order_id){
    $order_id = intval($order_id);
    return mysqli_query($conn, "DELETE FROM `orders` WHERE id=$order_id");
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

<section class="heading">
   <h3>placed orders</h3>
</section>

<section class="placed-orders">
   <div class="box-container">

      <?php
      $orders = getAllOrders($conn);

      if(mysqli_num_rows($orders) > 0){
         while($order = mysqli_fetch_assoc($orders)){
            echo '<div class="box">';
            echo '<p>user id: <span>'.$order['user_id'].'</span></p>';
            echo '<p>placed on: <span>'.$order['placed_on'].'</span></p>';
            echo '<p>name: <span>'.$order['name'].'</span></p>';
            echo '<form method="POST">';
            echo '<input type="hidden" name="order_id" value="'.$order['id'].'">';
            echo '<select name="update_payment">';
            echo '<option disabled selected>'.$order['payment_status'].'</option>';
            echo '<option value="pending">pending</option>';
            echo '<option value="processing">processing</option>';
            echo '<option value="completed">completed</option>';
            echo '</select>';
            echo '<input type="submit" name="update_order" class="option-btn" value="update">';
            echo '<a href="admin_orders.php?delete='.$order['id'].'" class="delete-btn">delete</a>';
            echo '</form>';
            echo '</div>';
         }
      } else {
         echo '<p class="empty">No orders placed yet!</p>';
      }
      ?>
   </div>

</section>













<script src="js/admin_script.js"></script>

</body>
</html>