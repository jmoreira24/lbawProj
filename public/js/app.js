// Get CSRF token from meta tag for secure POST requests
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// Function to update cart badge from server and update DOM
function updateCartBadge() {
  fetch('/cart/summary', { 
    headers: { 'Accept': 'application/json' },
    credentials: 'same-origin'
  })
    .then(r => r.json())
    .then(data => {
      const badge = document.getElementById('cart-count-badge');
      if (badge && typeof data.cart_count !== 'undefined') {
        badge.textContent = data.cart_count;
      }
    })
    .catch(err => console.error('Cart badge update error:', err));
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
      
      // Enforce stock limit
      if (newQty > stockMax) {
        this.value = stockMax;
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
          updateCartBadge();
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
          updateCartBadge();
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

  // Clear cart via AJAX
  const clearForm = document.getElementById('cart-clear-form');
  if (clearForm) {
    clearForm.addEventListener('submit', function (e) {
      e.preventDefault();
      fetch(this.action, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        },
        body: new URLSearchParams({ _token: csrf })
      }).then(r => r.json()).then(data => {
        if (data.success) {
          updateCartBadge();
          showEmptyCart();
        }
      }).catch(console.error);
    });
  }
}

function showEmptyCart() {
  const cartTable = document.querySelector('.container.my-4 table.table');
  const buttonsContainer = document.querySelector('.container.my-4 .d-flex.justify-content-end');
  
  if (cartTable) cartTable.remove();
  if (buttonsContainer) buttonsContainer.remove();
  
  const container = document.querySelector('.container.my-4');
  const title = container.querySelector('h2.fw-bold');
  
  let emptyMsg = container.querySelector('.alert-info');
  if (!emptyMsg) {
    emptyMsg = document.createElement('div');
    emptyMsg.className = 'alert alert-info';
    emptyMsg.textContent = 'Your cart is empty.';
    if (title) {
      title.insertAdjacentElement('afterend', emptyMsg);
    } else {
      container.prepend(emptyMsg);
    }
  }
}

// Function to delete review from inline form without confirmation
function deleteReviewFromForm(reviewId) {
  const csrf = getCsrfToken();
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = '/reviews/' + reviewId;
  
  const csrfField = document.createElement('input');
  csrfField.type = 'hidden';
  csrfField.name = '_token';
  csrfField.value = csrf;
  
  const methodField = document.createElement('input');
  methodField.type = 'hidden';
  methodField.name = '_method';
  methodField.value = 'DELETE';
  
  form.appendChild(csrfField);
  form.appendChild(methodField);
  
  fetch(form.action, {
    method: 'POST',
    body: new FormData(form),
    headers: {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': csrf
    }
  })
  .then(response => {
    if (response.ok) {
      // Review deleted successfully - just reload the page
      location.reload();
    } else {
      console.error('Delete failed');
    }
  })
  .catch(error => console.error('Delete error:', error));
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

  // Debounce search to avoid too many requests
  let searchTimeout;
  searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      performSearch();
    }, 300);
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
    const productId = formData.get('product_id');
    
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
        updateCartBadge();
        
        // Update stock display without page refresh
        updateStockDisplay(productId);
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

/**
 * Fetch updated stock level from server and update the display
 */
