<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">Flower</a>

        <nav class="navbar">
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Show these when user is logged in -->
                    <li><a href="orders.php">My Orders</a></li>
                    
                <?php else: ?>
                    <!-- Show these when user is NOT logged in -->
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- Search icon  -->
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>

            <div class="search-container">
                <div id="search-btn" class="fas fa-search"></div> <div class="search-box">
                    <form action="shop.php" method="GET">
                        <input type="text" id="search-input" name="search" placeholder="Search products..." autocomplete="off" required>
                        <button type="submit" class="search-submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            <?php if(isset($_SESSION['user_id'])): 
                // Only show wishlist and cart counts if user is logged in
                $select_wishlist_count = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
                $wishlist_num_rows = mysqli_num_rows($select_wishlist_count);
                
                $select_cart_count = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
                $cart_num_rows = mysqli_num_rows($select_cart_count);
            ?>

                <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?php echo $wishlist_num_rows; ?>)</span></a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?php echo $cart_num_rows; ?>)</span></a>

                <div class="user-icon-container">
                    <div id="user-btn" class="fas fa-user"></div>

                    <div class="account-box">
                        <p>Welcome, <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></p>
                        <p>Email: <span><?php echo htmlspecialchars($_SESSION['user_email']); ?></span></p>
                        <a href="profile.php" class="option-btn">My Profile</a>
                        <a href="logout.php" class="delete-btn">Logout</a>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Show login/register icons when not logged in -->
                <a href="login.php" class="fas fa-sign-in-alt" title="Login"></a>
                <a href="register.php" class="fas fa-user-plus" title="Register"></a>
            <?php endif; ?>
        </div>

    </div>

</header>

<script>
let searchBtn = document.querySelector('#search-btn');
let searchBox = document.querySelector('.search-box');

searchBtn.onclick = () => {
   searchBox.classList.toggle('active');
};

// Optional: Hide search box when scrolling
window.onscroll = () => {
   searchBox.classList.remove('active');
};

function updateWishlistCount(){
    const wishlistSpan = document.querySelector('a[href="wishlist.php"] span');
    if(wishlistSpan){
        let count = parseInt(wishlistSpan.textContent.replace(/[()]/g,'')) || 0;
        wishlistSpan.textContent = `(${count+1})`;
    }
}

function updateCartCount(){
    const cartSpan = document.querySelector('a[href="cart.php"] span');
    if(cartSpan){
        let count = parseInt(cartSpan.textContent.replace(/[()]/g,'')) || 0;
        cartSpan.textContent = `(${count+1})`;
    }
}
</script>