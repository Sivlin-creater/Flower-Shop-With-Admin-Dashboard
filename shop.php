<?php
ob_start();

include 'dbconnection/config.php';

session_start();

$user_id = $_SESSION['user_id'] ?? null;

$message = [];

//Handle Live Search AJAX
if(isset($_POST['search_query'])) {
    $search_term = mysqli_real_escape_string($conn, $_POST['search_query']);
    $query = "SELECT * FROM products WHERE name LIKE '%$search_term%' ORDER BY id DESC";
    $result = $conn->query($query);

    if($result->num_rows > 0){
        while($fetch_products = $result->fetch_assoc()){
            echo '
            <div class="box">
                <a href="view_page.php?pid='.$fetch_products['id'].'" class="fas fa-eye"></a>
                <div class="price">$'.$fetch_products['price'].'</div>
                <img src="uploaded_img/'.rawurlencode($fetch_products['image']).'" alt="" class="image">
                <div class="name">'.$fetch_products['name'].'</div>
                <input type="number" class="qty" value="1" min="1" data-id="'.$fetch_products['id'].'">
                <button type="button" class="btn option-btn add-wishlist" data-id="'.$fetch_products['id'].'">
                    <i class="fas fa-heart"></i> Add to Wishlist
                </button>
                <button type="button" class="btn add-cart" data-id="'.$fetch_products['id'].'">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
            </div>';
        }
    } else {
        echo '<p class="empty">No products found!</p>';
    }
    exit(); 
}


// Handle AJAX requests for wishlist and cart
if(isset($_POST['action'])) {
    $response = ['success' => false, 'message' => ''];
    
    if($_POST['action'] == 'add_to_wishlist') {
        $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
        
        // Get product details
        $product_query = $conn->query("SELECT * FROM products WHERE id = '$product_id'");
        if($product_query->num_rows > 0) {
            $product = $product_query->fetch_assoc();
            
            // Check if already in wishlist
            $check_wishlist = $conn->query("SELECT * FROM wishlist WHERE product_id = '$product_id' AND user_id = '$user_id'");
            
            if($check_wishlist->num_rows > 0) {
                $response['message'] = 'Already in wishlist';
            } else {
                // Add to wishlist
                $insert = $conn->query("INSERT INTO wishlist (user_id, product_id, name, price, image) VALUES ('$user_id', '$product_id', '{$product['name']}', '{$product['price']}', '{$product['image']}')");
                
                if($insert) {
                    $response['success'] = true;
                    $response['message'] = 'Added to wishlist';
                } else {
                    $response['message'] = 'Failed to add to wishlist';
                }
            }
        }
    }

    if($_POST['action'] == 'add_to_cart') {
        $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        // Validate quantity
        if($quantity < 1 || $quantity > 99) {
            $response['message'] = 'Invalid quantity';
        } else {
            // Get product details
            $product_query = $conn->query("SELECT * FROM products WHERE id = '$product_id'");
            if($product_query->num_rows > 0) {
                $product = $product_query->fetch_assoc();
                
                // Check if already in cart
                $check_cart = $conn->query("SELECT * FROM cart WHERE product_id = '$product_id' AND user_id = '$user_id'");
                
                if($check_cart->num_rows > 0) {
                    // Update quantity
                    $cart_item = $check_cart->fetch_assoc();
                    $new_quantity = $cart_item['quantity'] + $quantity;
                    if($new_quantity > 99) $new_quantity = 99;
                    
                    $update = $conn->query("UPDATE cart SET quantity = '$new_quantity' WHERE id = '{$cart_item['id']}'");
                    
                    if($update) {
                        $response['success'] = true;
                        $response['message'] = 'Cart updated';
                    }
                } else {
                    // Add to cart
                    $insert = $conn->query("INSERT INTO cart (user_id, product_id, name, price, quantity, image) VALUES ('$user_id', '$product_id', '{$product['name']}', '{$product['price']}', '$quantity', '{$product['image']}')");
                    
                    if($insert) {
                        $response['success'] = true;
                        $response['message'] = 'Added to cart';
                        
                        // Remove from wishlist if exists
                        $conn->query("DELETE FROM wishlist WHERE product_id = '$product_id' AND user_id = '$user_id'");
                    } else {
                        $response['message'] = 'Failed to add to cart';
                    }
                }
            }
        }
    }

    // Return JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}

// Get all products for shop page
$products_query = $conn->query("SELECT * FROM products ORDER BY id DESC");

// Get wishlist and cart counts for icons
$wishlist_count = $conn->query("SELECT COUNT(*) as count FROM wishlist WHERE user_id = '$user_id'")->fetch_assoc()['count'];
$cart_count = $conn->query("SELECT COUNT(*) as count FROM cart WHERE user_id = '$user_id'")->fetch_assoc()['count'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop - Flower Shop</title>

   <!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
        .heading {
            background: var(--secondary-color);
            min-height: 10vh;
        }
   </style>
</head>
<body>
   
<?php @include 'header.php'; ?>

<!-- Display PHP messages -->
<?php if(!empty($message)): ?>
    <?php foreach($message as $msg): ?>
        <div class="message">
            <span><?php echo $msg; ?></span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<section class="heading">
    <h3>our shop</h3>
</section>

<section class="products">
    <h3 class="title">
      <?php 
         echo isset($_GET['search']) ? 'Search Results' : 'Our Shop'; 
      ?>
   </h3>

    <div class="box-container">
      <?php
         if($products_query->num_rows > 0){
             while($fetch_products = $products_query->fetch_assoc()){
      ?>
      <div class="box">
         <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <div class="price">$<?php echo $fetch_products['price']; ?></div>
         <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <input type="number" class="qty" value="1" min="1" data-id="<?php echo $fetch_products['id']; ?>">

         <button type="button" class="btn option-btn add-wishlist" data-id="<?php echo $fetch_products['id']; ?>">
            <i class="fas fa-heart"></i> Add to Wishlist
         </button>
         <button type="button" class="btn add-cart" data-id="<?php echo $fetch_products['id']; ?>">
            <i class="fas fa-shopping-cart"></i> Add to Cart
         </button>
      </div>
      <?php
             }
         } else {
             echo '<p class="empty">No products found!</p>';
         }
      ?>
   </div>  

</section>

<!-- Toast Container for Notifications -->
<div id="toast-container" style="position: fixed; top: 2rem; right: 2rem; z-index: 9999;"></div>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
<?php ob_end_flush(); ?>