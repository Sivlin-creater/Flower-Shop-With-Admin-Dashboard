<?php
include 'dbconnection/config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){ header('location:login.php'); exit(); }

$message = [];

// Handle Form Submissions
if(isset($_POST['add_to_wishlist']) || isset($_POST['add_to_cart'])){
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
    $product_quantity = isset($_POST['product_quantity']) ? $_POST['product_quantity'] : 1;

    if(isset($_POST['add_to_wishlist'])){
        $check_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'");
        if(mysqli_num_rows($check_wishlist) > 0){
            $message[] = 'Already in wishlist!';
        } else {
            mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')");
            $message[] = 'Added to wishlist!';
        }
    }

    if(isset($_POST['add_to_cart'])){
        $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'");
        if(mysqli_num_rows($check_cart) > 0){
            $message[] = 'Already in cart!';
        } else {
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'");
            mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')");
            $message[] = 'Added to cart!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <!-- Free Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">
   <title>Product Details</title>

   <style>
        .heading {
            background: var(--secondary-color);
            min-height: 10vh;
        }
   </style>
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="heading">
    <h3>Product Details</h3>
</section>

<section class="quick-view">
    
    <?php  
        if(isset($_GET['pid'])){
            $pid = $_GET['pid'];
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$pid'");
            if(mysqli_num_rows($select_products) > 0){
                while($fetch_products = mysqli_fetch_assoc($select_products)){
    ?>

    <div class="main-wrapper">
        <div class="image-container">
            <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="" class="main-img">
        </div>

        <form action="" method="POST" class="content-container">
            <div class="name"><?php echo $fetch_products['name']; ?></div>
            <div class="price">$<?php echo $fetch_products['price']; ?></div>
            <div class="details"><?php echo $fetch_products['details']; ?></div>
            
            <div class="controls">
                <span>Quantity:</span>
                <input type="number" name="product_quantity" value="1" min="1" class="qty">
            </div>

            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
            <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
            
            <div class="buttons">
                <button type="submit" name="add_to_wishlist" class="option-btn"><i class="fas fa-heart"></i> Wishlist</button>
                <button type="submit" name="add_to_cart" class="btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
            </div>
        </form>
    </div>
    <?php
                }
            } else {
                echo '<p class="empty">Product not found!</p>';
            }
        }
    ?>
</section>

<section class="products" style="padding-top: 0;">
   <h1 class="title">Related Products</h1>
   <div class="box-container">
      <?php
         $select_related = mysqli_query($conn, "SELECT * FROM `products` LIMIT 4");
         while($fetch_related = mysqli_fetch_assoc($select_related)){
      ?>
      <div class="box">
         <img src="uploaded_img/<?php echo $fetch_related['image']; ?>" class="image">
         <div class="name"><?php echo $fetch_related['name']; ?></div>
         <a href="view_page.php?pid=<?php echo $fetch_related['id']; ?>" class="btn">View Product</a>
      </div>
      <?php } ?>
   </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>