function updateStockDisplay(productId) {
  fetch(`/products/${productId}/stock`, {
    method: 'GET',
    headers: { 'Accept': 'application/json' }
  })
  .then(r => r.json())
  .then(data => {
    const stockDisplay = document.getElementById('stock-display');
    if (!stockDisplay) return;
    
    if (data.in_stock) {
      stockDisplay.innerHTML = `<p class="text-success fw-bold"><span id="stock-count">${data.stock}</span> in stock</p>`;
    } else {
      stockDisplay.innerHTML = '<p class="text-danger fw-bold">Out of stock</p>';
      
      // Disable add to cart button
      const addBtn = document.getElementById('add-to-cart-btn');
      if (addBtn) {
        addBtn.disabled = true;
      }
    }
    
    // Update quantity input max attribute
    const quantityInput = document.querySelector('.quantity-input');
    if (quantityInput && data.stock > 0) {
      quantityInput.max = data.stock;
    }
  })
  .catch(err => console.error('Failed to update stock:', err));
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
                  <button type="submit" class="btn btn-sm btn-danger toggle-block-btn" data-customer-id="${customer.id}">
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
            // Find the row for this customer and update it
            const row = btn.closest('tr');
            const statusCell = row.querySelector('td:nth-child(5)');
            
            if (data.customer.is_blocked) {
              statusCell.innerHTML = '<span class="badge bg-danger">Blocked</span>';
              btn.textContent = 'Unblock';
            } else {
              statusCell.innerHTML = '<span class="badge bg-success">Active</span>';
              btn.textContent = 'Block';
            }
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

function initAdminReviewSearch() {
  const searchInput = document.getElementById('reviewSearchInput');
  const csrf = getCsrfToken();

  if (!searchInput) return;

  function performSearch() {
    const query = searchInput.value.trim();

    const params = new URLSearchParams();
    if (query) params.append('search', query);

    fetch(`/admin/reviews?${params.toString()}`, {
      headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
      const tableBody = document.getElementById('reviewsTableBody');
      if (data.reviews && data.reviews.length > 0) {
        tableBody.innerHTML = data.reviews.map(review => `
          <tr>
            <td class="text-center">${review.product.name}</td>
            <td class="text-center">${review.customer.name}</td>
            <td class="text-center">
              <span class="badge" style="background-color: #e8e8e8; color: #666 !important; font-weight: bold;">
                ${Array(review.rating).fill('★').join('')}
                <strong>${review.rating}/5</strong>
              </span>
            </td>
            <td class="text-center">
              ${review.content.substring(0, 50)}${review.content.length > 50 ? '...' : ''}
            </td>
            <td class="text-center">${new Date(review.creation_date).toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: '2-digit' })}</td>
            <td class="text-center">
              <div class="action-buttons-group">
                <button 
                  type="button" 
                  class="btn btn-sm btn-primary view-review-btn" 
                  data-review-id="${review.id}"
                  data-review-content="${review.content}"
                  data-review-rating="${review.rating}"
                  data-customer-name="${review.customer.name}"
                  data-product-name="${review.product.name}"
                  data-creation-date="${new Date(review.creation_date).toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' })}"
                >
                  View
                </button>
                <form action="/admin/reviews/${review.id}" method="POST" class="inline-form delete-review-form">
                  <input type="hidden" name="_token" value="${csrf}">
                  <input type="hidden" name="_method" value="DELETE">
                  <button type="submit" class="btn btn-sm btn-danger delete-review-btn" data-review-id="${review.id}">
                    Delete
                  </button>
                </form>
              </div>
            </td>
          </tr>
        `).join('');
        attachViewReviewListeners();
        attachDeleteReviewListeners();
      } else {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-4">No reviews found.</td></tr>';
      }
    })
    .catch(console.error);
  }

  function attachViewReviewListeners() {
    const viewButtons = document.querySelectorAll('.view-review-btn');
    viewButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        const content = this.dataset.reviewContent;
        const rating = this.dataset.reviewRating;
        const customerName = this.dataset.customerName;
        const productName = this.dataset.productName;
        const creationDate = this.dataset.creationDate;
        
        const modalContent = document.getElementById('reviewModalContent');
        modalContent.innerHTML = `
          <div style="margin-bottom: 15px;">
            <strong>Product:</strong><br>${productName}
          </div>
          <div style="margin-bottom: 15px;">
            <strong>Customer:</strong><br>${customerName}
          </div>
          <div style="margin-bottom: 15px;">
            <strong>Rating:</strong><br>${rating}/5
          </div>
          <div style="margin-bottom: 15px;">
            <strong>Date:</strong><br>${creationDate}
          </div>
          <div style="margin-bottom: 15px;">
            <strong>Review:</strong><br><div style="background: #f5f5f5; padding: 10px; border-radius: 4px; margin-top: 8px;">${content}</div>
          </div>
        `;
        openReviewModal();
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

  attachViewReviewListeners();
  attachDeleteReviewListeners();
}

// Handle admin review deletion via AJAX
function attachDeleteReviewListeners() {
  document.querySelectorAll('.delete-review-form').forEach(form => {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const reviewId = this.querySelector('.delete-review-btn').dataset.reviewId;
      const row = this.closest('tr');
      const csrf = getCsrfToken();
      
      fetch(`/admin/reviews/${reviewId}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          row.remove();
          
          // Check if table is now empty
          const tableBody = document.getElementById('reviewsTableBody');
          if (tableBody && tableBody.children.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-4">No reviews found.</td></tr>';
          }
        }
      })
      .catch(console.error);
    });
  });
}

function openReviewModal() {
  document.getElementById('reviewModal').style.display = 'block';
}

function closeReviewModal() {
  document.getElementById('reviewModal').style.display = 'none';
}

function initReviewForm() {
  const reviewForm = document.getElementById('reviewFormElement');
  if (!reviewForm) return; // Not on product page with review form

  const csrf = getCsrfToken();
  const productId = reviewForm.dataset.productId;
  const reviewId = reviewForm.dataset.reviewId; // For edit form

  reviewForm.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(reviewForm);
    const submitBtn = reviewForm.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Submitting...';

    // Determine if this is a create or update request
    const isEdit = !!reviewId;
    const url = isEdit ? `/reviews/${reviewId}` : `/products/${productId}/reviews`;
    const method = isEdit ? 'PUT' : 'POST';

    const fetchOptions = {
      method: method,
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
      },
      body: formData
    };

    // For PUT requests, we need to add the _method field since fetch doesn't support PUT with FormData
    if (isEdit) {
      fetchOptions.headers['X-HTTP-Method-Override'] = 'PUT';
    }

    fetch(url, fetchOptions)
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        if (isEdit) {
          // For edit: redirect to product page
          window.location.href = `/products/${reviewForm.action.split('/').pop().split('?')[0].split('#')[0]}`;
          return;
        }

        // For create: Reset form and add new review to list
        reviewForm.reset();
        
        // Close the collapse if using Bootstrap collapse
        const collapseElement = document.getElementById('reviewForm');
        if (collapseElement) {
          const bsCollapse = new bootstrap.Collapse(collapseElement, { toggle: true });
        }
        
        // Add new review to the top of reviews list
        const reviewsList = document.getElementById('reviewsList');
        if (reviewsList && data.review) {
          const newReviewHtml = `
            <div class="card mb-3 p-4 review-item">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <h5 class="fw-bold mb-1">${data.review.customer_name || 'Anonymous'}</h5>
                  <div class="mb-2">
                    ${'★'.repeat(data.review.rating)}${'☆'.repeat(5 - data.review.rating)}
                    <span class="text-muted ms-2">(${data.review.rating}/5)</span>
                  </div>
                  <small class="text-muted">${new Date(data.review.creation_date).toLocaleDateString('en-GB', { year: 'numeric', month: 'short', day: '2-digit' })}</small>
                </div>
                
                <div class="d-flex gap-2">
                  <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#editReview${data.review.id}">Edit</button>
                  <button type="button" class="btn btn-sm btn-danger" onclick="deleteReviewFromForm(${data.review.id})">Delete</button>
                </div>
              </div>
              
              <p class="mb-0">${data.review.content}</p>

              <!-- Edit Review Form (Collapsible) -->
              <div class="collapse mt-3" id="editReview${data.review.id}">
                <div class="card p-4 bg-light">
                  <h6 class="fw-bold mb-3">Edit Your Review</h6>
                  <form class="review-edit-form" method="POST" action="/reviews/${data.review.id}" data-review-id="${data.review.id}">
                    <input type="hidden" name="_token" value="${csrf}">
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                      <label for="rating${data.review.id}" class="form-label">Rating</label>
                      <select class="form-select" id="rating${data.review.id}" name="rating" required>
                        <option value="5" ${data.review.rating == 5 ? 'selected' : ''}>★★★★★ Excellent</option>
                        <option value="4" ${data.review.rating == 4 ? 'selected' : ''}>★★★★☆ Good</option>
                        <option value="3" ${data.review.rating == 3 ? 'selected' : ''}>★★★☆☆ Average</option>
                        <option value="2" ${data.review.rating == 2 ? 'selected' : ''}>★★☆☆☆ Poor</option>
                        <option value="1" ${data.review.rating == 1 ? 'selected' : ''}>★☆☆☆☆ Terrible</option>
                      </select>
                    </div>

                    <div class="mb-3">
                      <label for="content${data.review.id}" class="form-label">Your Review</label>
                      <textarea 
                        class="form-control" 
                        id="content${data.review.id}" 
                        name="content" 
                        rows="3" 
                        required
                      >${data.review.content}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                      <button type="submit" class="btn btn-primary btn-sm">Update Review</button>
                      <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editReview${data.review.id}">Cancel</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          `;
          reviewsList.insertAdjacentHTML('afterbegin', newReviewHtml);
          
          // Only reinitialize delete buttons (edit forms use event delegation)
          initDeleteReviewButtons();
        }

        // Show success message
        const msgEl = document.createElement('div');
        msgEl.className = 'alert alert-success';
        msgEl.textContent = 'Review submitted successfully!';
        reviewForm.insertAdjacentElement('beforebegin', msgEl);
        setTimeout(() => { msgEl.remove(); }, 3000);
      } else {
        // Show error message
        const msgEl = document.createElement('div');
        msgEl.className = 'alert alert-danger';
        msgEl.textContent = data.message || 'Could not submit review';
        reviewForm.insertAdjacentElement('beforebegin', msgEl);

        setTimeout(() => { msgEl.remove(); }, 3000);
      }
    })
    .catch(err => {
      console.error('Review submission error:', err);
      const msgEl = document.createElement('div');
      msgEl.className = 'alert alert-danger';
      msgEl.textContent = 'Error submitting review';
      reviewForm.insertAdjacentElement('beforebegin', msgEl);
      setTimeout(() => { msgEl.remove(); }, 3000);
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.textContent = originalBtnText;
    });
  });
}

