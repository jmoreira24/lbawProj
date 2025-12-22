@extends('layouts.admin')

@section('title', 'Customer Details')

@section('content')
<div class="container w-75">
    <h2 class="fw-bold mb-3">Customer Details</h2>
    <div class="card card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    @if($customer->image_url)
                        <img src="{{ $customer->image_url }}" alt="Profile" class="rounded-circle mt-2">
                    @else
                        <div class="rounded-circle empty-profile-picture d-flex align-items-center justify-content-center mt-2" style="background-color: #e9ecef;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <div class="mb-3">
                        <strong class="profile-name fs-3">{{ $customer->name }}</strong>
                    </div>
                    <div class="mb-2">
                        <strong>Email:</strong> {{ $customer->email }}
                    </div>
                    <div class="mb-2">
                        <strong>ID:</strong> #{{ $customer->id }}
                    </div>
                    <div class="mb-2">
                        <strong>Member Since:</strong> {{ $customer->registration_date->format('d M Y') }}
                    </div>
                    <div class="mb-2">
                        <strong>Status:</strong>
                        @if($customer->is_blocked)
                            <span class="badge bg-danger">Blocked</span>
                        @else
                            <span class="badge bg-success">Active</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-primary btn-sm">Edit Customer</a>
                <form action="{{ route('admin.customers.toggleBlock', $customer->id) }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $customer->is_blocked ? 'btn-outline-success' : 'btn-danger' }}">
                        {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.inline-form');
    if (!form) {
        return;
    }

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const url = this.action;

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                return;
            }

            const statusBadge = document.querySelector('.badge');
            if (statusBadge) {
                if (data.customer.is_blocked) {
                    statusBadge.className = 'badge bg-danger';
                    statusBadge.textContent = 'Blocked';
                } else {
                    statusBadge.className = 'badge bg-success';
                    statusBadge.textContent = 'Active';
                }
            }

            const button = this.querySelector('button[type="submit"]');
            if (button) {
                button.className = `btn btn-sm ${data.customer.is_blocked ? 'btn-outline-success' : 'btn-outline-danger'}`;
                button.textContent = data.customer.is_blocked ? 'Unblock' : 'Block';
            }

            const container = document.querySelector('.centered-container');
            if (container) {
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                container.insertBefore(alert, container.firstChild);

                setTimeout(() => {
                    alert.remove();
                }, 3000);
            }
        })
        .catch(() => {
            alert('An error occurred while updating the customer status.');
        });
    });
});
</script>
@endpush
