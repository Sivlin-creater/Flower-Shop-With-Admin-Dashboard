<?php
@include 'dbconnection/config.php';
session_start();

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
   exit();
}

$user_id = $_SESSION['user_id'];
                                                                                                                                                                                                                                                                                                                                            
$message = [];

// UPDATE PROFILE
if(isset($_POST['update_profile'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);

    mysqli_query($conn,"UPDATE users SET name='$name', email='$email' WHERE id='$user_id'");

    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn,"UPDATE users SET password='$password' WHERE id='$user_id'");
    }

    if(!empty($_FILES['profile_image']['name'])){
        $image = $_FILES['profile_image']['name'];
        $tmp_name = $_FILES['profile_image']['tmp_name'];
        move_uploaded_file($tmp_name,"uploaded_img/".$image);
        mysqli_query($conn,"UPDATE users SET profile_image='$image' WHERE id='$user_id'");
    }

    $message[] = "Profile updated successfully!";
}

// FETCH USER INFO
$user_query = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

// FETCH STATS
$order_query = mysqli_query($conn,"SELECT COUNT(*) as total_orders, SUM(total_price) as total_spent FROM orders WHERE user_id='$user_id'");
$order_data = mysqli_fetch_assoc($order_query);
$total_orders = $order_data['total_orders'] ?? 0;
$total_spent = $order_data['total_spent'] ?? 0;

$cart_query = mysqli_query($conn,"SELECT SUM(quantity) as total_cart_items FROM cart WHERE user_id='$user_id'");
$cart_data = mysqli_fetch_assoc($cart_query);
$total_cart_items = $cart_data['total_cart_items'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<!-- Free Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php @include 'header.php'; ?>

<div class="profile-dashboard">

<?php
if(!empty($message)){
    foreach($message as $msg){
        echo '<div class="message">
                <span>'.$msg.'</span>
                <span class="close-btn" onclick="this.parentElement.remove();">X</span>
              </div>';
    }
}
?>

<!-- PROFILE CARD WITH STATS -->
<div class="profile-card">
    <div class="profile-header">
        <img src="uploaded_img/<?php echo !empty($user['profile_image']) ? $user['profile_image'] : 'default.png'; ?>" alt="Profile Image">
        <div class="profile-info">
            <h2><?php echo $user['name']; ?></h2>
            <p><?php echo $user['email']; ?></p>

            <!-- STATS CARDS INSIDE PROFILE -->
            <div class="profile-stats">
                <div class="stat-card">
                    <h3><?php echo $total_orders; ?></h3>
                    <p>Total Orders</p>
                </div>
                <div class="stat-card">
                    <h3>$<?php echo $total_spent; ?></h3>
                    <p>Total Spent</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $total_cart_items; ?></h3>
                    <p>Items in Cart</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- EDIT PROFILE -->
<div class="profile-card">
    <h2>Edit Profile</h2>
    <form method="POST" enctype="multipart/form-data" class="edit-form">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>New Password</label>
        <input type="password" name="password" placeholder="Leave blank if not changing">

        <label>Upload Profile Photo</label>
        <input type="file" name="profile_image">

        <input type="submit" name="update_profile" value="Update Profile" class="btn">
    </form>
</div>

<!-- ORDER HISTORY -->
<div class="profile-card">
    <h2>Order History</h2>

    <?php
    $orders = mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");
    if(mysqli_num_rows($orders) > 0){
        echo '<div class="order-history-grid">';
        while($order = mysqli_fetch_assoc($orders)){
            $products = array_map('trim', explode(",", $order['total_products']));
            $statusClass = $order['payment_status']; // matches CSS classes: Pending, Completed, Cancelled, Processing
    ?>
        <div class="order">
            <div class="order-header">
                <p><b>Date:</b> <?php echo $order['placed_on']; ?></p>
                <p><b>Status:</b> 
                    <span class="order-status <?php echo $statusClass; ?>">
                        <?php echo $order['payment_status']; ?>
                    </span>
                </p>
            </div>

            <div class="order-body">
                <p class="order-address"><b>Address:</b><br>
                    <?php
                        // Convert commas to line breaks for multi-line address
                        echo str_replace(", ", ",<br>", $order['address']);
                    ?>
                </p>

                <p><b>Products:</b></p>
                <ul class="order-products">
                    <?php
                    $products = [];
                    if(!empty($order['total_products'])){
                        // make sure we always have an array
                        $products = array_map('trim', explode(",", $order['total_products']));
                    }
                    ?>
                    <ul class="order-products">
                        <?php foreach($products as $product){ ?>
                            <li><?php echo $product; ?></li>
                        <?php } ?>
                    </ul>

                <p class="total-price"><b>Total Price:</b> $<?php echo $order['total_price']; ?></p>
            </div>
        </div>
    <?php
        }
        echo '</div>'; // end grid
    } else {
        echo "<p>No orders yet.</p>";
    }
    ?>
</div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>