function initInlineEditForms() {
  const csrf = getCsrfToken();
  
  // Use event delegation on the document to handle dynamically added forms
  document.addEventListener('submit', function(e) {
    const form = e.target;
    if (!form.classList.contains('review-edit-form')) return;
    
    e.preventDefault();

    const reviewId = form.dataset.reviewId;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    if (!submitBtn) {
      console.error('No submit button found!');
      return;
    }
    
    const originalBtnText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Updating...';

    const formData = new FormData(form);
    formData.append('_method', 'PUT');

    fetch(`/reviews/${reviewId}`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
      },
      body: formData
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        // Reload the reviews section to show updated review with all formatting
        const productId = window.location.pathname.split('/').pop();
        fetch(`/products/${productId}/reviews-list`, {
          headers: { 'Accept': 'application/json' }
        })
        .then(r => r.text())
        .then(html => {
          const reviewsList = document.getElementById('reviewsList');
          if (reviewsList) {
            reviewsList.innerHTML = html;
            // Reinitialize event handlers for the newly loaded reviews
            initInlineEditForms();
            initDeleteReviewButtons();
          }
        })
        .catch(err => console.error('Error reloading reviews:', err));
      }
    })
    .catch(err => {
      console.error('Review update error:', err);
      submitBtn.disabled = false;
      submitBtn.textContent = originalBtnText;
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.textContent = originalBtnText;
    });
  }, true); // Use capturing phase
}

