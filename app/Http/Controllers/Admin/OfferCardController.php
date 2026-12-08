<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfferCard;
use App\Models\OfferPage;
use App\Support\OfferServiceValidation;
use Illuminate\Http\Request;

class OfferCardController extends Controller
{
    public function index()
    {
        $page = OfferPage::where('page_key', 'the-ziproh-offer')->firstOrFail();

        return view('admin.services.offer-cards', ['page' => $page, 'cards' => $page->cards]);
    }

    public function edit(OfferCard $card)
    {
        abort_unless($card->page->page_key === 'the-ziproh-offer', 404);
        $fields = ['title', 'tagline', 'description', 'button_text', 'button_url'];
        $action = route('admin.offer.cards.update', $card);
        $back = route('admin.offer.cards.index');

        return view('admin.services.record-form', ['record' => $card, 'title' => 'Edit offer card', 'fields' => $fields, 'action' => $action, 'back' => $back, 'course' => false, 'ordered' => false]);
    }

    public function update(Request $request, OfferCard $card)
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
