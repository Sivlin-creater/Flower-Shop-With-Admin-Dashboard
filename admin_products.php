<?php

include 'dbconnection/config.php';
session_start();

if(!isset($_SESSION['admin_id'])){
   header('location:login.php');
   exit();
}

$admin_id = $_SESSION['admin_id'];
$message = [];

// ================ Function ===================

function cleanInput($conn,$data){
   return mysqli_real_escape_string($conn,trim($data));
}

function productExists($conn,$name){
   $query = mysqli_query($conn,"SELECT id FROM products WHERE name='$name'");
   return mysqli_num_rows($query) > 0;
}

function uploadImage($file){

   $image_name = time().'_'.$file['name'];
   $image_tmp = $file['tmp_name'];
   $image_size = $file['size'];

   $folder = 'uploaded_img/'.$image_name;

   if($image_size > 2000000){
      return ['error' => 'Image too large (max 2MB)'];
   }

   move_uploaded_file($image_tmp,$folder);

   return ['success'=>$image_name];
}

// ================= Add Product =================

if(isset($_POST['add_product'])){

   $name = cleanInput($conn,$_POST['name']);
   $price = cleanInput($conn,$_POST['price']);
   $details = cleanInput($conn,$_POST['details']);

   if(productExists($conn,$name)){
      $message[] = "Product already exists!";
   }
   else{

      $upload = uploadImage($_FILES['image']);

      if(isset($upload['error'])){
         $message[] = $upload['error'];
      }
      else{

         $image = $upload['success'];

         $insert = mysqli_query($conn,"INSERT INTO products(name,details,price,image)
         VALUES('$name','$details','$price','$image')");

         if($insert){
            $message[] = "Product added successfully!";
         }else{
            $message[] = "Database error!";
         }

      }
   }
}

// ================= UPDATE PRODUCT =================

if(isset($_POST['update_product'])){

   $update_id = $_POST['update_p_id'];

   $name = mysqli_real_escape_string($conn,$_POST['name']);
   $price = mysqli_real_escape_string($conn,$_POST['price']);
   $details = mysqli_real_escape_string($conn,$_POST['details']);

   mysqli_query($conn,"UPDATE products SET 
   name='$name',
   price='$price',
   details='$details'
   WHERE id='$update_id'");

   $image = time().'_'.$_FILES['image']['name'];
   $image_tmp = $_FILES['image']['tmp_name'];
   $image_size = $_FILES['image']['size'];

   if(!empty($image)){

      if($image_size > 5000000){
         $message[] = "Image too large!";
      }else{

         $old_image = $_POST['update_p_image'];

         mysqli_query($conn,"UPDATE products SET image='$image' WHERE id='$update_id'");

         move_uploaded_file($image_tmp,"uploaded_img/".$image);

         if(!empty($old_image) && file_exists("uploaded_img/".$old_image)){
            unlink("uploaded_img/".$old_image);
         }

         $message[] = "Image updated!";
      }
   }

   $message[] = "Product updated successfully!";

   //Redirect to clear update form
   header("Location: admin_products.php");
   exit();
}

// ================== Delete Product ===================

if(isset($_GET['delete'])){

   $delete_id = intval($_GET['delete']);

   $select = mysqli_query($conn,"SELECT image FROM products WHERE id='$delete_id'");
   $fetch = mysqli_fetch_assoc($select);

   if($fetch){
      $image_path = "uploaded_img/".$fetch['image'];

      if(file_exists($image_path)){
         unlink($image_path);
      }
   }

   mysqli_query($conn,"DELETE FROM products WHERE id='$delete_id'");
   mysqli_query($conn,"DELETE FROM wishlist WHERE pid='$delete_id'");
   mysqli_query($conn,"DELETE FROM cart WHERE pid='$delete_id'");

   header("Location: admin_products.php");
   exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Products</title>

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php @include 'admin_header.php'; ?>

<?php
if(!empty($message) && is_array($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>

<div class="products-layout">
   <!-- =========== Add Products ============ -->
   <section class="add-products">
      <form action="" method="POST" enctype="multipart/form-data">
         <h3>Add New Product</h3>

         <div class="form-grid">
            <input type="text" class="box" required placeholder="enter product name" name="name">
            <input type="number" min="0" class="box" required placeholder="enter product price" name="price">
            <textarea name="details" class="box" required placeholder="enter product details"></textarea>
            <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">
         </div>

         <input type="submit" value="add product" name="add_product" class="btn">
      </form>

      <?php
      $update_id = '';
      $name = '';
      $price = '';
      $details = '';
      $image = '';

      if(isset($_GET['update'])){
      $update_id = $_GET['update'];

      $select = mysqli_query($conn,"SELECT * FROM products WHERE id='$update_id'");
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);

         $name = $fetch['name'];
         $price = $fetch['price'];
         $details = $fetch['details'];
         $image = $fetch['image'];
      }
   }
   ?>

      <!-- =========== Update Product =========== -->

      <form action="" method="POST" enctype="multipart/form-data" class="update-form">
         <h3>Update Product</h3>

         <?php if($image != ''){ ?>
         <img src="uploaded_img/<?php echo $image; ?>" class="image">
         <?php } ?>

         <input type="hidden" name="update_p_id" value="<?php echo $update_id; ?>">
         <input type="hidden" name="update_p_image" value="<?php echo $image; ?>">
         <input type="text" name="name" value="<?php echo $name; ?>" class="box" placeholder="Product name">
         <input type="number" name="price" value="<?php echo $price; ?>" class="box" placeholder="Product price">
         <textarea name="details" class="box"><?php echo $details; ?></textarea>
         <input type="file" name="image" class="box">
         <input type="submit" name="update_product" value="Update Product" class="btn">
      </form>
   </section>
   


   <section class="show-products">
      <div class="box-container">

      <?php
      $select_products = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
      if(mysqli_num_rows($select_products) > 0){

         while($product = mysqli_fetch_assoc($select_products)){
      ?>

      <div class="box">
         <div class="price">$<?php echo $product['price']; ?></div>
         <img src="uploaded_img/<?php echo $product['image']; ?>" class="image">
         <div class="name"><?php echo $product['name']; ?></div>
         <div class="details"><?php echo $product['details']; ?></div>

         <div class="product-actions">
            <a href="admin_products.php?update=<?php echo $product['id']; ?>" class="option-btn">
            Update
            </a>
            <a href="admin_products.php?delete=<?php echo $product['id']; ?>"
            class="delete-btn"
            onclick="return confirm('Delete this product?');">Delete</a>
         </div>

      </div>

      <?php
         }
      }else{
         echo '<p class="empty">No products added yet!</p>';
      }
      ?>

      </div>

   </section>
</div>


<script src="js/admin_script.js"></script>
</body>
</html>