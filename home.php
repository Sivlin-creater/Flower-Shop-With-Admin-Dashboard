<?php
include 'dbconnection/config.php';
session_start();

$user_id = $_SESSION['user_id'] ?? null;

$message = [];

// Helper function to show messages
function showMessage($message, $type = 'error') {
    return '<div class="message '.($type === 'success' ? 'success' : 'error').'">
                <span>'.htmlspecialchars($message).'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>';
}

// Add to wishlist
if(isset($_POST['add_to_wishlist'])){
    if(!$user_id){
        $message[] = showMessage('Please login first to use wishlist.');
    } else {

    $product_id = intval($_POST['product_id']);

    // Verify product exists in DB
    $stmt_product = $conn->prepare("SELECT name, price, image FROM products WHERE id=?");
    $stmt_product->bind_param("i", $product_id);
    $stmt_product->execute();
    $result_product = $stmt_product->get_result();

    if($result_product->num_rows == 0){
        $message[] = showMessage('Product does not exist.');
    } else {
        $product = $result_product->fetch_assoc();
        $product_name = $product['name'];
        $product_price = $product['price'];
        $product_image = $product['image'];

        // Check if already in wishlist or cart
        $stmt_check = $conn->prepare("SELECT * FROM wishlist WHERE pid=? AND user_id=?");
        $stmt_check->bind_param("ii", $product_id, $user_id);
        $stmt_check->execute();
        $wishlist_result = $stmt_check->get_result();

        $stmt_check_cart = $conn->prepare("SELECT * FROM cart WHERE pid=? AND user_id=?");
        $stmt_check_cart->bind_param("ii", $product_id, $user_id);
        $stmt_check_cart->execute();
        $cart_result = $stmt_check_cart->get_result();

        if($wishlist_result->num_rows > 0){
            $message[] = showMessage('Product already in wishlist.');
        } elseif($cart_result->num_rows > 0){
            $message[] = showMessage('Product already in cart.');
        } else {
            $stmt_insert = $conn->prepare("INSERT INTO wishlist(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
            $stmt_insert->bind_param("iisss", $user_id, $product_id, $product_name, $product_price, $product_image);
            $stmt_insert->execute();
            $message[] = showMessage('Product added to wishlist!', 'success');
        }
    }
}
}

// Add to cart
if(isset($_POST['add_to_cart'])){
    if(!$user_id){
        $message[] = showMessage('Please login first to add to cart.');
    } else {

    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['product_quantity']);

    if($quantity <= 0){
        $message[] = showMessage('Quantity must be at least 1.');
    } else {
        // Verify product exists in DB
        $stmt_product = $conn->prepare("SELECT name, price, image FROM products WHERE id=?");
        $stmt_product->bind_param("i", $product_id);
        $stmt_product->execute();
        $result_product = $stmt_product->get_result();

        if($result_product->num_rows == 0){
            $message[] = showMessage('Product does not exist.');
        } else {
            $product = $result_product->fetch_assoc();
            $product_name = $product['name'];
            $product_price = $product['price'];
            $product_image = $product['image'];

            // Check if already in cart
            $stmt_check_cart = $conn->prepare("SELECT * FROM cart WHERE pid=? AND user_id=?");
            $stmt_check_cart->bind_param("ii", $product_id, $user_id);
            $stmt_check_cart->execute();
            $cart_result = $stmt_check_cart->get_result();

            if($cart_result->num_rows > 0){
                $message[] = showMessage('Product already in cart.');
            } else {
                // Remove from wishlist if exists
                $stmt_wishlist = $conn->prepare("DELETE FROM wishlist WHERE pid=? AND user_id=?");
                $stmt_wishlist->bind_param("ii", $product_id, $user_id);
                $stmt_wishlist->execute();

                // Add to cart
                $stmt_insert = $conn->prepare("INSERT INTO cart(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
                $stmt_insert->bind_param("iisdis", $user_id, $product_id, $product_name, $product_price, $quantity, $product_image);
                $stmt_insert->execute();
                $message[] = showMessage('Product added to cart!', 'success');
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
   <title>Home</title>

   <!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css -->
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php @include 'header.php'; ?>

<?php
if(!empty($message)){
    foreach($message as $msg){
        echo '<div class="message"><span>'.$msg.'</span> <i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
    }
}
?>

<section class="home">
   <div class="content">
      <h3>New Collections</h3>
      <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maxime reiciendis, modi placeat sit cumque molestiae.</p>
      <a href="about.php" class="btn">Discover More</a>
   </div>
</section>

<section class="products">
   <h1 class="title">Latest Products</h1>
   <div class="box-container">
      <?php
         $select_products = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 6");
         if($select_products->num_rows > 0){
             while($fetch_products = $select_products->fetch_assoc()){
      ?>
      <form action="" method="POST" class="box">
         <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fas fa-eye"></a>
         <div class="price">$<?php echo $fetch_products['price']; ?></div>
         <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="image">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <input type="number" name="product_quantity" value="1" min="1" class="qty">
         <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">

         <button type="submit" value="Add to Wishlist" name="add_to_wishlist" class="btn option-btn add-wishlist" data-id="<?php echo $fetch_products['id']; ?>">
            <i class="fas fa-heart"></i> Add to Wishlist
         </button>
         <button type="submit" value="Add to Cart" name="add_to_cart" class="btn add-cart" data-id="<?php echo $fetch_products['id']; ?>">
            <i class="fas fa-shopping-cart"></i> Add to Cart
         </button>
      </form>
      <?php
             }
         } else {
             echo '<p class="empty">No products added yet!</p>';
         }
      ?>
   </div>
   <div class="more-btn">
      <a href="shop.php" class="option-btn">Load More</a>
   </div>
</section>

<section class="home-contact">
   <div class="content">
      <h3>Have any questions?</h3>
      <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Distinctio officia aliquam quis saepe? Quia, libero.</p>
      <a href="contact.php" class="btn">Contact Us</a>
   </div>
</section>

<?php @include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>