<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferCard;
use App\Models\OfferPage;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferCardController extends Controller
{
    public function index(): View
    {
        $page = OfferPage::where('page_key', 'the-ziproh-offer')->firstOrFail();

        return view('admin.offer.cards.index', ['page' => $page, 'cards' => $page->cards]);
    }

    public function edit(OfferCard $card): View
    {
        abort_unless($card->page->page_key === 'the-ziproh-offer', 404);

        return view('admin.offer.cards.form', compact('card'));
    }

    public function update(Request $request, OfferCard $card): RedirectResponse
    {
        abort_unless($card->page->page_key === 'the-ziproh-offer', 404);
        $card->update($request->validate([
            'title' => ['required', 'string', 'max:255'], 'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'], 'button_text' => ['required', 'string', 'max:255'],
            'button_url' => OfferServiceValidation::destination(),
        ]));

        return to_route('admin.offer.cards.index')->with('success', 'Offer card updated.');
    }
}
