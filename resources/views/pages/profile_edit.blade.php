@extends('layouts.app')

@section('content')
<h1>Edit Profile</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" value="{{ $user->name }}" required>
    
    <label>Email:</label>
    <input type="email" name="email" value="{{ $user->email }}" required>
    
    <button type="submit">Save</button>
</form>
@endsection
