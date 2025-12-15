// Get CSRF token from meta tag for secure POST requests
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

function initCartPage() {
  const csrf = getCsrfToken();
  const badge = document.getElementById('cart-count-badge');

  // Wait "wait" ms after user stops typing before calling "fn"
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


function initSearchForm() {
  const searchInput = document.getElementById('headerSearchInput');
  const productsContainer = document.getElementById('productsContainer');
  const paginationContainer = document.getElementById('paginationContainer');
  
  if (!searchInput) return;

  async function performSearch() {
    const query = searchInput.value.trim();
    
    // If empty, reload page to show full products list
    if (!query) {
      window.location.href = '/products';
      return;
    }
    
    try {
      const response = await fetch(`/products/api/search?q=${encodeURIComponent(query)}`, {
        headers: { 'Accept': 'application/json' }
      });

      if (!response.ok) throw new Error('Search failed');

      const data = await response.json();
      
      // Update products container
      if (data.products.length === 0) {
        productsContainer.innerHTML = `
          <div class="col-12">
            <div class="alert alert-info">
              No products found for "<strong>${query}</strong>"
            </div>
          </div>
        `;
      } else {
        const productsHtml = data.products.map(product => `
          <div class="col-12 col-sm-6 col-md-4 col-lg-2">
            <div class="card h-100 d-flex flex-column">
              ${product.image_url ? 
                `<img src="${product.image_url}" class="card-img-top product-img" alt="${product.name}">` :
                `<div class="product-img placeholder bg-light d-flex align-items-center justify-content-center">
                  <span class="text-muted">No image</span>
                </div>`
              }
              <div class="card-body d-flex flex-column">
                <h5 class="card-title">${product.name}</h5>
                ${product.category ? 
                  `<p class="text-muted small mb-1 product-category">${product.category.name}</p>` : 
                  ''
                }
                <p class="card-text text-truncate">${product.description}</p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <strong class="text-primary">€${Number(product.price).toFixed(2)}</strong>
                  <a href="/products/${product.id}" class="btn btn-sm btn-outline-primary">View</a>
                </div>
              </div>
            </div>
          </div>
        `).join('');

        productsContainer.innerHTML = productsHtml;
      }
      
      // Hide pagination when searching
      paginationContainer.style.display = 'none';
    } catch (error) {
      console.error('Search error:', error);
      productsContainer.innerHTML = '<div class="col-12"><div class="alert alert-danger">Error performing search</div></div>';
    }
  }

  // Search on Enter key only
  searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      performSearch();
    }
  });
}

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

function initAdminSearch() {
  const searchInput = document.getElementById('adminSearchInput');
  const statusFilter = document.getElementById('statusFilter');
  const csrf = getCsrfToken();

  if (!searchInput || !statusFilter) return;

  function performSearch() {
    const query = searchInput.value.trim();
    const status = statusFilter.value;

    const params = new URLSearchParams();
    if (query) params.append('search', query);
    if (status) params.append('status', status);

    fetch(`/admin/customers?${params.toString()}`, {
      headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
      const tableBody = document.getElementById('customersTableBody');
      if (data.customers && data.customers.length > 0) {
        tableBody.innerHTML = data.customers.map(customer => `
          <tr>
            <td class="text-center">#${customer.id}</td>
            <td class="text-center">${customer.name}</td>
            <td class="text-center">${customer.email}</td>
            <td class="text-center">${new Date(customer.registration_date).toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: '2-digit' })}</td>
            <td class="text-center">
              <span class="badge ${customer.is_blocked ? 'bg-danger' : 'bg-success'}">
                ${customer.is_blocked ? 'Blocked' : 'Active'}
              </span>
            </td>
            <td class="text-center">
              <div class="action-buttons-group">
                <a href="/admin/customers/${customer.id}" class="btn btn-sm btn-primary">View</a>
                <a href="/admin/customers/${customer.id}/edit" class="btn btn-sm btn-primary">Edit</a>
                
                <form action="/admin/customers/${customer.id}/toggle-block" method="POST" class="inline-form toggle-block-form">
                  <input type="hidden" name="_token" value="${csrf}">
                  <button type="submit" class="btn btn-sm btn-outline-danger toggle-block-btn" data-customer-id="${customer.id}">
                    ${customer.is_blocked ? 'Unblock' : 'Block'}
                  </button>
                </form>
              </div>
            </td>
          </tr>
        `).join('');
      } else {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-4">No customers found.</td></tr>';
      }

      attachToggleBlockListeners();
    })
    .catch(console.error);
  }

  function attachToggleBlockListeners() {
    const toggleButtons = document.querySelectorAll('.toggle-block-btn');
    toggleButtons.forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('.toggle-block-form');

        fetch(form.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrf,
            'Accept': 'application/json'
          }
        })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            performSearch();
          }
        })
        .catch(console.error);
      });
    });
  }

  searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      performSearch();
    }
  });

  let searchTimeout;
  searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      performSearch();
    }, 300);
  });

  statusFilter.addEventListener('change', () => {
    performSearch();
  });

  attachToggleBlockListeners();
}

// Run setup when DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
  initSearchForm();
  initCartPage();
  initProductDetailPage();
  initAdminSearch();
});

// Refresh cart badge on page show (handles browser back/forward cache)
// Ensures badge always shows correct count even after browser back button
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


