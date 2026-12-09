let cart = [];

function addToCart(item) {
    cart.push(item);
    renderCart();
}

function renderCart() {
    const cartEl = document.getElementById("cartItems");
    cartEl.innerHTML = "";

    cart.forEach((item, index) => {
        const li = document.createElement("li");
        li.textContent = `${index + 1}. ${item}`;
        cartEl.appendChild(li);
    });
}





