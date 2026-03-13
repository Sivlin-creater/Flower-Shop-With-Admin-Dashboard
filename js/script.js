// ================= NAVBAR =================
const userBox = document.querySelector('.header .flex .account-box');
const navbar = document.querySelector('.header .flex .navbar');

const userBtn = document.querySelector('#user-btn');
const menuBtn = document.querySelector('#menu-btn');

if(userBtn){
    userBtn.onclick = () =>{
        userBox?.classList.toggle('active');
        navbar?.classList.remove('active');
    }
}

if(menuBtn){
    menuBtn.onclick = () =>{
        navbar?.classList.toggle('active');
        userBox?.classList.remove('active');
    }
}

window.onscroll = () =>{
    userBox?.classList.remove('active');
    navbar?.classList.remove('active');
}


// ================= AUTO REMOVE MESSAGES =================
setTimeout(() => {

   const messages = document.querySelectorAll('.message');

   messages.forEach(msg => {
      msg.style.transition = "opacity 0.5s";
      msg.style.opacity = "0";

      setTimeout(()=>{
         msg.remove();
      },500);
   });

},3000);


// ================= MAIN FUNCTIONS =================
document.addEventListener('DOMContentLoaded', () => {

    // ================= SHOW MESSAGE =================
    const showMessage = (msg, type='error') => {

        const div = document.createElement('div');

        div.className = `message ${type}`;

        div.innerHTML =
        `
        <span>${msg}</span>
        <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        `;

        document.body.prepend(div);

        setTimeout(()=>{
            div.remove();
        },4000);

    }


    // ================= HEADER COUNTS =================
    function updateWishlistCount(){

        const wishlistSpan = document.querySelector('a[href="wishlist.php"] span');

        if(wishlistSpan){

            let count = parseInt(wishlistSpan.textContent.replace(/[()]/g,'')) || 0;

            wishlistSpan.textContent = `(${count + 1})`;

        }

    }

    function updateCartCount(){

        const cartSpan = document.querySelector('a[href="cart.php"] span');

        if(cartSpan){

            let count = parseInt(cartSpan.textContent.replace(/[()]/g,'')) || 0;

            cartSpan.textContent = `(${count + 1})`;

        }

    }


    // ================= CLICK EVENTS (WORKS AFTER SEARCH) =================
    document.addEventListener('click', function(e){

        const btnWishlist = e.target.closest('.add-wishlist');
        const btnCart = e.target.closest('.add-cart');


        // ===== ADD TO WISHLIST =====
        if(btnWishlist){

            const productId = btnWishlist.dataset.id;

            fetch('ajax_handler.php',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`action=add_to_wishlist&product_id=${productId}`
            })
            .then(res=>res.json())
            .then(data=>{

                showMessage(data.message, data.status === 'success'?'success':'error');

                if(data.status === 'success'){
                    updateWishlistCount();
                }

            })
            .catch(()=>showMessage('Server error'));

        }


        // ===== ADD TO CART =====
        if(btnCart){

            const productId = btnCart.dataset.id;

            const qtyInput = btnCart.closest('.box').querySelector('.qty');

            const qty = qtyInput ? qtyInput.value : 1;

            fetch('ajax_handler.php',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`action=add_to_cart&product_id=${productId}&quantity=${qty}`
            })
            .then(res=>res.json())
            .then(data=>{

                showMessage(data.message, data.status === 'success' ? 'success':'error');

                if(data.status === 'success'){
                    updateCartCount();
                }

            })
            .catch(()=>showMessage('Server error'));

        }

    });


    // ================= QUANTITY VALIDATION =================
    document.addEventListener('change', function(e){

        if(e.target.classList.contains('qty')){

            let value = parseInt(e.target.value);

            if(isNaN(value) || value < 1) e.target.value = 1;

            if(value > 99) e.target.value = 99;

        }

    });


});


// ================= SEARCH (LIVE SEARCH) =================
const searchInput = document.querySelector('#search-input');
const productsContainer = document.querySelector('.products .box-container');

if(searchInput && productsContainer){

    searchInput.addEventListener('input', function(){

        const query = this.value;

        const formData = new FormData();
        formData.append('search_query', query);

        fetch('shop.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(data => {

            productsContainer.innerHTML = data;

        })
        .catch(err => console.error(err));

    });

}