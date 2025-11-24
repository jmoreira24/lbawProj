@extends('layouts.admin')

@section('title', 'Customer Management')

@section('content')
<div class="container">
    <div class="row">
        <div class="column">
            <h2>Customer Management</h2>
        </div>
        <div class="column" style="text-align: right;">
            <a href="{{ route('admin.customers.create') }}" class="button">Create New Customer</a>
        </div>
    </div>

    <!-- Search Form -->
    <form method="GET" action="{{ route('admin.customers.index') }}">
        <div class="row">
            <div class="column column-60">
                <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}">
            </div>
            <div class="column column-20">
                <select name="status">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </div>
            <div class="column column-20">
                <button type="submit" class="button button-outline">Search</button>
                <a href="{{ route('admin.customers.index') }}" class="button button-clear">Clear</a>
            </div>
        </div>
    </form>

    <!-- Customers Table -->
    @if($customers->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registration Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->registration_date->format('Y-m-d') }}</td>
                        <td>
                            @if($customer->is_blocked)
                                <span style="color: red;">Blocked</span>
                            @else
                                <span style="color: green;">Active</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.customers.show', $customer->id) }}" class="button button-small">View</a>
                            <a href="{{ route('admin.customers.edit', $customer->id) }}" class="button button-small">Edit</a>
                            
                            <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="button button-small {{ $customer->is_blocked ? 'button-outline' : '' }}">
                                    {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            {{ $customers->links() }}
        </div>
    @else
        <p>No customers found.</p>
    @endif
</div>
@endsection
