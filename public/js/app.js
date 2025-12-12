// Get CSRF token from meta tag
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

/**
 * Shopping Cart Page Functionality
 */
function initCartPage() {
  const csrf = getCsrfToken();
  const badge = document.getElementById('cart-count-badge');

  // Waits "wait" ms after user stops typing before calling "fn"
  function debounce(fn, wait) {
    let t;
    return function(...args) { clearTimeout(t); t = setTimeout(() => fn.apply(this, args), wait); };
  }

  // Update quantity via AJAX
  const qtyInputs = document.querySelectorAll('.cart-qty-input');
  qtyInputs.forEach(input => {
    const handler = debounce(function () {
      const stockMax = parseInt(this.max);
      const currentQty = parseInt(this.dataset.currentQty);
      const newQty = parseInt(this.value);
      
      // Calculate effective max: stock - (current quantity - 1)
      // Subtract 1 because the input itself will be this item's new quantity
      const effectiveMax = stockMax - currentQty + newQty;
      const actualMax = stockMax;
      
      // Enforce stock limit
      if (newQty > actualMax) {
        this.value = actualMax;
        return;
      }
      
      const pid = this.dataset.productId;
      const qty = this.value;
      fetch("/cart/update", {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        },
        body: new URLSearchParams({ product_id: pid, quantity: qty })
      }).then(r => r.json()).then(data => {
        if (data.success) {
          if (badge && typeof data.cart_count !== 'undefined') badge.textContent = data.cart_count;
          const row = input.closest('tr');
          const lineCell = row.querySelector('.line-total');
          if (lineCell && typeof data.line_total !== 'undefined') lineCell.textContent = '€' + Number(data.line_total).toFixed(2);
          const footerTotal = document.getElementById('cart-total-amount');
          if (footerTotal && typeof data.cart_total !== 'undefined') footerTotal.textContent = '€' + Number(data.cart_total).toFixed(2);
        }
      }).catch(console.error);
    }, 500);

    input.addEventListener('input', handler);
    input.addEventListener('change', handler);
  });

  // Remove item via AJAX
  const removeBtns = document.querySelectorAll('.cart-remove-btn');
  removeBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const pid = this.dataset.productId;
      fetch("/cart/remove", {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        },
        body: new URLSearchParams({ product_id: pid })
      }).then(r => r.json()).then(data => {
        if (data.success) {
          if (badge && typeof data.cart_count !== 'undefined') badge.textContent = data.cart_count;
          const row = btn.closest('tr');
          if (row) row.remove();
          const footerTotal = document.getElementById('cart-total-amount');
          if (footerTotal && typeof data.cart_total !== 'undefined') footerTotal.textContent = '€' + Number(data.cart_total).toFixed(2);
          
          if (data.cart_count === 0) {
            showEmptyCart();
          }
        }
      }).catch(console.error);
    });
  });
}

function showEmptyCart() {
  const tableContainer = document.querySelector('.table-responsive');
  const buttonsContainer = document.querySelector('.d-flex.justify-content-end');
  
  if (tableContainer) tableContainer.style.display = 'none';
  if (buttonsContainer) buttonsContainer.style.display = 'none';
  
  const container = document.querySelector('.container.my-4');
  let emptyMsg = container.querySelector('.alert-info');
  if (!emptyMsg) {
    emptyMsg = document.createElement('div');
    emptyMsg.className = 'alert alert-info';
    emptyMsg.textContent = 'Your cart is empty.';
    const title = container.querySelector('h4.fw-bold');
    if (title && title.nextElementSibling) {
      title.nextElementSibling.insertAdjacentElement('afterend', emptyMsg);
    } else if (title) {
      title.insertAdjacentElement('afterend', emptyMsg);
    }
  } else {
    emptyMsg.style.display = 'block';
  }
}

/**
 * Product Search Form Functionality
 */
