<?php

include 'dbconnection/config.php';
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
   header('location:login.php');
   exit();
}

$admin_id = $_SESSION['admin_id'];

/**
 * Helper function to count rows from a table with optional condition
 */
function countRows($conn, $table, $condition = '') {
    $query = "SELECT COUNT(*) AS total FROM `$table`" . ($condition ? " WHERE $condition" : "");
    $result = mysqli_query($conn, $query) or die('Query failed: ' . mysqli_error($conn));
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

/**
 * Helper function to sum a column with optional condition
 */
function sumColumn($conn, $table, $column, $condition = '') {
    $query = "SELECT SUM($column) AS total FROM `$table`" . ($condition ? " WHERE $condition" : "");
    $result = mysqli_query($conn, $query) or die('Query failed: ' . mysqli_error($conn));
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ? $row['total'] : 0;
}

//Recent orders (latest 5)
$recent_orders = mysqli_query($conn, "SELECT * FROM `orders` ORDER BY `created_at` DESC LIMIT 5") 
    or die('Query failed: ' . mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard</title>

   <!-- Free Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
   <h3>Dashboard</h3>
</section>

<!-- ========== Stats Box ============= -->

<section class="dashboard">
   <div class="box-container">

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-hourglass-half"></i>
            <h3>$<?php echo sumColumn($conn, 'orders', 'total_price', "payment_status='pending'"); ?></h3>
         </div>
         <p>Pending Payments</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-check-circle"></i>
            <h3>$<?php echo sumColumn($conn, 'orders', 'total_price', "payment_status='completed'"); ?></h3>
         </div>
         <p>Completed Payments</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-shopping-cart"></i>
            <h3><?php echo countRows($conn, 'orders'); ?></h3>
         </div>
         <p>Orders Placed</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-box"></i>
            <h3><?php echo countRows($conn, 'products'); ?></h3>
         </div>
         <p>Products Added</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-users"></i>
            <h3><?php echo countRows($conn, 'users', "user_type='user'"); ?></h3>
         </div>
         <p>Normal Users</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-user-shield"></i>
            <h3><?php echo countRows($conn, 'users', "user_type='admin'"); ?></h3>
         </div>
         <p>Admin Users</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-user-friends"></i>
            <h3><?php echo countRows($conn, 'users'); ?></h3>
         </div>
         <p>Total Accounts</p>
      </div>

      <div class="box">
         <div class="box-flex">
            <i class="fas fa-envelope"></i>
            <h3><?php echo countRows($conn, 'message'); ?></h3>
         </div>
         <p>New Messages</p>
      </div>

   </div>

</section>

<!-- ======= Quick Actions ============ -->

<section class="quick-actions">
   <a href="admin_products.php"><i class="fas fa-plus-circle"></i> Add Product</a>
   <a href="admin_products.php"><i class="fas fa-box"></i> Manage Products</a>
   <a href="admin_users.php"><i class="fas fa-users"></i> Manage Users</a>
   <a href="admin_contacts.php"><i class="fas fa-envelope"></i> View Messages</a>
</section>

<!-- Recent Orders -->

<section class="recent-orders">
<h3>Recent Orders</h3>
<table>
   <thead>
       <tr>
           <th>Order ID</th>
           <th>User ID</th>
           <th>Total</th>
           <th>Status</th>
           <th>Date</th>
       </tr>
   </thead>
   <tbody>
   <?php while($order = mysqli_fetch_assoc($recent_orders)){ ?>
       <tr>
           <td><?php echo $order['id']; ?></td>
           <td><?php echo $order['user_id']; ?></td>
           <td>$<?php echo $order['total_price']; ?>/-</td>
           <td><?php echo ucfirst($order['payment_status']); ?></td>
           <td><?php echo date('d-M-Y', strtotime($order['created_at'])); ?></td>
       </tr>
   <?php } ?>
   </tbody>
</table>
</section>

<!-- Charts -->
<section class="chart-container">
<h3>Orders vs Payments</h3>
<canvas id="ordersChart"></canvas>
</section>


<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/admin_script.js"></script>
<script>
// Prepare chart data
const ctx = document.getElementById('ordersChart').getContext('2d');
const ordersChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pending Payments', 'Completed Payments', 'Orders Placed'],
        datasets: [{
            label: 'Count / Amount ($)',
            data: [
                <?php echo sumColumn($conn, 'orders', 'total_price', "payment_status='pending'"); ?>,
                <?php echo sumColumn($conn, 'orders', 'total_price', "payment_status='completed'"); ?>,
                <?php echo countRows($conn, 'orders'); ?>
            ],
            backgroundColor: [
                'rgba(243, 156, 18, 0.7)',
                'rgba(46, 204, 113, 0.7)',
                'rgba(52, 152, 219, 0.7)'
            ],
            borderColor: [
                'rgba(243, 156, 18, 1)',
                'rgba(46, 204, 113, 1)',
                'rgba(52, 152, 219, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive:true,
        scales: { y: { beginAtZero:true } }
    }
});
</script>
</body>
</html>