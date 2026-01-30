/**
 * eCommerce JavaScript
 */

// DOM Ready
document.addEventListener("DOMContentLoaded", function () {
  initUserMenu();
  initAlerts();
  updateCartCount();
  initTheme();
});

/**
 * Initialize theme toggle
 */
function initTheme() {
  const themeToggle = document.getElementById("themeToggle");
  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      const currentTheme = document.documentElement.getAttribute("data-theme");
      const newTheme = currentTheme === "dark" ? "light" : "dark";

      document.documentElement.setAttribute("data-theme", newTheme);
      localStorage.setItem("theme", newTheme);
    });
  }
}

/**
 * Initialize user dropdown menu
 */
function initUserMenu() {
  const userMenu = document.querySelector(".user-menu");
  if (userMenu) {
    userMenu.addEventListener("click", function (e) {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        this.classList.toggle("active");
      }
    });
  }
}

/**
 * Auto-dismiss alerts after 5 seconds
 */
function initAlerts() {
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.opacity = "0";
      alert.style.transform = "translateY(-10px)";
      setTimeout(function () {
        alert.remove();
      }, 300);
    }, 5000);
  });
}

/**
 * Update cart count from API
 */
function updateCartCount() {
  fetch("/ecommerce/public/api/cart/count")
    .then((response) => response.json())
    .then((data) => {
      const countEl = document.getElementById("cartCount");
      if (countEl) {
        countEl.textContent = data.count || 0;
      }
    })
    .catch((err) => console.log("Cart count error:", err));
}

/**
 * Add to cart
 * @param {number} productId
 * @param {number} quantity
 */
function addToCart(productId, quantity = 1) {
  const token = document.querySelector('meta[name="csrf-token"]')?.content;

  fetch("/ecommerce/public/cart/add", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": token || "",
    },
    body: JSON.stringify({ product_id: productId, quantity: quantity }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        updateCartCount();
        showNotification("Product added to cart!", "success");
      } else {
        showNotification(data.error || "Error adding to cart", "error");
      }
    })
    .catch((err) => {
      console.error("Add to cart error:", err);
      showNotification("Error adding to cart", "error");
    });
}

/**
 * Show notification
 * @param {string} message
 * @param {string} type
 */
function showNotification(message, type = "info") {
  // Remove existing notifications
  document.querySelectorAll(".notification").forEach((n) => n.remove());

  const notification = document.createElement("div");
  notification.className = `notification notification-${type}`;
  notification.innerHTML = `
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;

  notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        background: ${type === "success" ? "#10b981" : type === "error" ? "#ef4444" : "#3b82f6"};
        color: white;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideIn 0.3s ease;
    `;

  document.body.appendChild(notification);

  // Close button
  notification
    .querySelector(".notification-close")
    .addEventListener("click", () => {
      notification.remove();
    });

  // Auto dismiss
  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease";
    setTimeout(() => notification.remove(), 300);
  }, 4000);
}

// Add animation keyframes
const style = document.createElement("style");
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    .notification-close {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }
`;
document.head.appendChild(style);

/**
 * Format price with currency
 * @param {number} price
 * @returns {string}
 */
function formatPrice(price) {
  return "RM " + parseFloat(price).toFixed(2);
}

/**
 * Confirm delete action
 * @param {string} message
 * @returns {boolean}
 */
function confirmDelete(message = "Are you sure you want to delete this?") {
  return confirm(message);
}
