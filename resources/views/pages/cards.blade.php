@extends('layouts.app')

@section('content')

{{-- Keyword Search / Filter (US17) --}}
<form action="{{ route('cards.filter') }}" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="q" placeholder="Filter cards by name...">
    <button type="submit">Filter</button>
</form>

{{-- Exact Match Search --}}
<form action="{{ route('cards.exact') }}" method="GET" style="margin-bottom: 20px;">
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
