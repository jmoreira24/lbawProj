@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<div class="container">
    <div class="row">
        <div class="column">
            <h2>Customer Details</h2>
        </div>
        <div class="column" style="text-align: right;">
            <a href="{{ route('admin.customers.index') }}" class="button button-outline">Back to List</a>
            <a href="{{ route('admin.customers.edit', $customer->id) }}" class="button">Edit</a>
        </div>
    </div>

    <table>
        <tbody>
            <tr>
                <th>ID</th>
                <td>{{ $customer->id }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $customer->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $customer->email }}</td>
            </tr>
            <tr>
                <th>Registration Date</th>
                <td>{{ $customer->registration_date->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($customer->is_blocked)
                        <span style="color: red; font-weight: bold;">Blocked</span>
                    @else
                        <span style="color: green; font-weight: bold;">Active</span>
                    @endif
                </td>
            </tr>
            @if($customer->image_url)
            <tr>
                <th>Profile Image</th>
                <td><img src="{{ $customer->image_url }}" alt="Profile" style="max-width: 200px;"></td>
            </tr>
            @endif
        </tbody>
    </table>

    <div style="margin-top: 2rem;">
        <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="button {{ $customer->is_blocked ? 'button-outline' : '' }}">
                {{ $customer->is_blocked ? 'Unblock Customer' : 'Block Customer' }}
            </button>
        </form>
    </div>
</div>
@endsection
