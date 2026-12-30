document.addEventListener('DOMContentLoaded', function() {

    const searchToggle = document.getElementById('searchToggle');
    const navSearch = document.getElementById('navSearch');

    //for quatntity button
    const decreaseBtn = document.getElementById("decreaseQty");
    const increaseBtn = document.getElementById("increaseQty");
    const quantityText = document.getElementById("quantity");

    //for size selection
    const shoeSize = document.getElementById("shoeSize");

    
    // Add to Cart and Buy Now
const addToCartBtn = document.getElementById("addToCartBtn");

const cartQuantity = document.getElementById("cartQuantity");
const cartSize = document.getElementById("cartSize");

const buyNowQuantity = document.getElementById("buyNowQuantity");
const buyNowSize = document.getElementById("buyNowSize");

const buyNowForm = document.getElementById("buyNowForm");


    //product search
    const searchInput = document.getElementById("search-bar");
    const searchBtn = document.getElementById("searchBtn");

    // Product sorting
     const sortSelect = document.getElementById("sortSelect");

     //cart search bar
     const cartSearchInput = document.getElementById("cartSearchInput");
     const cartSearchBtn = document.getElementById("cartSearchBtn");
     

     const cartItems = document.querySelectorAll(".cart-item");


function searchCart() {

    const searchValue = cartSearchInput.value.toLowerCase().trim();

    cartItems.forEach(function(item) {

        const productName = item.querySelector("h3").textContent.toLowerCase();

        if (productName.includes(searchValue)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }

    });

}


if (cartSearchBtn) {
    cartSearchBtn.addEventListener("click", searchCart);
}

if (cartSearchInput) {
    cartSearchInput.addEventListener("input", searchCart);
}

    const shoeCards = document.querySelectorAll(
    ".men-shoe, .women-shoe, .kids-shoe"
    );

    if (searchToggle && navSearch) {
        searchToggle.addEventListener('click', function() {
            navSearch.classList.toggle('active');
        });
    }






    //product search
function searchShoes() {
    const searchValue = searchInput.value.toLowerCase().trim();

    shoeCards.forEach(function(card) {
        const shoeName = card.querySelector("p").textContent.toLowerCase();

        if(shoeName.includes(searchValue)){
            card.style.display = "";
        } else {
             card.style.display = "none";
        }
    });
}

//product magnfying icon
if (searchBtn) {
    searchBtn.addEventListener("click", searchShoes);
}

if (searchInput) {
    searchInput.addEventListener("input", searchShoes);
}





// NAME AND PRICE SORTING

if (sortSelect) {

    sortSelect.addEventListener("change", function() {

        const sections = document.querySelectorAll(
            ".men-section, .women-section, .kids-section"
        );

        sections.forEach(function(section) {

            const cards = Array.from(
                section.querySelectorAll(
                    ".men-shoe, .women-shoe, .kids-shoe"
                )
            );

            cards.sort(function(a, b) {

                const nameA = a.querySelector(".MenParah").textContent.trim().toLowerCase();
                const nameB = b.querySelector(".MenParah").textContent.trim().toLowerCase();

                const priceA = Number(a.querySelector(".shoe-price").dataset.price);
                const priceB = Number(b.querySelector(".shoe-price").dataset.price);

                if (sortSelect.value === "name-asc") {
                    return nameA.localeCompare(nameB);
                }

                if (sortSelect.value === "name-desc") {
                    return nameB.localeCompare(nameA);
                }

                if (sortSelect.value === "price-asc") {
                    return priceA - priceB;
                }

                if (sortSelect.value === "price-desc") {
                    return priceB - priceA;
                }

                return 0;

            });

            cards.forEach(function(card) {
                section.appendChild(card);
            });

        });

    });

}







function updatePurchaseDetails() {

    const quantity = quantityText.textContent;
    const size = shoeSize.value;

    // Add to Cart values
    if (cartQuantity) cartQuantity.value = quantity;
    if (cartSize) cartSize.value = size;

    // Buy Now values
    if (buyNowQuantity) buyNowQuantity.value = quantity;
    if (buyNowSize) buyNowSize.value = size;
}


if (increaseBtn && quantityText) {
    increaseBtn.addEventListener("click", function() {

        let quantity = Number(quantityText.textContent);
        quantity++;

        quantityText.textContent = quantity;

        updatePurchaseDetails();
    });
}


if (decreaseBtn && quantityText) {
    decreaseBtn.addEventListener("click", function() {

        let quantity = Number(quantityText.textContent);

        if (quantity > 1) {
            quantity--;
            quantityText.textContent = quantity;
        }

        updatePurchaseDetails();
    });
}


if (shoeSize) {
    shoeSize.addEventListener("change", updatePurchaseDetails);
}


if (buyNowForm) {
    buyNowForm.addEventListener("submit", function(event) {

        if (shoeSize.value === "") {
            event.preventDefault();
            alert("Please select a shoe size!");
            return;
        }

        updatePurchaseDetails();
    });
}


if (addToCartBtn) {
    addToCartBtn.addEventListener("click", function(event) {

        if (shoeSize.value === "") {
            event.preventDefault();
            alert("Please select a shoe size!");
            return;
        }

        updatePurchaseDetails();
    });
}



const navSearchInput = document.getElementById("navSearchInput");

if (navSearchInput) {

    navSearchInput.addEventListener("input", function () {

        const searchValue = navSearchInput.value.toLowerCase().trim();

        const shoes = document.querySelectorAll(".men-shoe, .women-shoe");

        shoes.forEach(function(shoe) {

            const shoeName = shoe.querySelector(".MenParah").textContent.toLowerCase();

            if (shoeName.includes(searchValue)) {
                shoe.style.display = "";
            } else {
                shoe.style.display = "none";
            }

        });

    });

}






});



// logout popup

function confirmLogout() {
    const popup = document.getElementById('logoutPopup');

    if (popup) {
        popup.style.display = 'block';
    }
}

function closeLogout() {
    const popup = document.getElementById('logoutPopup');

    if (popup) {
        popup.style.display = 'none';
    }
}
