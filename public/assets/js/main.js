// Main JavaScript file with common functionality

// Cart management
class Cart {
  constructor() {
    this.items = JSON.parse(localStorage.getItem("cart")) || [];
    this.updateCartCount();
  }

  addItem(itemId, name, price, quantity = 1) {
    const existingItem = this.items.find((item) => item.id === itemId);

    if (existingItem) {
      existingItem.quantity += quantity;
    } else {
      this.items.push({
        id: itemId,
        name: name,
        price: price,
        quantity: quantity,
      });
    }

    this.save();
    this.updateCartCount();
    this.showNotification(`${name} added to cart!`, "success");
  }

  removeItem(itemId) {
    this.items = this.items.filter((item) => item.id !== itemId);
    this.save();
    this.updateCartCount();
  }

  updateQuantity(itemId, quantity) {
    const item = this.items.find((item) => item.id === itemId);
    if (item) {
      item.quantity = quantity;
      if (item.quantity <= 0) {
        this.removeItem(itemId);
      } else {
        this.save();
      }
    }
  }

  getTotal() {
    return this.items.reduce(
      (total, item) => total + item.price * item.quantity,
      0
    );
  }

  getCount() {
    return this.items.reduce((count, item) => count + item.quantity, 0);
  }

  clear() {
    this.items = [];
    this.save();
    this.updateCartCount();
  }

  save() {
    localStorage.setItem("cart", JSON.stringify(this.items));
  }

  updateCartCount() {
    const count = this.getCount();
    const cartCountEl = document.getElementById("cart-count");
    if (cartCountEl) {
      cartCountEl.textContent = count;
      cartCountEl.classList.toggle("hidden", count === 0);
    }
  }

  showNotification(message, type = "info") {
    // Create notification element
    const notification = document.createElement("div");
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 animate-slide-down ${
      type === "success"
        ? "bg-green-500 text-white"
        : type === "error"
        ? "bg-red-500 text-white"
        : "bg-blue-500 text-white"
    }`;
    notification.textContent = message;

    // Add to DOM
    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
      notification.remove();
    }, 3000);
  }
}

// Initialize cart
const cart = new Cart();

// Add to cart buttons
document.addEventListener("DOMContentLoaded", function () {
  // Add to cart functionality
  document.querySelectorAll(".add-to-cart").forEach((button) => {
    button.addEventListener("click", function () {
      const itemId = this.dataset.itemId;
      const itemName = this.dataset.itemName;
      const itemPrice = parseFloat(this.dataset.itemPrice);

      cart.addItem(itemId, itemName, itemPrice);
    });
  });

  // Quantity controls
  document.querySelectorAll(".quantity-control").forEach((control) => {
    control.addEventListener("click", function () {
      const input = this.parentElement.querySelector(".quantity-input");
      const currentValue = parseInt(input.value);

      if (this.classList.contains("increase")) {
        input.value = currentValue + 1;
      } else if (this.classList.contains("decrease")) {
        if (currentValue > 1) {
          input.value = currentValue - 1;
        }
      }

      // Trigger change event
      input.dispatchEvent(new Event("change"));
    });
  });

  // Form validation
  const forms = document.querySelectorAll("form[data-validate]");
  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!validateForm(this)) {
        e.preventDefault();
      }
    });
  });

  // Mobile menu toggle
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }
});

// Form validation helper
function validateForm(form) {
  let isValid = true;
  const inputs = form.querySelectorAll(
    "input[required], select[required], textarea[required]"
  );

  inputs.forEach((input) => {
    // Clear previous errors
    const errorElement = input.nextElementSibling;
    if (errorElement && errorElement.classList.contains("text-red-600")) {
      errorElement.remove();
    }

    // Validate input
    if (!input.value.trim()) {
      isValid = false;
      showInputError(input, "This field is required");
    } else if (input.type === "email" && !isValidEmail(input.value)) {
      isValid = false;
      showInputError(input, "Please enter a valid email address");
    } else if (input.type === "tel" && !isValidPhone(input.value)) {
      isValid = false;
      showInputError(input, "Please enter a valid phone number");
    }
  });

  return isValid;
}

function showInputError(input, message) {
  const errorElement = document.createElement("p");
  errorElement.className = "mt-1 text-sm text-red-600";
  errorElement.textContent = message;

  // Insert after input
  input.classList.add("border-red-500");
  input.parentNode.insertBefore(errorElement, input.nextSibling);

  // Remove error on input
  input.addEventListener(
    "input",
    function () {
      this.classList.remove("border-red-500");
      if (errorElement.parentNode) {
        errorElement.remove();
      }
    },
    { once: true }
  );
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
  return /^[\d\s\-\+\(\)]{10,}$/.test(phone);
}

// AJAX helper
function ajaxRequest(url, method = "GET", data = null) {
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

    if (data && (method === "POST" || method === "PUT")) {
      xhr.setRequestHeader("Content-Type", "application/json");
      xhr.send(JSON.stringify(data));
    } else {
      xhr.send();
    }

    xhr.onload = function () {
      if (xhr.status >= 200 && xhr.status < 300) {
        try {
          const response = JSON.parse(xhr.responseText);
          resolve(response);
        } catch (e) {
          resolve(xhr.responseText);
        }
      } else {
        reject(new Error(`Request failed with status ${xhr.status}`));
      }
    };

    xhr.onerror = function () {
      reject(new Error("Network error"));
    };
  });
}

// Export for use in other files
window.Cart = Cart;
window.ajaxRequest = ajaxRequest;
