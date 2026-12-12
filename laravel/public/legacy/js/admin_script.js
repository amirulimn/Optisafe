let navbar = document.querySelector('.header .navbar');
let accountBox = document.querySelector('.header .account-box');

// Toggle Menu (Navbar)
let menuBtn = document.querySelector('#menu-btn');
if(menuBtn){
   menuBtn.onclick = () =>{
      navbar.classList.toggle('active');
      accountBox.classList.remove('active');
   }
}

// Toggle User Account Box
let userBtn = document.querySelector('#user-btn');
if(userBtn){
   userBtn.onclick = () =>{
      accountBox.classList.toggle('active');
      navbar.classList.remove('active');
   }
}

// Close everything on scroll
window.onscroll = () =>{
   navbar.classList.remove('active');
   accountBox.classList.remove('active');
}

// Close Update Modal (Only runs if the button exists on the page)
let closeUpdateBtn = document.querySelector('#close-update');
if(closeUpdateBtn){
   closeUpdateBtn.onclick = () =>{
      document.querySelector('.edit-product-form').style.display = 'none';
      window.location.href = 'admin_products.php';
   }
}

// 1. Open the modal and set the delete link
// (Attached to window so inline HTML onclick="" can find it)
window.openDeleteModal = function(userId, userName) {
   const modal = document.getElementById('deleteModal');
   const confirmLink = document.getElementById('confirmDeleteLink');
   const nameSpan = document.getElementById('deleteUserName');

   if(modal && confirmLink && nameSpan) {
       // Set the link to the actual PHP delete URL
       confirmLink.href = 'admin_user.php?delete=' + userId;
       
       // Show the user's name for clarity
       nameSpan.textContent = userName;

       // Show Modal (using flex to center it)
       modal.style.display = 'flex';
   }
}

// 2. Close the modal
window.closeDeleteModal = function() {
   const modal = document.getElementById('deleteModal');
   if(modal) {
       modal.style.display = 'none';
   }
}

// 3. Close if clicked outside the white box
window.onclick = function(event) {
   const modal = document.getElementById('deleteModal');
   if (modal && event.target == modal) {
       modal.style.display = 'none';
   }
}