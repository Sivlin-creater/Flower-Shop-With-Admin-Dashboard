<?php
ob_start();

include 'dbconnection/config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['user_id'])){
    header('location:login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Pagination settings
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10; // Orders per page
$offset = ($page - 1) * $limit;

// Get total orders count
$count_query = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
$count_query->bind_param("i", $user_id);
$count_query->execute();
$count_result = $count_query->get_result();
$total_orders = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_orders / $limit);

// Fetch orders with pagination
$select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT ? OFFSET ?");
$select_orders->bind_param("iii", $user_id, $limit, $offset);
$select_orders->execute();
$orders_result = $select_orders->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Orders - Flower Shop</title>

   <!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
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
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>My orders</h3>
</section>

<section class="placed-orders">
    <div class="orders-summary">
        <?php if($total_orders > 0): ?>
        <p style="text-align: center; margin-bottom: 2rem; font-size: 1.6rem;">
            Showing <?php echo $offset + 1; ?> - <?php echo min($offset + $limit, $total_orders); ?> of <?php echo $total_orders; ?> orders
        </p>
    <?php endif; ?>
    </div>

    <div class="box-container">

        <?php if($orders_result->num_rows > 0): ?>
            <?php while($fetch_orders = $orders_result->fetch_assoc()): ?>
                <div class="box">

                    <div class="order-header">
                        <div>
                            <div class="order-id">Order #<?php echo str_pad($fetch_orders['id'],6,'0',STR_PAD_LEFT); ?></div>
                            <div class="order-date"><?php echo date('F j, Y', strtotime($fetch_orders['placed_on'])); ?></div>
                        </div>

                        <span class="status <?php echo strtolower($fetch_orders['payment_status']); ?>">
                            <?php echo $fetch_orders['payment_status']; ?>
                        </span>
                    </div>

                    <div class="order-body">

                        <div class="order-info">
                            <span>Customer</span>
                            <p><?php echo htmlspecialchars($fetch_orders['name']); ?></p>
                        </div>

                        <div class="order-info">
                            <span>Contact</span>
                            <p><?php echo htmlspecialchars($fetch_orders['number']); ?></p>
                            <p><?php echo htmlspecialchars($fetch_orders['email']); ?></p>
                        </div>

                        <div class="order-info">
                            <span>Address</span>
                            <p><?php echo htmlspecialchars($fetch_orders['address']); ?></p>
                        </div>

                        <div class="order-info">
                            <span>Products</span>
                            <ul class="product-list">
                            <?php 
                            $products = explode(',', $fetch_orders['total_products']);
                            foreach($products as $product){
                                echo "<li>".htmlspecialchars(trim($product))."</li>";
                            }
                            ?>
                            </ul>
                        </div>

                    </div>

                    <div class="order-footer">
                        <div class="order-price">$<?php echo number_format($fetch_orders['total_price'],2); ?></div>

                        <?php if(strtolower($fetch_orders['payment_status']) == 'pending'): ?>
                            <a href="cancel_order.php?id=<?php echo $fetch_orders['id']; ?>" 
                            class="cancel-btn"
                            onclick="return confirm('Cancel this order?')">
                            Cancel Order
                            </a>
                        <?php endif; ?>
                    </div>

                    </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty" style="grid-column: 1/-1;">
                <i class="fas fa-shopping-bag" style="font-size: 5rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <p>No orders placed yet!</p>
                <a href="shop.php" class="btn" style="margin-top: 2rem;">Start Shopping</a>
            </div>
        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <?php if($total_pages > 1): ?>
        <div class="pagination">
            <a href="?page=<?php echo max(1, $page-1); ?>" 
               class="<?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <i class="fas fa-chevron-left"></i> Previous
            </a>
            
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" 
                   class="<?php echo $page == $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <a href="?page=<?php echo min($total_pages, $page+1); ?>" 
               class="<?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                Next <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    <?php endif; ?>

</section>



<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
<?php ob_end_flush(); ?>