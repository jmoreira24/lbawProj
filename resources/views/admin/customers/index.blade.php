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

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                    type="button"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('admin.customers.edit', $customer->id) }}">
                                                        <i class="bi bi-pencil me-2"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}"
                                                          method="POST"
                                                          class="dropdown-item p-0 m-0">
                                                        @csrf
                                                        <button type="submit"
                                                                class="btn btn-link dropdown-item text-danger">
                                                            <i class="bi bi-{{ $customer->is_blocked ? 'unlock' : 'lock' }} me-2"></i>
                                                            {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                                                        </button>
                                                    </form>
                                                </li>

                                                <li>
                                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}"
                                                        method="POST"
                                                        class="dropdown-item p-0 m-0 js-delete-customer-form"
                                                        data-customer-id="{{ $customer->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-link dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center">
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
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Handle toggle block forms (AJAX)
    document.querySelectorAll('.js-toggle-block-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = this.action;
            const row = this.closest('tr');

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const statusCell = row.querySelector('td:nth-child(5)');
                    statusCell.innerHTML = data.customer.is_blocked
                        ? '<span class="badge bg-danger">Blocked</span>'
                        : '<span class="badge bg-success">Active</span>';

                    const button = this.querySelector('button[type="submit"]');
                    const icon = button.querySelector('i');
                    const text = data.customer.is_blocked ? 'Unblock' : 'Block';
                    const iconClass = data.customer.is_blocked ? 'bi-unlock' : 'bi-lock';

                    icon.className = `bi ${iconClass} me-2`;
                    button.childNodes[button.childNodes.length - 1].textContent = ` ${text}`;

                    const container = document.querySelector('.container-fluid');
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    container.insertBefore(alert, container.firstChild);

                    setTimeout(() => alert.remove(), 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the customer status.');
            });
        });
    });

    // Handle delete customer forms (AJAX)
    document.querySelectorAll('.js-delete-customer-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!confirm('Are you sure you want to delete this customer account?')) return;

            const url = this.action;
            const row = this.closest('tr');
            const formData = new FormData(this);

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                const data = await response.json().catch(() => null);
                if (!response.ok) throw new Error(data?.message || 'Could not delete customer.');
                return data;
            })
            .then(data => {
                if (data.success) {
                    row.remove();

                    const container = document.querySelector('.container-fluid');
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = `
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    container.insertBefore(alert, container.firstChild);

                    setTimeout(() => alert.remove(), 3000);
                }
            })
            .catch(err => {
                console.error(err);
                alert(err.message || 'An error occurred while deleting the customer.');
            });
        });
    });

});
</script>