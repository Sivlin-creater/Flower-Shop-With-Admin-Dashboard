<?php

include 'dbconnection/config.php';

session_start();

if(!isset($_SESSION['user_id'])){
    header('location:login.php');
    exit();
}

$user_id = intval($_SESSION['user_id']);

$message = [];

// ============ Add to Cart ==============
if(isset($_POST['add_to_cart'])){

    $product_id = intval($_POST['product_id']);
    $product_name = $_POST['product_name'];
    $product_price = floatval($_POST['product_price']);
    $product_image = $_POST['product_image'];
    $product_quantity = 1;

    $stmt = $conn->prepare("SELECT id FROM cart WHERE name=? AND user_id=?");
    $stmt->bind_param("si",$product_name,$user_id);
    $stmt->execute();
    $check_cart = $stmt->get_result();

    if($check_cart->num_rows > 0){
        $message[] = "Already added to cart";
    }else{

        $stmt = $conn->prepare("SELECT id FROM wishlist WHERE name=? AND user_id=?");
        $stmt->bind_param("si",$product_name,$user_id);
        $stmt->execute();
        $check_wishlist = $stmt->get_result();

        if($check_wishlist->num_rows > 0){

            $stmt = $conn->prepare("DELETE FROM wishlist WHERE name=? AND user_id=?");
            $stmt->bind_param("si",$product_name,$user_id);
            $stmt->execute();
        }

        $stmt = $conn->prepare("INSERT INTO cart(user_id,pid,name,price,quantity,image) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("iisdss",$user_id,$product_id,$product_name,$product_price,$product_quantity,$product_image);
        $stmt->execute();

        $message[] = "Product added to cart";
    }

}

// ============== Delete Item ===================
if(isset($_GET['delete'])){

    $delete_id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM wishlist WHERE id=?");
    $stmt->bind_param("i",$delete_id);
    $stmt->execute();

    header("Location: wishlist.php");
    exit();
}

// ============ Delete All =================
if(isset($_GET['delete_all'])){

    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=?");
    $stmt->bind_param("i",$user_id);
    $stmt->execute();

    header("Location: wishlist.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Wishlist Page</title>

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

<section class="heading">
    <h3>My wishlist</h3>
</section>

<section class="wishlist">
    <h3 class="title">products added</h3>

    <div class="box-container">
        <?php
            $grand_total = 0;

            $stmt = $conn->prepare("SELECT * FROM wishlist WHERE user_id=?");
            $stmt->bind_param("i",$user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){

            while($fetch = $result->fetch_assoc()){
        ?>

        <form action="" method="POST" class="box">
            <a href="wishlist.php?delete=<?php echo $fetch['id']; ?>"
            class="fas fa-times"
            onclick="return confirm('delete this item?');"></a>

            <a href="view_page.php?pid=<?php echo $fetch['pid']; ?>"
            class="fas fa-eye"></a>

            <img src="uploaded_img/<?php echo htmlspecialchars($fetch['image']); ?>"
            class="image">

            <div class="name">
            <?php echo htmlspecialchars($fetch['name']); ?>
            </div>

            <div class="price">
            $<?php echo htmlspecialchars($fetch['price']); ?>
            </div>

            <input type="hidden" name="product_id"
            value="<?php echo $fetch['pid']; ?>">

            <input type="hidden" name="product_name"
            value="<?php echo htmlspecialchars($fetch['name']); ?>">

            <input type="hidden" name="product_price"
            value="<?php echo $fetch['price']; ?>">

            <input type="hidden" name="product_image"
            value="<?php echo htmlspecialchars($fetch['image']); ?>">

            <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
        </form>

        <?php
            $grand_total += $fetch['price']; }

            }else{

            echo '<p class="empty">Your wishlist is empty</p>';

            }
        ?>
    </div>

    <div class="wishlist-total">
        <p>Grand Total : <span>$<?php echo $grand_total; ?></span></p>

        <a href="shop.php" class="option-btn">Continue Shopping</a>

        <a href="wishlist.php?delete_all"
        class="delete-btn <?php echo ($grand_total>0)?'':'disabled'; ?>"
        onclick="return confirm('Delete all items?');">
        Delete All
        </a>
    </div>

</section>



<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>