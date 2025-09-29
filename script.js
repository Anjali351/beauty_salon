// Initialize Home Swiper
var homeSwiper = new Swiper(".home-swiper", {
  // Optional parameters
  spaceBetween: 30,
  centeredSlides: true,
  // Uncomment to enable autoplay
  // autoplay: {
  //     delay: 4500,
  //     disableOnInteraction: false,
  // },
  navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
  },
});

// Initialize Shop Swiper
var shopSwiper = new Swiper(".shop-swiper", {
  slidesPerView: 1,
  spaceBetween: 10,
  breakpoints: {
      640: {
          slidesPerView: 2,
          spaceBetween: 20,
      },
      964: {
          slidesPerView: 4,
          spaceBetween: 40,
      },
      1200: {
          slidesPerView: 4,
          spaceBetween: 40,
      },
  },
});

// Initialize Testimonial Swiper
var testimonialSwiper = new Swiper(".testimonial-swiper", {
  spaceBetween: 30,
  centeredSlides: true,
  // Uncomment to enable autoplay
  // autoplay: {
  //     delay: 4500,
  //     disableOnInteraction: false,
  // },
  navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
  },
  pagination: {
      el: ".swiper-pagination",
      clickable: true,
  },
});

// Navigation Menu Toggle
const menuBtn = document.querySelector(".lnr-menu");
const navlist = document.querySelector(".navlist");

menuBtn.onclick = function () {
  menuBtn.classList.toggle("lnr-chevron-up");
  navlist.classList.toggle("active");
}

// Scroll Reveal Animation
const sr = ScrollReveal({
  distance: '60px',
  duration: 2500,
  delay: 400,
  reset: false,
});

// Define Elements to Reveal
sr.reveal('.about-container .left', { delay: 200, origin: 'left' });
sr.reveal('.services-container', { delay: 200, origin: 'top' });
sr.reveal('.experts-container', { delay: 200, origin: 'top' });
sr.reveal('.blog-container', { delay: 200, origin: 'left' });
sr.reveal('.contact-container .left', { delay: 200, origin: 'bottom' });
sr.reveal('.home-container .right', { delay: 200, origin: 'top' });
sr.reveal('.footer-container', { delay: 200, origin: 'top' });

 src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"
    
        var swiper = new Swiper(".home-swiper", {
            spaceBetween: 30,
            centeredSlides: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
 
        // Get elements
const wishlistIcon = document.getElementById('wishlist-icon');
const cartIcon = document.getElementById('cart-icon');

// Initialize wishlist and cart arrays
let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Function to add product to wishlist
function addToWishlist(product) {
    if (!wishlist.some(item => item.id === product.id)) {
        wishlist.push(product);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        updateIcons();
    } else {
        alert('Product already in wishlist!');
    }
}

// Function to add product to cart
function addToCart(product) {
    if (!cart.some(item => item.id === product.id)) {
        cart.push(product);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateIcons();
    } else {
        alert('Product already in cart!');
    }
}

// Update wishlist and cart icon counts
function updateIcons() {
    wishlistIcon.textContent = wishlist.length;
    cartIcon.textContent = cart.length;
}

// Event Listeners for add buttons
document.querySelectorAll('.lnr-heart').forEach((icon, index) => {
    icon.addEventListener('click', () => {
        const product = getProductData(index); // Replace with actual product data
        addToWishlist(product);
    });
});

document.querySelectorAll('.lnr-cart').forEach((icon, index) => {
    icon.addEventListener('click', () => {
        const product = getProductData(index); // Replace with actual product data
        addToCart(product);
    });
});

// Simulated function to retrieve product data
function getProductData(index) {
    // Replace this with your actual product data
    const products = [
      { id: 1, name: "Whitening Facial", price: 30, img: "shop (2).png" },
      { id: 2, name: "Brightening Cream", price: 25, img: "shop (3).png" },
      { id: 3, name: "Exfoliating Scrub", price: 20, img: "shop (4).png" },
      { id: 4, name: "Moisturizing Lotion", price: 22, img: "shop (5).png" },
      { id: 5, name: "Anti-Aging Serum", price: 35, img: "shop (6).png" },
      { id: 6, name: "Hydrating Gel", price: 28, img: "shop (7).png" },
      { id: 7, name: "Cleansing Oil", price: 15, img: "shop (8).png" },
      { id: 8, name: "Revitalizing Cream", price: 32, img: "shop (9).png" },
    ];
    return products[index];
}

// Bind click events for 'Pay Now' buttons

