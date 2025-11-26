@extends('layouts.admin')

@section('title', 'Customer Management')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-customers.css') }}">
@endpush

@section('content')
<div class="container-fluid admin-container">
    <h2 class="fw-bold mb-3">Customer Management</h2>

    <!-- Search and Filter Form integrated with table -->
    <div class="card">
        <div class="card-body search-filter-container p-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-9">
                    <input 
                        type="text" 
                        id="adminSearchInput"
                        class="form-control" 
                        placeholder="Search by name/email/id"
                        value="{{ request('search') }}"
                        autocomplete="off"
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

        <!-- Customers Table -->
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
                                    <div class="action-buttons-group">
                                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-sm btn-primary">View</a>
                                        <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        
                                        <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}" method="POST" class="inline-form toggle-block-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger toggle-block-btn" data-customer-id="{{ $customer->id }}">
                                                {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination and Create Button Row -->
            <div class="card-footer d-flex justify-content-between align-items-center p-3">
                <nav aria-label="Page navigation">
                    {{ $customers->links() }}
                </nav>
                <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">Create New Customer</a>
            </div>
        @else
            <div class="card-body">
                <div class="alert alert-info mb-0">No customers found.</div>
            </div>
        @endif
    </div>
</div>
@endsection
