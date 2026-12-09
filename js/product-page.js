const productStatus = document.getElementById("product-status");
const productDetails = document.getElementById("product-details");
const productImage = document.getElementById("product-image");
const productName = document.getElementById("product-name");
const productPrice = document.getElementById("product-price");
const productDescription = document.getElementById("product-description");
const addToCartForm = document.getElementById("add-to-cart-form");
const cartProductId = document.getElementById("cart-product-id");

async function loadProduct() {
  const productId = new URLSearchParams(window.location.search).get("product_id");

  if (!productId || !/^\d+$/.test(productId) || Number(productId) < 1) {
    productStatus.textContent = "A valid product was not specified.";
    return;
  }

  try {
    const response = await fetch(
      `backend/get-product.php?product_id=${encodeURIComponent(productId)}`
    );
    const product = await response.json();

    if (!response.ok) {
      throw new Error(product.error || "Unable to retrieve this product.");
    }

    productImage.src = product.image_url;
    productImage.alt = product.name;
    productName.textContent = product.name;
    productPrice.textContent = new Intl.NumberFormat("en-US", {
      style: "currency",
      currency: "USD",
    }).format(Number(product.price));
    productDescription.textContent = product.description || "";
    cartProductId.value = product.product_id;

    productDetails.hidden = false;
    addToCartForm.hidden = false;
    productStatus.hidden = true;
    document.title = `Olde-Catalog - ${product.name}`;
  } catch (error) {
    console.error("Product load error:", error);
    productStatus.textContent = error.message || "Unable to retrieve this product.";
  }
}

loadProduct();
