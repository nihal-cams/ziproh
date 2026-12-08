<?php

namespace App\Http\Controllers\Admin;

class OfferController extends ServicePageController
{
    protected function isOffer(): bool
    {
        return true;
    }
}
