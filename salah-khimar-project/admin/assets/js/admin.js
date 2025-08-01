document.addEventListener("DOMContentLoaded", () => {
  // Initialize admin dashboard
  initializeDashboard()

  // Load orders on page load
  loadOrders()

  // Set up event listeners
  setupEventListeners()
})

function initializeDashboard() {
  // Update dashboard stats
  updateDashboardStats()
}

function setupEventListeners() {
  // Refresh button
  const refreshBtn = document.getElementById("refresh-btn")
  if (refreshBtn) {
    refreshBtn.addEventListener("click", loadOrders)
  }

  // Export button
  const exportBtn = document.getElementById("export-btn")
  if (exportBtn) {
    exportBtn.addEventListener("click", exportOrders)
  }

  // Modal close events
  const modal = document.getElementById("order-modal")
  const closeBtn = modal?.querySelector(".close")
  const closeModalBtn = modal?.querySelector(".close-modal")

  if (closeBtn) {
    closeBtn.addEventListener("click", closeModal)
  }

  if (closeModalBtn) {
    closeModalBtn.addEventListener("click", closeModal)
  }

  // Print order button
  const printBtn = document.getElementById("print-order")
  if (printBtn) {
    printBtn.addEventListener("click", printOrder)
  }

  // Close modal when clicking outside
  if (modal) {
    modal.addEventListener("click", (e) => {
      if (e.target === modal) {
        closeModal()
      }
    })
  }
}

async function loadOrders() {
  const tbody = document.getElementById("orders-tbody")
  if (!tbody) return

  // Show loading
  tbody.innerHTML = '<tr><td colspan="10" class="loading"><i class="fas fa-spinner fa-spin"></i> লোড হচ্ছে...</td></tr>'

  try {
    const response = await fetch("../backend/fetch-orders.php")
    const result = await response.json()

    if (result.success) {
      displayOrders(result.data)
      updateDashboardStats(result.data)
    } else {
      tbody.innerHTML = '<tr><td colspan="10" class="loading">অর্ডার লোড করতে সমস্যা হয়েছে।</td></tr>'
    }
  } catch (error) {
    console.error("Error loading orders:", error)
    tbody.innerHTML = '<tr><td colspan="10" class="loading">নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।</td></tr>'
  }
}

function displayOrders(orders) {
  const tbody = document.getElementById("orders-tbody")
  if (!tbody) return

  if (orders.length === 0) {
    tbody.innerHTML = '<tr><td colspan="10" class="loading">কোন অর্ডার পাওয়া যায়নি।</td></tr>'
    return
  }

  tbody.innerHTML = orders
    .map(
      (order) => `
        <tr>
            <td><strong>${order.order_id}</strong></td>
            <td>${escapeHtml(order.name)}</td>
            <td>${escapeHtml(order.phone)}</td>
            <td>${escapeHtml(order.address.substring(0, 30))}${order.address.length > 30 ? "..." : ""}</td>
            <td>${escapeHtml(order.product)}</td>
            <td>${order.quantity}</td>
            <td>${getColorName(order.color)}</td>
            <td><strong>${(order.quantity * 1290).toLocaleString()} টাকা</strong></td>
            <td>${formatDate(order.created_at)}</td>
            <td>
                <button class="btn btn-primary btn-sm" onclick="viewOrder('${order.id}')">
                    <i class="fas fa-eye"></i> দেখুন
                </button>
            </td>
        </tr>
    `,
    )
    .join("")
}

function updateDashboardStats(orders = null) {
  if (!orders) return

  const totalOrders = orders.length
  const today = new Date().toDateString()
  const todayOrders = orders.filter((order) => new Date(order.created_at).toDateString() === today).length

  const totalRevenue = orders.reduce((sum, order) => sum + order.quantity * 1290, 0)

  // Update DOM elements
  const totalOrdersEl = document.getElementById("total-orders")
  const todayOrdersEl = document.getElementById("today-orders")
  const totalRevenueEl = document.getElementById("total-revenue")

  if (totalOrdersEl) totalOrdersEl.textContent = totalOrders.toLocaleString()
  if (todayOrdersEl) todayOrdersEl.textContent = todayOrders.toLocaleString()
  if (totalRevenueEl) totalRevenueEl.textContent = totalRevenue.toLocaleString() + " টাকা"
}

async function viewOrder(orderId) {
  try {
    const response = await fetch(`../backend/get-order.php?id=${orderId}`)
    const result = await response.json()

    if (result.success) {
      showOrderModal(result.data)
    } else {
      alert("অর্ডার লোড করতে সমস্যা হয়েছে।")
    }
  } catch (error) {
    console.error("Error loading order:", error)
    alert("নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।")
  }
}