function initDeleteReviewButtons() {
  const csrf = getCsrfToken();
  
  // Use event delegation for delete buttons - only catch delete forms (not edit forms)
  document.addEventListener('submit', function(e) {
    const form = e.target;
    
    // Only handle delete forms (those inside inline forms with delete button, NOT edit forms)
    if (!form.classList.contains('review-edit-form') && form.closest('.review-item') && form.querySelector('input[name="_method"][value="DELETE"]')) {
      e.preventDefault();

      const reviewCard = form.closest('.card.mb-3.review-item');

      fetch(form.action, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        }
      })
      .then(r => r.json())
      .then(data => {
        if (data.success && reviewCard) {
          reviewCard.style.opacity = '0';
          reviewCard.style.transition = 'opacity 0.3s ease';
          setTimeout(() => {
            reviewCard.remove();
          }, 300);
        }
      })
      .catch(err => {
        console.error('Review delete error:', err);
      });
    }
  }, true); // Capturing phase
}

// Run setup when DOM is fully loaded
document.addEventListener('DOMContentLoaded', () => {
  initSearchForm();
  initCartPage();
  initProductDetailPage();
  initAdminSearch();
  initAdminReviewSearch();
  initReviewForm();
  initInlineEditForms(); // Sets up event delegation
  initDeleteReviewButtons();
  initCategoryFilter();
  
  // Attach pagination handlers on initial page load
  const currentCategory = new URLSearchParams(window.location.search).get('category') || '';
  attachPaginationHandlers(currentCategory);
  
  // Update cart badge immediately on page load
  updateCartBadge();
  
  // Refresh cart badge on page show (handles browser back/forward cache)
  window.addEventListener('pageshow', function (event) {
    updateCartBadge();
  });

  // Also update on page visibility change (tab focus)
  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
      updateCartBadge();
    }
  });
});

