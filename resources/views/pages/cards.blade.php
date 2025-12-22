@extends('layouts.app')

@section('content')

<form action="{{ route('cards.filter') }}" method="GET" class="cards-search-form">
    <input type="text" name="q" placeholder="Filter cards by name...">
    <button type="submit">Filter</button>
</form>

<form action="{{ route('cards.exact') }}" method="GET" class="cards-search-form">
    <input type="text" name="q" placeholder="Exact card name...">
    <button type="submit">Exact Search</button>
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