function showOrderModal(order) {
  const modal = document.getElementById("order-modal")
  const modalBody = document.getElementById("modal-body")

  if (!modal || !modalBody) return

  const totalPrice = order.quantity * 1290

  modalBody.innerHTML = `
        <div class="order-detail-item">
            <span class="order-detail-label">অর্ডার নং:</span>
            <span class="order-detail-value">${order.order_id}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">নাম:</span>
            <span class="order-detail-value">${escapeHtml(order.name)}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">মোবাইল:</span>
            <span class="order-detail-value">${escapeHtml(order.phone)}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">ঠিকানা:</span>
            <span class="order-detail-value">${escapeHtml(order.address)}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">পণ্য:</span>
            <span class="order-detail-value">${escapeHtml(order.product)}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">পরিমাণ:</span>
            <span class="order-detail-value">${order.quantity} টি</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">রং:</span>
            <span class="order-detail-value">${getColorName(order.color)}</span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">মোট মূল্য:</span>
            <span class="order-detail-value"><strong>${totalPrice.toLocaleString()} টাকা</strong></span>
        </div>
        <div class="order-detail-item">
            <span class="order-detail-label">অর্ডারের তারিখ:</span>
            <span class="order-detail-value">${formatDate(order.created_at)}</span>
        </div>
    `

  // Store order data for printing
  modal.dataset.orderData = JSON.stringify(order)

  modal.style.display = "block"
}

function closeModal() {
  const modal = document.getElementById("order-modal")
  if (modal) {
    modal.style.display = "none"
  }
}

function printOrder() {
  const modal = document.getElementById("order-modal")
  if (!modal || !modal.dataset.orderData) return

  const order = JSON.parse(modal.dataset.orderData)
  const totalPrice = order.quantity * 1290

  const printWindow = window.open("", "_blank")
  printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="bn">
        <head>
            <meta charset="UTF-8">
            <title>অর্ডার ইনভয়েস - ${order.order_id}</title>
            <style>
                body { font-family: 'Arial', sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; }
                .order-details { margin-bottom: 20px; }
                .detail-row { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee; }
                .label { font-weight: bold; }
                .total { font-size: 18px; font-weight: bold; color: #70254F; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>সালাহ লং খিমার</h1>
                <h2>অর্ডার ইনভয়েস</h2>
                <p>অর্ডার নং: ${order.order_id}</p>
            </div>
            <div class="order-details">
                <div class="detail-row">
                    <span class="label">নাম:</span>
                    <span>${escapeHtml(order.name)}</span>
                </div>
                <div class="detail-row">
                    <span class="label">মোবাইল:</span>
                    <span>${escapeHtml(order.phone)}</span>
                </div>
                <div class="detail-row">
                    <span class="label">ঠিকানা:</span>
                    <span>${escapeHtml(order.address)}</span>
                </div>
                <div class="detail-row">
                    <span class="label">পণ্য:</span>
                    <span>${escapeHtml(order.product)}</span>
                </div>
                <div class="detail-row">
                    <span class="label">পরিমাণ:</span>
                    <span>${order.quantity} টি</span>
                </div>
                <div class="detail-row">
                    <span class="label">রং:</span>
                    <span>${getColorName(order.color)}</span>
                </div>
                <div class="detail-row total">
                    <span class="label">মোট মূল্য:</span>
                    <span>${totalPrice.toLocaleString()} টাকা</span>
                </div>
                <div class="detail-row">
                    <span class="label">অর্ডারের তারিখ:</span>
                    <span>${formatDate(order.created_at)}</span>
                </div>
            </div>
            <div style="margin-top: 30px; text-align: center;">
                <p>ধন্যবাদ আপনার অর্ডারের জন্য!</p>
                <p>যোগাযোগ: +880 1705 546 770</p>
            </div>
        </body>
        </html>
    `)

  printWindow.document.close()
  printWindow.print()
}

async function exportOrders() {
  try {
    const response = await fetch("../backend/export-orders.php")
    const blob = await response.blob()

    const url = window.URL.createObjectURL(blob)
    const a = document.createElement("a")
    a.href = url
    a.download = `orders_${new Date().toISOString().split("T")[0]}.csv`
    document.body.appendChild(a)
    a.click()
    document.body.removeChild(a)
    window.URL.revokeObjectURL(url)
  } catch (error) {
    console.error("Error exporting orders:", error)
    alert("এক্সপোর্ট করতে সমস্যা হয়েছে।")
  }
}

// Utility functions
function escapeHtml(text) {
  const div = document.createElement("div")
  div.textContent = text
  return div.innerHTML
}

function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString("bn-BD", {
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  })
}

function getColorName(colorValue) {
  const colors = {
    black: "কালো",
    navy: "নেভি ব্লু",
    gray: "ধূসর",
    brown: "বাদামী",
  }
  return colors[colorValue] || colorValue
}