function initSearchForm() {
  const searchForm = document.getElementById('searchForm');
  if (!searchForm) return;

  const searchMode = document.getElementById('searchMode');
  if (!searchMode) return;

  const keywordRoute = searchForm.dataset.keywordRoute;
  const exactRoute = searchForm.dataset.exactRoute;
  const fulltextRoute = searchForm.dataset.fulltextRoute;

  function updateFormAction() {
    const mode = searchMode.value;
    
    if (mode === 'keyword') {
      searchForm.action = keywordRoute;
    } else if (mode === 'exact') {
      searchForm.action = exactRoute;
    } else if (mode === 'fulltext') {
      searchForm.action = fulltextRoute;
    }
  }

  searchMode.addEventListener('change', updateFormAction);
  updateFormAction(); // Set initial form action
}

/**
 * Product Detail Page Functionality
 */
function initProductDetailPage() {
  const form = document.getElementById('add-to-cart-form');
  if (!form) return; // Not on product detail page

  const csrf = getCsrfToken();
  const badge = document.getElementById('cart-count-badge');
  const globalContainer = document.getElementById('global-message-container');
  const MAX_MESSAGES = 6;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    
    const currentMessages = globalContainer.querySelectorAll('.add-to-cart-message');
    if (currentMessages.length >= MAX_MESSAGES) {
      currentMessages[0].remove();
    }
    
    const formData = new URLSearchParams(new FormData(form));
    fetch(form.action, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
      body: formData
    }).then(r => r.json()).then(data => {
      const msgEl = document.createElement('div');
      msgEl.className = 'alert add-to-cart-message';
      
      if (data.success) {
        msgEl.className += ' alert-success';
        msgEl.textContent = data.message || 'Added to cart';
        if (badge && typeof data.cart_count !== 'undefined') badge.textContent = data.cart_count;
      } else {
        msgEl.className += ' alert-danger';
        msgEl.textContent = data.message || 'Could not add to cart';
      }
      
      globalContainer.appendChild(msgEl);
      setTimeout(() => { msgEl.remove(); }, 2500);
    }).catch(err => {
      console.error(err);
      const msgEl = document.createElement('div');
      msgEl.className = 'alert alert-danger add-to-cart-message';
      msgEl.textContent = 'Could not add to cart';
      globalContainer.appendChild(msgEl);
      setTimeout(() => { msgEl.remove(); }, 2500);
    });
  });
}

// Run setup when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  initSearchForm();
  initCartPage();
  initProductDetailPage();
});

// Refresh cart badge on page show (handles browser back/forward cache)
window.addEventListener('pageshow', function (event) {
  fetch('/cart/summary', { headers: { 'Accept': 'application/json' } })
    .then(r => r.json())
    .then(data => {
      const badge = document.getElementById('cart-count-badge');
      if (badge && typeof data.cart_count !== 'undefined') badge.textContent = data.cart_count;
    }).catch(() => {});
});

// wishlist toggle ajax
document.querySelectorAll('.wishlist-btn').forEach(btn => {
    /*
    const initial = btn.dataset.inWishlist == 1;

    if (initial) {
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-danger');
        btn.textContent = 'Remove from Wishlist';
    } else {
        btn.classList.remove('btn-danger');
        btn.classList.add('btn-outline-primary');
        btn.
        textContent = 'Add to Wishlist';
    }
    */

    btn.addEventListener('click', function(e){
        e.preventDefault();

        const pid = this.dataset.productId;
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/wishlist/toggle', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ product_id: pid })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                if (data.status === 'added') {
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-danger');
                    btn.textContent = 'Remove from Wishlist';
                    btn.dataset.inWishlist = 1;
                } else {
                    btn.classList.remove('btn-danger');
                    btn.classList.add('btn-outline-primary');
                    btn.textContent = 'Add to Wishlist';
                    btn.dataset.inWishlist = 0;
                }
            } else {
                alert(data.message || 'Something went wrong.');
            }
        })
        .catch(err => { console.error(err); alert('Something went wrong.'); });
    });
});


