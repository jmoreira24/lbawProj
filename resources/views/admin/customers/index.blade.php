@extends('layouts.admin')

@section('title', 'Customer Management')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-3">Customer Management</h2>

    <div class="card">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-9">
                    <input 
                        type="text" 
                        id="adminSearchInput"
                        class="form-control" 
                        placeholder="Search by name/email/id"
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <select class="form-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
                    </select>
                </div>
            </div>
        </div>

        @if($customers->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Registration Date</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="customersTableBody">
                        @foreach($customers as $customer)
                            <tr>
                                <td class="text-center">#{{ $customer->id }}</td>
                                <td class="text-center">{{ $customer->name }}</td>
                                <td class="text-center">{{ $customer->email }}</td>
                                <td class="text-center">{{ $customer->registration_date->format('d M Y') }}</td>
                                <td class="text-center">
                                    @if($customer->is_blocked)
                                        <span class="badge bg-danger">Blocked</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <a href="{{ route('admin.customers.show', $customer->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                        <a href="{{ route('admin.customers.edit', $customer->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}"
                                              method="POST"
                                              class="toggle-block-form">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm {{ $customer->is_blocked ? 'btn-outline-success' : 'btn-danger' }}">
                                                {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                                            </button>
                                        </form>
                                        <button type="button"
                                                class="btn btn-sm btn-danger delete-customer-btn"
                                                data-customer-id="{{ $customer->id }}">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center mt-4">
                <nav aria-label="Page navigation" class="mt-3">
                    {{ $customers->links() }}
                </nav>

                <a 
                    href="{{ route('admin.customers.create') }}" 
                    class="btn btn-primary create-btn-align"
                >
                    Create New Customer
                </a>
            </div>
        @else
            <div class="card-body">
                <div class="alert alert-info mb-0">No customers found.</div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle block functionality
    document.querySelectorAll('.toggle-block-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = this.action;
            const row = this.closest('tr');
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const statusCell = row.querySelector('td:nth-child(5)');
                    if (data.customer.is_blocked) {
                        statusCell.innerHTML = '<span class="badge bg-danger">Blocked</span>';
                    } else {
                        statusCell.innerHTML = '<span class="badge bg-success">Active</span>';
                    }
                    
                    const button = form.querySelector('button[type="submit"]');
                    if (data.customer.is_blocked) {
                        button.className = 'btn btn-sm btn-outline-success';
                        button.textContent = 'Unblock';
                    } else {
                        button.className = 'btn btn-sm btn-danger';
                        button.textContent = 'Block';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });

    // Delete customer functionality
    document.querySelectorAll('.delete-customer-btn').forEach(button => {
        button.addEventListener('click', function() {
            const customerId = this.dataset.customerId;
            const row = this.closest('tr');
            
            fetch(`/admin/customers/${customerId}`, {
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
                    row.remove();
                    
                    const tableBody = document.getElementById('customersTableBody');
                    if (tableBody && tableBody.children.length === 0) {
                        tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-4">No customers found.</td></tr>';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});
</script>
@endpush
