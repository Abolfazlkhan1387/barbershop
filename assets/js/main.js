(function () {
  'use strict';

  // Utilities
  function formatPrice(value) {
    try { return Number(value).toLocaleString('fa-IR'); } catch { return value; }
  }

  // State
  const CART_KEY = 'beauty_store_cart';
  let cart = loadCart();

  function loadCart() {
    try {
      const raw = localStorage.getItem(CART_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      console.warn('Cannot load cart from localStorage', e);
      return [];
    }
  }
  function saveCart() {
    try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch {}
  }

  function getCartCount() {
    return cart.reduce((sum, item) => sum + item.quantity, 0);
  }
  function getCartTotal() {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  }

  // DOM references
  const productGrid = document.getElementById('productGrid');
  const cartButton = document.getElementById('cartButton');
  const cartCountEl = document.getElementById('cartCount');
  const miniCart = document.getElementById('miniCart');
  const miniCartBody = document.getElementById('miniCartBody');
  const miniCartTotal = document.getElementById('miniCartTotal');
  const closeCartBtn = document.getElementById('closeCart');
  const checkoutBtn = document.getElementById('checkoutBtn');
  const navToggle = document.getElementById('navToggle');
  const navMenu = document.getElementById('navMenu');
  const searchInput = document.getElementById('searchInput');
  const searchResults = document.getElementById('searchResults');
  const fadeItems = document.querySelectorAll('.fade-item');
  const fadeBgs = document.querySelectorAll('.fade-bg');
  const productModal = document.getElementById('productModal');
  const productModalClose = document.getElementById('productModalClose');
  const loginModal = document.getElementById('loginModal');
  const loginModalClose = document.getElementById('loginModalClose');

  const TITLE_MAP_KEY = 'beauty_store_title_map_v1';

  function loadTitleMap() {
    try {
      const raw = localStorage.getItem(TITLE_MAP_KEY);
      return raw ? JSON.parse(raw) : { fa: {}, en: {} };
    } catch {
      return { fa: {}, en: {} };
    }
  }
  function saveTitleMap(map) {
    try { localStorage.setItem(TITLE_MAP_KEY, JSON.stringify(map)); } catch {}
  }
  function updateTitleMapFromDOM() {
    const map = loadTitleMap();
    const lang = (window.siteLang && window.siteLang.startsWith('fa')) ? 'fa' : 'en';
    document.querySelectorAll('.product-card').forEach((card) => {
      const id = card.querySelector('.add-to-cart')?.getAttribute('data-id');
      const title = card.querySelector('h3')?.textContent?.trim();
      if (id && title) { map[lang][id] = title; }
    });
    saveTitleMap(map);
  }
  function getTitleFromMap(productId) {
    const map = loadTitleMap();
    const lang = (window.siteLang && window.siteLang.startsWith('fa')) ? 'fa' : 'en';
    return (map[lang] && map[lang][productId]) ? map[lang][productId] : null;
  }

  // Call once on load to capture titles present on the page
  updateTitleMapFromDOM();

  // Do NOT clear localStorage on load; keep user's cart persistent

  // Localize product title by reading current page DOM (h3 text) or map
  function getLocalizedTitleById(productId, fallbackTitle) {
    try {
      const btn = document.querySelector(`.add-to-cart[data-id="${productId}"]`);
      if (btn) {
        const card = btn.closest('.product-card');
        const title = card?.querySelector('h3')?.textContent?.trim();
        if (title) return title;
      }
      const mapped = getTitleFromMap(productId);
      if (mapped) return mapped;
    } catch {}
    return fallbackTitle;
  }

  // Mini cart rendering
  function renderMiniCart() {
    cartCountEl.textContent = String(getCartCount());
    miniCartTotal.textContent = formatPrice(getCartTotal());

    if (cart.length === 0) {
      const emptyText = (window.siteLang && window.siteLang.startsWith('fa')) ? 'سبد خرید خالی است.' : 'Your cart is empty.';
      miniCartBody.innerHTML = `<div class="cart-empty"><p>${emptyText}</p></div>`;
      return;
    }

    miniCartBody.innerHTML = '';
    cart.forEach((item) => {
      const row = document.createElement('div');
      row.className = 'mini-item';
      const currency = (window.siteLang && window.siteLang.startsWith('fa')) ? 'تومان' : 'Toman';
      const removeLabel = (window.siteLang && window.siteLang.startsWith('fa')) ? 'حذف' : 'Remove';
      const displayTitle = getLocalizedTitleById(item.id, item.title);
      
      row.innerHTML = `
        <div class="item-info">
          <div class="item-title">${displayTitle}</div>
          <div class="item-price">${formatPrice(item.price)} ${currency}</div>
        </div>
        <div class="item-controls">
          <div class="qty">
            <button class="qty-btn" data-action="dec" data-id="${item.id}">-</button>
            <span class="qty-value">${item.quantity}</span>
            <button class="qty-btn" data-action="inc" data-id="${item.id}">+</button>
          </div>
          <button class="remove-btn" aria-label="${removeLabel}" data-action="remove" data-id="${item.id}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
              <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
            </svg>
          </button>
        </div>
      `;
      miniCartBody.appendChild(row);
    });
  }

  function openMiniCart() {
    miniCart.hidden = false;
  }
  function closeMiniCart() {
    miniCart.hidden = true;
  }

  // Cart actions
  function addToCart(product) {
    const existing = cart.find((i) => i.id === product.id);
    if (existing) {
      existing.quantity += 1;
    } else {
      cart.push({ id: product.id, title: product.title, price: product.price, quantity: 1 });
    }
    saveCart();
    renderMiniCart();
  }

  function changeQuantity(id, delta) {
    const idx = cart.findIndex((i) => i.id === id);
    if (idx === -1) return;
    cart[idx].quantity += delta;
    if (cart[idx].quantity <= 0) cart.splice(idx, 1);
    saveCart();
    renderMiniCart();
  }

  function removeFromCart(id) {
    cart = cart.filter((i) => i.id !== id);
    saveCart();
    renderMiniCart();
  }

  // Product modal functions
  function openProductModal(product) {
    if (!productModal) return;
    
    const modalTitle = productModal.querySelector('.product-modal-title');
    const modalImage = productModal.querySelector('.product-detail-image img');
    const modalProductTitle = productModal.querySelector('.product-detail-info h3');
    const modalPrice = productModal.querySelector('.product-detail-price');
    const modalDescription = productModal.querySelector('.product-detail-description');
    const quantityInput = productModal.querySelector('.qty-input');
    const orderForm = productModal.querySelector('#orderForm');
    
    if (modalTitle) modalTitle.textContent = product.title;
    if (modalProductTitle) modalProductTitle.textContent = product.title;
    if (modalPrice) modalPrice.textContent = formatPrice(product.price) + ' تومان';
    if (modalDescription) modalDescription.textContent = product.description || 'محصول با کیفیت بالا و مناسب برای استفاده روزانه';
    if (quantityInput) quantityInput.value = '1';
    
    // Set product data for form submission
    if (orderForm) {
      orderForm.setAttribute('data-product-id', product.id);
      orderForm.setAttribute('data-product-title', product.title);
      orderForm.setAttribute('data-product-price', product.price);
    }
    
    productModal.hidden = false;
    document.body.style.overflow = 'hidden';
    
    // Update order summary
    updateOrderSummary();
  }

  function closeProductModal() {
    if (!productModal) return;
    productModal.hidden = true;
    document.body.style.overflow = '';
  }

  function updateOrderSummary() {
    const quantityInput = productModal.querySelector('.qty-input');
    const productPrice = productModal.querySelector('#orderForm')?.getAttribute('data-product-price');
    const unitPriceEl = productModal.querySelector('.unit-price');
    const totalPriceEl = productModal.querySelector('.total-price');
    const quantityDisplayEl = productModal.querySelector('.quantity-display');
    
    if (!quantityInput || !productPrice) return;
    
    const quantity = parseInt(quantityInput.value) || 1;
    const unitPrice = parseInt(productPrice);
    const total = unitPrice * quantity;
    
    if (unitPriceEl) unitPriceEl.textContent = formatPrice(unitPrice) + ' تومان';
    if (totalPriceEl) totalPriceEl.textContent = formatPrice(total) + ' تومان';
    if (quantityDisplayEl) quantityDisplayEl.textContent = quantity;
  }

  // Event bindings
  document.addEventListener('click', function (e) {
    const target = e.target;
    if (!(target instanceof HTMLElement)) return;

    if (target.matches('.add-to-cart')) {
      const card = target.closest('.product-card');
      if (!card) return;
      
      // Check if user is logged in
      if (!isUserLoggedIn()) {
        showLoginModal();
        return;
      }
      
      // If user is logged in, show product modal for ordering
      const id = target.getAttribute('data-id') || Math.random().toString(36).slice(2);
      // Use the translated h3 text content
      const title = card.querySelector('h3')?.textContent?.trim() || 'محصول';
      const price = Number(card.getAttribute('data-price') || '0');
      const description = card.getAttribute('data-description') || 'محصول با کیفیت بالا و مناسب برای استفاده روزانه';
      openProductModal({ id, title, price, description });
    }

    // Removed generic .product-card click to avoid unexpected navigations

    if (target.matches('#cartButton')) {
      openMiniCart();
    }
    if (target.matches('#closeCart')) {
      closeMiniCart();
    }
    if (target.matches('.qty-btn')) {
      const id = target.getAttribute('data-id');
      const action = target.getAttribute('data-action');
      if (!id || !action) return;
      changeQuantity(id, action === 'inc' ? 1 : -1);
    }
    if (target.matches('[data-action="remove"]')) {
      const id = target.getAttribute('data-id');
      if (id) removeFromCart(id);
    }
    if (target.matches('#checkoutBtn')) {
      processOrder();
    }
    if (target.matches('#navToggle')) {
      const open = navMenu.classList.toggle('open');
      target.setAttribute('aria-expanded', String(open));
    }

    // Product modal events
    if (target.matches('#productModalClose') || target.matches('.product-modal')) {
      closeProductModal();
    }
    if (target.matches('.product-modal-content')) {
      e.stopPropagation(); // Prevent modal close when clicking inside
    }
    
    // Login modal events - prevent interference with main event listener
    if (target.matches('#loginModalClose') || target.matches('.login-modal')) {
      // Let the dedicated login modal event listener handle this
      return;
    }
    if (target.matches('.login-modal-content')) {
      e.stopPropagation(); // Prevent modal close when clicking inside
    }
    if (target.matches('.qty-btn-modal')) {
      const input = productModal.querySelector('.qty-input');
      if (!input) return;
      const action = target.getAttribute('data-action');
      let value = parseInt(input.value) || 1;
      if (action === 'inc') value++;
      else if (action === 'dec' && value > 1) value--;
      input.value = value;
      updateOrderSummary();
    }
    if (target.matches('.qty-input')) {
      const input = target;
      input.addEventListener('input', updateOrderSummary);
    }
    // Submit handling moved to a dedicated submit listener below
  });

  // Search filter
  function collectProductsForSearch() {
    const items = [];
    document.querySelectorAll('.product-card').forEach((card) => {
      // Always use the h3 text content as it's already translated
      const title = card.querySelector('h3')?.textContent?.trim() || '';
      const price = Number(card.getAttribute('data-price') || '0');
      const id = card.querySelector('.add-to-cart')?.getAttribute('data-id') || title;
      if (title) items.push({ id, title, price });
    });
    return items;
  }

  function renderSearchResults(query) {
    if (!searchResults) return;
    const q = query.trim();
    if (!q) { searchResults.classList.remove('open'); searchResults.innerHTML=''; return; }
    const all = collectProductsForSearch();
    const matched = all.filter((p) => p.title.toLowerCase().includes(q.toLowerCase()));
    if (matched.length === 0) {
      searchResults.innerHTML = '<div class="no-results">پیدا نشد</div>';
      searchResults.classList.add('open');
      return;
    }
    searchResults.innerHTML = matched.map((p) => `
      <div class="result-item" role="option" data-id="${p.id}">
        <div class="result-title">${p.title}</div>
        <div class="result-price">${formatPrice(p.price)} تومان</div>
      </div>
    `).join('');
    searchResults.classList.add('open');
  }

  if (searchInput) {
    searchInput.addEventListener('input', function () { renderSearchResults(this.value); });
    document.addEventListener('click', function (e) {
      const t = e.target;
      if (!(t instanceof HTMLElement)) return;
      if (t.closest('.search')) return; // keep open when clicking inside search
      if (searchResults) { searchResults.classList.remove('open'); }
    });
    if (searchResults) {
      searchResults.addEventListener('click', function (e) {
        const item = (e.target instanceof HTMLElement) ? e.target.closest('.result-item') : null;
        if (!item) return;
        const id = item.getAttribute('data-id');
        const product = collectProductsForSearch().find((p) => p.id === id);
        if (product) { addToCart(product); openMiniCart(); }
        searchResults.classList.remove('open');
      });
    }

    // Enter key selects the first result
    searchInput.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter') return;
      e.preventDefault();
      const query = this.value || '';
      // Ensure results are rendered
      renderSearchResults(query);
      if (!searchResults) return;
      const first = searchResults.querySelector('.result-item');
      if (first) {
        const id = first.getAttribute('data-id');
        const product = collectProductsForSearch().find((p) => p.id === id);
        if (product) { addToCart(product); openMiniCart(); }
        searchResults.classList.remove('open');
      } else {
        // keep the "no results" row visible
        searchResults.classList.add('open');
      }
    });
  }

  // Scroll-triggered fade-in/out (IntersectionObserver)
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      const el = entry.target;
      if (entry.isIntersecting) {
        el.classList.add('visible');
      } else {
        el.classList.remove('visible');
      }
    });
  }, { threshold: 0.15 });

  fadeItems.forEach((el) => observer.observe(el));
  fadeBgs.forEach((el) => observer.observe(el));

  // Contact form validation (basic)
  const contactForm = document.getElementById('contactForm');
  const formNote = document.getElementById('formNote');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(contactForm);
      const name = String(formData.get('name') || '').trim();
      const email = String(formData.get('email') || '').trim();
      const message = String(formData.get('message') || '').trim();
      if (!name || !email || !message || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        formNote.textContent = 'لطفاً همه فیلدها را به‌درستی پر کنید.';
        formNote.style.color = '#f59e0b';
        return;
      }
      formNote.textContent = 'پیام شما با موفقیت ثبت شد. ممنون از شما!';
      formNote.style.color = '#22c55e';
      contactForm.reset();
    });
  }

  // User dropdown
  document.addEventListener('click', function(e) {
    const t = e.target;
    if (!(t instanceof HTMLElement)) return;
    
    // Handle user dropdown
    const userDropdown = t.closest('.user-dropdown');
    const userAvatar = document.getElementById('userAvatar');
    const userDropdownMenu = document.getElementById('userDropdownMenu');
    const anyUserOpen = document.querySelector('.user-dropdown-menu.open');
    
    if (t.closest('#userAvatar') || t.closest('.user-avatar')) {
      if (userDropdownMenu) {
        const isOpen = userDropdownMenu.classList.toggle('open');
        if (userAvatar) userAvatar.setAttribute('aria-expanded', String(isOpen));
      }
      if (anyUserOpen && anyUserOpen !== userDropdownMenu) { 
        anyUserOpen.classList.remove('open');
        const btn = anyUserOpen.closest('.user-dropdown')?.querySelector('.user-avatar');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
      return;
    }
    
    // Close user dropdown when clicking outside
    if (anyUserOpen && !t.closest('.user-dropdown')) {
      anyUserOpen.classList.remove('open');
      const btn = anyUserOpen.closest('.user-dropdown')?.querySelector('.user-avatar');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    }
  });

  // Language dropdown
  document.addEventListener('click', function(e) {
    const t = e.target;
    if (!(t instanceof HTMLElement)) return;
    const li = t.closest('.lang-dropdown');
    const anyOpen = document.querySelector('.lang-dropdown.open');
    if (t.closest('.lang-toggle')) {
      if (li) {
        const isOpen = li.classList.toggle('open');
        const btn = li.querySelector('.lang-toggle');
        if (btn) btn.setAttribute('aria-expanded', String(isOpen));
      }
      if (anyOpen && anyOpen !== li) { anyOpen.classList.remove('open'); }
      return;
    }
    if (anyOpen && !t.closest('.lang-dropdown')) {
      anyOpen.classList.remove('open');
      const btn = anyOpen.querySelector('.lang-toggle');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    }
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      // Close language dropdown
      const anyLangOpen = document.querySelector('.lang-dropdown.open');
      if (anyLangOpen) {
        anyLangOpen.classList.remove('open');
        const btn = anyLangOpen.querySelector('.lang-toggle');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
      
      // Close user dropdown
      const anyUserOpen = document.querySelector('.user-dropdown-menu.open');
      if (anyUserOpen) {
        anyUserOpen.classList.remove('open');
        const btn = anyUserOpen.closest('.user-dropdown')?.querySelector('.user-avatar');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    }
  });

  // Profile page functionality
  function resetPasswordForm() {
    const form = document.getElementById('passwordForm');
    if (form) {
      form.reset();
    }
  }

  // Password confirmation validation
  function validatePasswordForm() {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    
    if (newPassword && confirmPassword) {
      if (newPassword.value !== confirmPassword.value) {
        confirmPassword.setCustomValidity('رمزهای عبور مطابقت ندارند');
      } else {
        confirmPassword.setCustomValidity('');
      }
    }
  }

  // Delete account confirmation
  function confirmDeleteAccount() {
    const confirmMessage = (window.siteLang && window.siteLang.startsWith('fa')) 
      ? 'آیا مطمئن هستید که می‌خواهید حساب کاربری خود را حذف کنید؟ این عمل غیرقابل بازگشت است!'
      : 'Are you sure you want to delete your account? This action is irreversible!';
    
    return confirm(confirmMessage);
  }

  // Process order function
  function processOrder() {
    if (cart.length === 0) {
      showEmptyCartModal();
      return;
    }

    // Check if user is logged in
    if (!isUserLoggedIn()) {
      showLoginModal();
      return;
    }

    // Show order form modal
    showOrderForm();
  }

  // Show empty cart modal
  function showEmptyCartModal() {
    // Create empty cart modal if it doesn't exist
    let emptyCartModal = document.getElementById('emptyCartModal');
    if (!emptyCartModal) {
      emptyCartModal = document.createElement('div');
      emptyCartModal.id = 'emptyCartModal';
      emptyCartModal.className = 'empty-cart-modal';
      emptyCartModal.innerHTML = `
        <div class="empty-cart-modal-content">
          <div class="empty-cart-icon">🛒</div>
          <h3>سبد خرید خالی است</h3>
          <p>برای ادامه فرایند خرید، ابتدا محصولاتی به سبد خرید خود اضافه کنید.</p>
          <div class="empty-cart-actions">
            <button class="button primary" id="goToHomeBtn">بازگشت به خانه</button>
            <button class="button secondary" id="closeEmptyCartBtn">بستن</button>
          </div>
        </div>
      `;
      document.body.appendChild(emptyCartModal);
    }

    // Add event listeners to buttons
    const goToHomeBtn = emptyCartModal.querySelector('#goToHomeBtn');
    const closeEmptyCartBtn = emptyCartModal.querySelector('#closeEmptyCartBtn');
    
    if (goToHomeBtn) {
      goToHomeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        goToHome();
      });
    }
    
    if (closeEmptyCartBtn) {
      closeEmptyCartBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        closeEmptyCartModal();
      });
    }

    // Show modal
    emptyCartModal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  // Close empty cart modal
  function closeEmptyCartModal() {
    const emptyCartModal = document.getElementById('emptyCartModal');
    if (emptyCartModal) {
      emptyCartModal.hidden = true;
      document.body.style.overflow = '';
    }
  }

  // Go to home page
  function goToHome() {
    closeEmptyCartModal();
    window.location.href = 'index.php';
  }

  // Show order form modal
  function showOrderForm() {
    // Create order form modal if it doesn't exist
    let orderModal = document.getElementById('orderModal');
    if (!orderModal) {
      orderModal = document.createElement('div');
      orderModal.id = 'orderModal';
      orderModal.className = 'order-modal';
      orderModal.innerHTML = `
        <div class="order-modal-content">
          <div class="order-modal-header">
            <h3>تکمیل سفارش</h3>
            <button id="orderModalClose" class="order-modal-close">✕</button>
          </div>
          <div class="order-modal-body">
            <form id="orderFormModal">
              <div class="form-group">
                <label for="customer_name">نام و نام خانوادگی *</label>
                <input type="text" id="customer_name" name="customer_name" required>
              </div>
              <div class="form-group">
                <label for="customer_phone">شماره تماس *</label>
                <input type="tel" id="customer_phone" name="customer_phone" required>
              </div>
              <div class="form-group">
                <label for="customer_address">آدرس *</label>
                <textarea id="customer_address" name="customer_address" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label for="notes">یادداشت (اختیاری)</label>
                <textarea id="notes" name="notes" rows="2"></textarea>
              </div>
              <div class="order-summary">
                <h4>خلاصه سفارش</h4>
                <div id="orderSummaryItems"></div>
                <div class="order-total">
                  <strong>جمع کل: <span id="orderTotal">0</span> تومان</strong>
                </div>
              </div>
              <div class="form-actions">
                <button type="button" class="button secondary" onclick="closeOrderModal()">انصراف</button>
                <button type="submit" class="button primary">تایید سفارش</button>
              </div>
            </form>
          </div>
        </div>
      `;
      document.body.appendChild(orderModal);
    }

    // Populate order summary
    populateOrderSummary();
    
    // Show modal
    orderModal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  // Populate order summary
  function populateOrderSummary() {
    const summaryContainer = document.getElementById('orderSummaryItems');
    if (!summaryContainer) return;

    let html = '';
    cart.forEach(item => {
      html += `
        <div class="order-item">
          <span class="item-name">${item.title}</span>
          <span class="item-quantity">${item.quantity} عدد</span>
          <span class="item-price">${formatPrice(item.price * item.quantity)} تومان</span>
        </div>
      `;
    });
    
    summaryContainer.innerHTML = html;
    document.getElementById('orderTotal').textContent = formatPrice(getCartTotal());
  }

  // Close order modal
  function closeOrderModal() {
    const orderModal = document.getElementById('orderModal');
    if (orderModal) {
      orderModal.hidden = true;
      document.body.style.overflow = '';
    }
  }

  // Submit order form
  function submitOrderForm(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const orderData = {
      customer_name: formData.get('customer_name'),
      customer_phone: formData.get('customer_phone'),
      customer_address: formData.get('customer_address'),
      notes: formData.get('notes'),
      cart_data: JSON.stringify(cart)
    };

    // Send order to server
    fetch('process_order.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: new URLSearchParams(orderData)
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        // Clear cart
        cart = [];
        saveCart();
        renderMiniCart();
        closeOrderModal();
        closeMiniCart();
      } else {
        alert('خطا: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('خطا در ارسال سفارش. لطفاً دوباره تلاش کنید.');
    });
  }

  // Add event listeners for profile page
  document.addEventListener('DOMContentLoaded', function() {
    const newPasswordInput = document.getElementById('new_password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    if (newPasswordInput && confirmPasswordInput) {
      newPasswordInput.addEventListener('input', validatePasswordForm);
      confirmPasswordInput.addEventListener('input', validatePasswordForm);
    }
  });

  // Add event listeners for order modal
  document.addEventListener('click', function(e) {
    if (e.target && e.target.id === 'orderModalClose') {
      closeOrderModal();
    }
    
    if (e.target && e.target.id === 'orderModal') {
      closeOrderModal();
    }

    // Empty cart modal events
    if (e.target && e.target.id === 'emptyCartModal') {
      closeEmptyCartModal();
    }

    // Empty cart modal button events
    if (e.target && e.target.id === 'goToHomeBtn') {
      goToHome();
    }

    if (e.target && e.target.id === 'closeEmptyCartBtn') {
      closeEmptyCartModal();
    }
  });

  // Add event listener for order form submission
  document.addEventListener('submit', function(e) {
    if (e.target && e.target.id === 'orderFormModal') {
      submitOrderForm(e);
    }
  });

  // Initial render
  renderMiniCart();

  // Check if user is logged in (simple check - in real app this would be server-side)
  function isUserLoggedIn() {
    // Check if user-menu exists (indicates logged in user)
    // If auth-buttons exist, user is not logged in
    return document.querySelector('.user-menu') !== null;
  }

  // Show login required modal
  function showLoginModal() {
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
      loginModal.hidden = false;
      loginModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
  }

  // Hide login required modal
  function hideLoginModal() {
    const loginModal = document.getElementById('loginModal');
    if (loginModal) {
      loginModal.hidden = true;
      loginModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
  }

  // Login modal event listeners - separate from main event listener
  document.addEventListener('click', function(e) {
    // Close login modal when clicking the close button
    if (e.target && e.target.id === 'loginModalClose') {
      e.preventDefault();
      e.stopPropagation();
      hideLoginModal();
      return;
    }
    
    // Close login modal when clicking the back to home button
    if (e.target && e.target.closest('.login-modal-actions .button')) {
      // Let the link work normally (navigate to home page)
      // The modal will be closed when the page changes
      return;
    }
    
    // Close login modal when clicking outside
    if (e.target && e.target.id === 'loginModal') {
      e.preventDefault();
      e.stopPropagation();
      hideLoginModal();
      return;
    }
  });
  
  // Additional event listener specifically for login modal close button
  document.addEventListener('DOMContentLoaded', function() {
    const loginModalCloseBtn = document.getElementById('loginModalClose');
    if (loginModalCloseBtn) {
      loginModalCloseBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        hideLoginModal();
      });
    }
  });

  // Close login modal with Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      const loginModal = document.getElementById('loginModal');
      if (loginModal && !loginModal.hidden) {
        hideLoginModal();
      }
    }
  });

  // Proper submit listener for order form
  (function attachOrderFormHandler() {
    const form = document.getElementById('orderForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      
      // Check if user is logged in
      if (!isUserLoggedIn()) {
        closeProductModal();
        showLoginModal();
        return;
      }
      
      const productId = form.getAttribute('data-product-id');
      const productTitle = form.getAttribute('data-product-title');
      const productPrice = parseInt(form.getAttribute('data-product-price'));
      const quantity = parseInt(form.querySelector('.qty-input')?.value || '1') || 1;
      if (!productId) return;
      for (let i = 0; i < quantity; i++) {
        addToCart({ id: productId, title: productTitle || 'محصول', price: productPrice || 0 });
      }
      alert(`محصول "${productTitle}" به تعداد ${quantity} عدد به سبد خرید اضافه شد.`);
      closeProductModal();
      openMiniCart();
    });
  })();
})();


