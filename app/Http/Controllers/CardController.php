<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

use App\Models\Card;

class CardController extends Controller
{
    /**
     * Display the details of a specific card.
     */
    public function show(Card $card): View
    {
        Gate::authorize('view', $card);  

        $card->load('items');

        return view('pages.card', [
            'card' => $card
        ]);
    }

    /**
     * Display a listing of the user's cards.
     */
    public function index()
    {
        Gate::authorize('viewAny', Card::class);

        $cards = Auth::user()
            ->cards()
            ->orderBy('id')
            ->get();

        return view('pages.cards', [
            'cards' => $cards
        ]);
    }

    /**
     * Store a newly created card in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Card::class);

        $card = new Card();
        $card->name = $request->input('name');
        $card->user_id = Auth::id();

        $card->save();
        return response()->json($card);
    }

    /**
     * Deletes a specific card.
     */
    public function destroy(Card $card)
    {
        Gate::authorize('delete', $card);

        $card->delete();
        return response()->json($card);
    }

    /**
     * Full-text search for cards.
     */
    public function search(Request $request)
    {
        Gate::authorize('viewAny', Card::class);

        $search = $request->input('q');

        if(!$search){
            return redirect()->route('cards.index');
        }

        $cards = Card::whereRaw(
            "MATCH(name, description) AGAINST (? IN BOOLEAN MODE)",
            [$search]
        )->get();

        return view('pages.cards', [
            'cards' => $cards
        ]);
    }

    /**
     * Keyword/Filter search
     */
    public function filter(Request $request)
    {
        Gate::authorize('viewAny', Card::class);

        $search = $request->input('q');

        if(!$search){
            return redirect()->route('cards.index');
        }

        $cards = Auth::user()
            ->cards()
            ->where('name', 'ILIKE', "%{$search}%")
            ->orderBy('name')
            ->get();

        return view('pages.cards', [
            'cards' => $cards
        ]);
    }

    /**
     * Exact match search
     */
    public function exact(Request $request)
    {
        Gate::authorize('viewAny', Card::class);

        $search = $request->input('q');

        if(!$search){
            return redirect()->route('cards.index');
        }

        $cards = Auth::user()
            ->cards()
            ->where('name', '=', $search)
            ->get();

        return view('pages.cards', [
            'cards' => $cards
        ]);
    }


}