// Update cart badge when page becomes visible from cache
window.addEventListener('pageshow', function(event) {
  updateCartBadge();
});

// wishlist toggle ajax
function initWishlistButtons() {
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', function(e){
            e.preventDefault();

            const pid = this.dataset.productId;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const isInWishlist = this.classList.contains('btn-danger');
            const endpoint = isInWishlist ? '/wishlist/remove' : '/wishlist/add';

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ product_id: parseInt(pid) })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (isInWishlist) {
                        btn.classList.remove('btn-danger');
                        btn.classList.add('btn-primary');
                        btn.textContent = 'Add to Wishlist';
                    } else {
                        btn.classList.remove('btn-primary');
                        btn.classList.add('btn-danger');
                        btn.textContent = 'Remove from Wishlist';
                    }
                }
            })
            .catch(err => { console.error(err); });
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initWishlistButtons();
});

// Category filtering with AJAX
function initCategoryFilter() {
    const categoryLinks = document.querySelectorAll('.category-link');
    
    if (categoryLinks.length === 0) return;
    
    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const categoryId = this.getAttribute('data-category');
            loadProductsWithCategory(categoryId);
        });
    });
}

function loadProductsWithCategory(categoryId, page = 1) {
    document.querySelectorAll('#categoryList .list-group-item').forEach(item => {
        item.classList.remove('active');
    });
    if (categoryId) {
        const link = document.querySelector(`.category-link[data-category="${categoryId}"]`);
        if (link) link.closest('.list-group-item').classList.add('active');
    } else {
        const link = document.querySelector('.category-link[data-category=""]');
        if (link) link.closest('.list-group-item').classList.add('active');
    }
    
    const url = new URL(window.location.origin + '/products');
    if (categoryId) {
        url.searchParams.append('category', categoryId);
    }
    if (page > 1) {
        url.searchParams.append('page', page);
    }
    url.searchParams.append('ajax', '1');
    
    fetch(url.toString(), {
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        const productsContainer = document.getElementById('productsContainer');
        productsContainer.innerHTML = data.products;
        const paginationContainer = document.getElementById('paginationContainer');
        paginationContainer.innerHTML = data.pagination;
        initWishlistButtons();
        attachPaginationHandlers(categoryId);
        const cleanUrl = url.toString().replace('&ajax=1', '').replace('?ajax=1', '');
        window.history.pushState({category: categoryId, page: page}, '', cleanUrl);
    })
    .catch(error => console.error('Product filter error:', error));
}

function attachPaginationHandlers(categoryId) {
    const paginationLinks = document.querySelectorAll('#paginationContainer .page-link');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get('page') || 1;
            loadProductsWithCategory(categoryId, page);
        });
    });
}
