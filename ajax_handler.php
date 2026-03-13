<?php
// ajax_handler.php
include 'dbconnection/config.php';
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please login first.']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Helper function
function showMessage($message, $type = 'error') {
    return '<div class="message '.($type==='success'?'success':'error').'">
                <span>'.htmlspecialchars($message).'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
            </div>';
}

if(isset($_POST['action']) && isset($_POST['product_id'])){
    $product_id = intval($_POST['product_id']);
    
    // Fetch product info
    $stmt_product = $conn->prepare("SELECT name, price, image FROM products WHERE id=?");
    $stmt_product->bind_param("i",$product_id);
    $stmt_product->execute();
    $res = $stmt_product->get_result();
    
    if($res->num_rows==0){
        echo json_encode(['status'=>'error','message'=>'Product does not exist.']);
        exit;
    }

    $product = $res->fetch_assoc();
    $name = $product['name'];
    $price = $product['price'];
    $image = $product['image'];

    if($_POST['action']=='add_to_wishlist'){
        $stmt_check = $conn->prepare("SELECT * FROM wishlist WHERE pid=? AND user_id=?");
        $stmt_check->bind_param("ii",$product_id,$user_id);
        $stmt_check->execute();
        $wishlist_result = $stmt_check->get_result();

        $stmt_check_cart = $conn->prepare("SELECT * FROM cart WHERE pid=? AND user_id=?");
        $stmt_check_cart->bind_param("ii",$product_id,$user_id);
        $stmt_check_cart->execute();
        $cart_result = $stmt_check_cart->get_result();

        if($wishlist_result->num_rows>0){
            echo json_encode(['status'=>'error','message'=>'Product already in wishlist.']);
        } elseif($cart_result->num_rows>0){
            echo json_encode(['status'=>'error','message'=>'Product already in cart.']);
        } else {
            $stmt_insert = $conn->prepare(
            "INSERT INTO wishlist(user_id,pid,name,price,image) VALUES(?,?,?,?,?)"
            );
            $stmt_insert->bind_param("iisss",
                $user_id,
                $product_id,
                $name,
                $price,
                $image
            );
            $stmt_insert->execute();
            echo json_encode(['status'=>'success','message'=>'Product added to wishlist!']);
        }
    }

    elseif($_POST['action']=='add_to_cart'){

        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        if($quantity <= 0) $quantity = 1;

        $stmt_check_cart = $conn->prepare("SELECT * FROM cart WHERE pid=? AND user_id=?");
        $stmt_check_cart->bind_param("ii",$product_id,$user_id);
        $stmt_check_cart->execute();
        $cart_result = $stmt_check_cart->get_result();

        if($cart_result->num_rows > 0){

            echo json_encode([
                'status'=>'error',
                'message'=>'Product already in cart.'
            ]);

        }else{

            // remove from wishlist
            $stmt_wishlist = $conn->prepare("DELETE FROM wishlist WHERE pid=? AND user_id=?");
            $stmt_wishlist->bind_param("ii",$product_id,$user_id);
            $stmt_wishlist->execute();

            $stmt_insert = $conn->prepare(
            "INSERT INTO cart(user_id,pid,name,price,quantity,image) VALUES(?,?,?,?,?,?)"
            );

            $stmt_insert->bind_param(
            "iisdis",
            $user_id,
            $product_id,
            $name,
            $price,
            $quantity,
            $image
            );

            $stmt_insert->execute();

            echo json_encode([
                'status'=>'success',
                'message'=>'Product added to cart!'
            ]);
        }
    }
} else {
    echo json_encode(['status'=>'error','message'=>'No product specified.']);
}