@extends('layouts.admin')

@section('title', 'Category Management')

@section('content')
<div class="container-fluid admin-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Category Management</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Add New Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search Form -->
    <div class="card">
        <div class="card-body search-filter-container p-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-12">
                    <input 
                        type="text" 
                        id="categorySearchInput"
                        class="form-control" 
                        placeholder="Search by category name"
                        value="{{ request('search') }}"
                        autocomplete="off"
                    >
                </div>
            </div>
        </div>

        <!-- Categories Table -->
        @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 50%;">Category Name</th>
                            <th style="width: 20%;" class="text-center">Products</th>
                            <th style="width: 20%;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categoriesTableBody">
                        @foreach($categories as $category)
                        <tr id="category-row-{{ $category->id }}">
                            <td>{{ $category->id }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">{{ $category->products_count }} products</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                       class="btn btn-outline-primary" 
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <button type="button" 
                                            class="btn btn-outline-danger delete-category-btn"
                                            data-category-id="{{ $category->id }}"
                                            data-category-name="{{ $category->name }}"
                                            data-products-count="{{ $category->products_count }}"
                                            title="Delete">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                </div>
                <div>
                    {{ $categories->links() }}
                </div>
            </div>
        @else
            <div class="card-body text-center py-5">
                <i class="bi bi-folder-x display-1 text-muted"></i>
                <p class="mt-3 text-muted">No categories found.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Create First Category
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the category <strong id="deleteCategoryName"></strong>?</p>
                <div id="categoryHasProducts" class="alert alert-warning" style="display: none;">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    This category has <strong id="productsCount"></strong> products and cannot be deleted.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let categoryIdToDelete = null;
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteCategoryModal'));
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    const categoryHasProductsAlert = document.getElementById('categoryHasProducts');
    
    // Search functionality
    const searchInput = document.getElementById('categorySearchInput');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const searchValue = this.value;
            const url = new URL(window.location.href);
            
            if (searchValue) {
                url.searchParams.set('search', searchValue);
            } else {
                url.searchParams.delete('search');
            }
            
            window.location.href = url.toString();
        }, 500);
    });
    
    // Delete category buttons
    document.querySelectorAll('.delete-category-btn').forEach(button => {
        button.addEventListener('click', function() {
            categoryIdToDelete = this.dataset.categoryId;
            const categoryName = this.dataset.categoryName;
            const productsCount = parseInt(this.dataset.productsCount);
            
            document.getElementById('deleteCategoryName').textContent = categoryName;
            document.getElementById('productsCount').textContent = productsCount;
            
            if (productsCount > 0) {
                categoryHasProductsAlert.style.display = 'block';
                confirmDeleteBtn.style.display = 'none';
            } else {
                categoryHasProductsAlert.style.display = 'none';
                confirmDeleteBtn.style.display = 'block';
            }
            
            deleteModal.show();
        });
    });
    
    // Confirm delete
    confirmDeleteBtn.addEventListener('click', function() {
        if (!categoryIdToDelete) return;
        
        fetch(`/admin/categories/${categoryIdToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove row from table
                const row = document.getElementById(`category-row-${categoryIdToDelete}`);
                if (row) {
                    row.remove();
                }
                
                deleteModal.hide();
                
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show';
                alertDiv.role = 'alert';
                alertDiv.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.admin-container').insertBefore(
                    alertDiv, 
                    document.querySelector('.admin-container').firstChild.nextSibling
                );
                
                // Reload page to update counts
                setTimeout(() => window.location.reload(), 1500);
            } else {
                alert(data.message || 'Error deleting category');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the category');
        });
    });
});
</script>
@endpush
@endsection
