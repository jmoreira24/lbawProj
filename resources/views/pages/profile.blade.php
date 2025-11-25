@extends('layouts.app')

@section('content')

<h1>Profile</h1>

<p>Name: {{ $user->name }}</p>
<p>Email: {{ $user->email }}</p>

{{-- <p>Joined: {{ $user->created_at }}</p> --}}

@endsection
