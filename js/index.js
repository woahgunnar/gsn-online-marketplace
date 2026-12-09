const results = document.getElementById("results");
const resultsMessage = document.getElementById("results-message");

async function loadRandomProducts() {
  try {
    const response = await fetch("backend/search.php?search=");

    if (!response.ok) {
      throw new Error("Failed to retrieve products.");
    }

    const products = await response.text();

    if (products.trim() === "") {
      resultsMessage.textContent = "No products are available right now.";
      return;
    }

    results.innerHTML = products;
    resultsMessage.textContent = "";
  } catch (error) {
    console.error("Product load error:", error);
    resultsMessage.textContent = "Unable to retrieve products.";
  }
}

loadRandomProducts();
