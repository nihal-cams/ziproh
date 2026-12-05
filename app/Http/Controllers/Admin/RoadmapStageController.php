<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoadmapStage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoadmapStageController extends Controller
{
    public function index(): View
    {
        $stages = RoadmapStage::whereHas('page', fn ($query) => $query->where('page_key', 'our-roadmap'))
            ->withCount('items')->orderBy('display_order')->orderBy('id')->get();

        return view('admin.roadmap.stages.index', compact('stages'));
    }

    public function edit(RoadmapStage $stage): View
    {
        abort_unless($stage->page?->page_key === 'our-roadmap', 404);

        return view('admin.roadmap.stages.edit', compact('stage'));
    }

    public function update(Request $request, RoadmapStage $stage): RedirectResponse
    {
        abort_unless($stage->page?->page_key === 'our-roadmap', 404);
        $stage->update($request->validate([
            'title' => ['required', 'string', 'max:255'],
            'timeframe' => ['nullable', 'string', 'max:255'],
        ]));

        return to_route('admin.roadmap.stages.index')->with('success', 'Roadmap stage updated.');
    }
}
