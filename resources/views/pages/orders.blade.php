@extends('layouts.app')

@section('content')
<h1>Purchase History</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table>
    <tr>
        <th>Order ID</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
    </tr>
    @foreach($orders as $order)
    <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->total }}</td>
        <td>{{ $order->status }}</td>
        <td>{{ $order->created_at }}</td>
    </tr>
    @endforeach
</table>
@endsection
