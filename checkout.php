<?php

include 'dbconnection/config.php';
session_start();

if(!isset($_SESSION['user_id'])){
   header('location:login.php');
   exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['order'])){

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $number = mysqli_real_escape_string($conn, trim($_POST['number']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $method = mysqli_real_escape_string($conn, trim($_POST['method']));

    $flat = mysqli_real_escape_string($conn, trim($_POST['flat']));
    $street = mysqli_real_escape_string($conn, trim($_POST['street']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $state = mysqli_real_escape_string($conn, trim($_POST['state']));
    $country = mysqli_real_escape_string($conn, trim($_POST['country']));
    $pin_code = mysqli_real_escape_string($conn, trim($_POST['pin_code']));

    $address = "Flat: $flat, Street: $street, City: $city, State: $state, Country: $country - $pin_code";

    $placed_on = date('d-M-Y');

    $cart_total = 0;
    $cart_products = [];

    $cart_query = mysqli_query($conn,"SELECT * FROM cart WHERE user_id='$user_id'");

    if(mysqli_num_rows($cart_query) > 0){
        while($cart_item = mysqli_fetch_assoc($cart_query)){
            $cart_products[] = $cart_item['name']." (".$cart_item['quantity'].")";
            $sub_total = $cart_item['price'] * $cart_item['quantity'];
            $cart_total += $sub_total;
            }
    }

    $total_products = implode(', ', $cart_products);

    $order_query = mysqli_query($conn,
    "SELECT * FROM orders 
    WHERE name='$name'
    AND number='$number'
    AND email='$email'
    AND method='$method'
    AND address='$address'
    AND total_products='$total_products'
    AND total_price='$cart_total'");

    if($cart_total == 0){

        $message[] = 'Your cart is empty!';

    }elseif(mysqli_num_rows($order_query) > 0){

        $message[] = 'Order already placed!';

    }else{

        mysqli_query($conn,
        "INSERT INTO orders(user_id,name,number,email,method,address,total_products,total_price,placed_on)
        VALUES('$user_id','$name','$number','$email','$method','$address','$total_products','$cart_total','$placed_on')");

        mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");

        $message[] = 'Order placed successfully!';

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>checkout</title>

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
    <h3>checkout order</h3>
</section>

<!-- ================ Display Order ============ -->
<section class="display-order">
    <h3>Your Cart Items</h3>
    <?php
    $grand_total = 0;
    $number = 1;

    $select_cart = mysqli_query($conn,"SELECT * FROM cart WHERE user_id = '$user_id'");

    if(mysqli_num_rows($select_cart) > 0){
        echo '<table class="cart-table">';
        echo '<tr>
                <th>#</th>
                <th>Image</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
              </tr>';

        while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $sub_total = $fetch_cart['price'] * $fetch_cart['quantity'];
            $grand_total += $sub_total;
        ?>
            <tr>
                <td><?php echo $number++; ?></td>
                <td>
                    <?php if($fetch_cart['image'] != ''): ?>
                        <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="<?php echo $fetch_cart['name']; ?>" style="width:60px; height:60px; object-fit:cover;">
                    <?php else: ?>
                        <span>No Image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $fetch_cart['name']; ?></td>
                <td>$<?php echo $fetch_cart['price']; ?></td>
                <td><?php echo $fetch_cart['quantity']; ?></td>
                <td>$<?php echo $sub_total; ?></td>
            </tr>
    <?php
        }
        echo '</table>';
    }else{
        echo '<p class="empty" style="text-align:center; font-size:1.8rem;">Your cart is empty</p>';
    }
    ?>
    <div class="grand-total">
        <strong>Grand Total :</strong> <span>$<?php echo $grand_total; ?></span>
    </div>
</section>

<!-- ============ Check Out Form =============== -->
<section class="checkout">
    <form method="POST">
        <h3>Place Your Order</h3>
        <div class="flex">

            <div class="inputBox">
                <span>Your Name :</span>
                <input type="text" name="name" required>
            </div>

            <div class="inputBox">
                <span>Phone Number :</span>
                <input type="tel" id="phone" name="number" required>
                <small id="phoneError"></small>
            </div>

            <div class="inputBox">
                <span>Email :</span>
                <input type="email" name="email" required>
            </div>

            <div class="inputBox">
                <span>Payment Method :</span>
                <select name="method">
                    <option value="cash on delivery">Cash on Delivery</option>
                    <option value="credit card">Credit Card</option>
                    <option value="paypal">Paypal</option>
                </select>
            </div>

            <div class="inputBox">
                <span>Country :</span>
                <select name="country" id="country">
                    <option value="Cambodia">Cambodia</option>
                    <option value="France">France</option>
                    <option value="Germany">Germany</option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="Japan">Japan</option>
                    <option value="United State">United State</option>
                    <option value="Vietnam">Vietnam</option>
                    <option value="Others">Others</option>
                </select>
            </div>

            <div class="inputBox">
                <span>House / Flat :</span>
                <input type="text" name="flat">
            </div>

            <div class="inputBox">
                <span>Street :</span>
                <input type="text" name="street">
            </div>

            <div class="inputBox">
                <span>City :</span>
                <input type="text" name="city">
            </div>

            <div class="inputBox">
                <span>State / Province :</span>
                <input type="text" name="state">                            
            </div>

            <div class="inputBox">
                <span>Postal Code :</span>
                <input type="text" name="pin_code">
            </div>

            </div>

        <input type="submit" name="order" value="Order Now" class="btn">

    </form>
</section>


<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>
<script>

    /* AUTO DETECT COUNTRY */

    window.onload = function(){

        let language = navigator.language;

        if(language.includes("km")){
            document.getElementById("country").value = "Cambodia";
        }

        if(language.includes("fr")){
            document.getElementById("country").value = "France";
        }

    }


    /* PHONE VALIDATION */

    document.getElementById("phone").addEventListener("input", function(){

    let country = document.getElementById("country").value;
    let phone = this.value;
    let error = document.getElementById("phoneError");

    let regex;

    if(country === "Cambodia"){
        regex = /^(0|\+855)[0-9]{8,9}$/;
    } else if(country === "France"){
        regex = /^(\+33|0)[1-9][0-9]{8}$/;
    } else if(country === "Germany"){
        regex = /^(\+49|0)[0-9]{10,11}$/;
    } else{
        regex = /^[0-9+\-\s]{6,20}$/;
    }

    if(!regex.test(phone)){
        error.innerText = "Invalid phone number for "+country;
        error.style.color="red";
    }else{
        error.innerText="";
    }
    });


    let country = document.getElementById("country").value;

    if(country === "Cambodia"){
        document.querySelector("[name='pin_code']").placeholder="Optional";
    }

</script>
</body>
</html>