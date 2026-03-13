// ==================== ADMIN SCRIPT ====================

document.addEventListener('DOMContentLoaded', () => {

    // ======= NAVBAR & USER BOX =======
    const navbar = document.querySelector('.header .flex .navbar');
    const userBox = document.querySelector('.header .flex .account-box');

    const menuBtn = document.querySelector('#menu-btn');
    const userBtn = document.querySelector('#user-btn');

    if(menuBtn){
        menuBtn.onclick = () => {
            navbar.classList.toggle('active');
            userBox?.classList.remove('active');
        };
    }

    if(userBtn){
        userBtn.onclick = () => {
            userBox?.classList.toggle('active');
            navbar?.classList.remove('active');
        };
    }

    window.onscroll = () => {
        navbar?.classList.remove('active');
        userBox?.classList.remove('active');
    };

    // ======= AUTO-HIDE MESSAGES =======
    setTimeout(() => {
        const messages = document.querySelectorAll('.message');
        messages.forEach(msg => {
            msg.style.transition = "opacity 0.5s";
            msg.style.opacity = "0";
            setTimeout(() => { msg.remove(); }, 500);
        });
    }, 3000);


    // ======= PRODUCT UPDATE MODAL =======
    const productModal = document.getElementById("updateModal");
    const productCloseBtn = document.querySelector(".close-modal");
    const editButtons = document.querySelectorAll(".edit-btn");

    if(productModal){
        editButtons.forEach(button => {
            button.addEventListener("click", function(){
                productModal.style.display = "flex";
                document.getElementById("update_p_id").value = this.dataset.id;
                document.getElementById("update_name").value = this.dataset.name;
                document.getElementById("update_price").value = this.dataset.price;
                document.getElementById("update_details").value = this.dataset.details;
                document.getElementById("update_p_image").value = this.dataset.image;
                document.getElementById("modal-image").src = "uploaded_img/" + this.dataset.image;
            });
        });

        if(productCloseBtn){
            productCloseBtn.onclick = () => productModal.style.display = "none";
        }

        window.addEventListener('click', e => {
            if(e.target === productModal) productModal.style.display = "none";
        });
    }

    // ======= USER UPDATE MODAL =======
    const userModal = document.getElementById('update-modal');
    if(userModal){
        const userCloseBtn = userModal.querySelector('.close-btn');
        const updateBtns = document.querySelectorAll('.update-btn');

        updateBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                userModal.style.display = 'flex';
                document.getElementById('modal-user-id').value = btn.dataset.id;
                document.getElementById('modal-user-name').value = btn.dataset.name;
                document.getElementById('modal-user-email').value = btn.dataset.email;
                document.getElementById('modal-user-type').value = btn.dataset.type;
            });
        });

        if(userCloseBtn){
            userCloseBtn.addEventListener('click', () => userModal.style.display = 'none');
        }

        window.addEventListener('click', e => {
            if(e.target === userModal) userModal.style.display = 'none';
        });
    }

});