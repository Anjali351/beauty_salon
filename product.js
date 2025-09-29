// Product Data
const products = [
    { id: 1, name: "Loveli Whitening Facial", price: 30, img: " shop (2).png" },
    { id: 2, name: "Loveli Brightening Cream", price: 25, img: "shop (3).png" },
    { id: 3, name: "Loveli Exfoliating Scrub", price: 20, img: "shop (4).png" },
    { id: 4, name: "Loveli Exfoliating Scrub", price: 28, img: "shop (5).png" },
    { id: 5, name: "Loveli Exfoliating Scrub", price: 45, img: "shop (6).png" },
    { id: 6, name: "Loveli Exfoliating Scrub", price: 76, img: "shop (7).png" },
    { id: 7, name: "Loveli Exfoliating Scrub", price: 24, img: "shop (8).png" },
    { id: 8, name: "Loveli Exfoliating Scrub", price: 22, img: "shop (9).png" },
    // Add more products
];

// Wishlist & Cart
let favourite = [];
let cart = [];

// Load Products
const productList = document.getElementById("product-list");
products.forEach(product => {
    const slide = document.createElement("div");
    slide.className = "swiper-slide";
    slide.innerHTML = `
        <img src="${product.img}" alt="${product.name}">
        <h3>${product.name}</h3>
        <p>$${product.price}</p>
        <button onclick="addToCart(${product.id})">Add to Cart</button>
        <button onclick="addToFavourite(${product.id})">Add to Favourite</button>
    `;
    productList.appendChild(slide);
});

// Add to Cart
function addToCart(id) {
    const product = products.find(p => p.id === id);
    if (!cart.includes(product)) cart.push(product);
    updateCartCount();
}

// Add to Wishlist
function addToFavourite(id) {
    const product = products.find(p => p.id === id);
    if (!favourite.includes(product)) favourite.push(product);
    updateFavouriteCount();
}

// Update Counts
function updateCartCount() {
    document.getElementById("cart-count").textContent = cart.length;
}

function updateFavouriteCount() {
    document.getElementById("favourite-count").textContent = favourite.length;
}

// Display Cart Modal
const cartModal = document.getElementById("cart-modal");
document.getElementById("cart-btn").addEventListener("click", () => {
    cartModal.style.display = "flex";
    const cartItems = document.getElementById("cart-items");
    cartItems.innerHTML = cart.map(p => `<li>${p.name} - $${p.price}</li>`).join("");
});

// Close Modal
document.getElementById("close-cart").addEventListener("click", () => {
    cartModal.style.display = "none";
});
