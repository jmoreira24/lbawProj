@extends('layouts.app')

@section('content')

<form action="{{ route('cards.search') }}" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="q" placeholder="Search cards...">
    <button type="submit">Search</button>
</form>

<section id="cards">
    @each('partials.card', $cards, 'card')

    <article class="card">
        <form class="new_card">
            <input type="text" name="name" placeholder="new card">
        </form>
    </article>
</section>

@endsection
